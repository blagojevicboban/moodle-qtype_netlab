<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace qtype_netlab;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/lib.php');
require_once($CFG->dirroot . '/question/type/netlab/question.php');

/**
 * Unit tests for qtype_netlab_question grading, server-side verification, and anti-tampering.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_netlab_question
 * @covers     \qtype_netlab\local\verifier
 */
final class question_test extends \advanced_testcase {
    /**
     * Build a minimal question instance for testing.
     *
     * @return \qtype_netlab_question
     */
    private function make_question(): \qtype_netlab_question {
        $q = new \qtype_netlab_question();
        $q->preset = 'troubleshooting_lab';
        $q->gradingtests = json_encode([
            [
                'id' => 'T1', 'type' => 'interface', 'device' => 'R1', 'iface' => 'g0/1',
                'expectUp' => true, 'label' => 'Enable R1 g0/1', 'weight' => 1,
            ],
            [
                'id' => 'T2', 'type' => 'ping', 'src' => 'PC1', 'dst' => '192.168.20.10',
                'label' => 'PC1 pings PC2', 'weight' => 2,
            ],
        ]);
        return $q;
    }

    /**
     * Build a minimal topology with R1 and PC1.
     *
     * @param bool $r1up
     * @return array
     */
    private function make_topology(bool $r1up): array {
        return [
            'schema' => 'netlab/v1',
            'devices' => [
                [
                    'id' => 'R1',
                    'type' => 'router',
                    'poweredOn' => true,
                    'interfaces' => [
                        ['name' => 'GigabitEthernet0/1', 'adminUp' => $r1up, 'ip' => '192.168.20.1', 'mask' => '255.255.255.0'],
                    ],
                ],
                ['id' => 'PC1', 'type' => 'pc', 'poweredOn' => true, 'interfaces' => []],
            ],
            'links' => [
                ['a' => 'R1', 'aIface' => 'GigabitEthernet0/1', 'b' => 'PC1', 'bIface' => 'FastEthernet0'],
            ],
        ];
    }

    /**
     * Empty or malformed responses are incomplete and graded wrong.
     */
    public function test_incomplete_response(): void {
        $q = $this->make_question();
        $this->assertFalse($q->is_complete_response([]));
        $this->assertFalse($q->is_complete_response(['answer' => 'not-json']));
        [$fraction, $state] = $q->grade_response(['answer' => '']);
        $this->assertEquals(0.0, $fraction);
        $this->assertEquals(\question_state::$gradedwrong, $state);
    }

    /**
     * Partial and full credit fractions are recomputed server-side from topology and verified results.
     */
    public function test_partial_and_full_grading(): void {
        $q = $this->make_question();

        $partial = json_encode([
            'topology' => $this->make_topology(true),
            'grade' => [
                'fraction' => 0.3333,
                'passedCount' => 1,
                'totalCount' => 2,
                'results' => [
                    ['id' => 'T1', 'passed' => true, 'detail' => 'OK'],
                    ['id' => 'T2', 'passed' => false, 'detail' => 'Timeout'],
                ],
            ],
        ]);
        $this->assertTrue($q->is_complete_response(['answer' => $partial]));
        [$pfrac, $pstate] = $q->grade_response(['answer' => $partial]);
        $this->assertEquals(0.3333, $pfrac);
        $this->assertEquals(\question_state::$gradedpartial, $pstate);
        $this->assertStringContainsString('1/2', $q->summarise_response(['answer' => $partial]));

        $full = json_encode([
            'topology' => $this->make_topology(true),
            'grade' => [
                'fraction' => 1.0,
                'passedCount' => 2,
                'totalCount' => 2,
                'results' => [
                    ['id' => 'T1', 'passed' => true, 'detail' => 'OK'],
                    ['id' => 'T2', 'passed' => true, 'detail' => 'Ping OK'],
                ],
            ],
        ]);
        [$ffrac, $fstate] = $q->grade_response(['answer' => $full]);
        $this->assertEquals(1.0, $ffrac);
        $this->assertEquals(\question_state::$gradedright, $fstate);
    }

    /**
     * Server-side verifier rejects forged client fraction when topology does not satisfy assertions.
     */
    public function test_rejects_forged_client_fraction(): void {
        $q = $this->make_question();

        $forged = json_encode([
            'topology' => $this->make_topology(false),
            'grade' => [
                'fraction' => 1.0,
                'passedCount' => 2,
                'totalCount' => 2,
                'results' => [
                    ['id' => 'T1', 'passed' => true, 'detail' => 'Forged'],
                    ['id' => 'T2', 'passed' => false, 'detail' => 'Failed'],
                ],
            ],
        ]);

        [$frac, $state] = $q->grade_response(['answer' => $forged]);
        $this->assertEquals(0.0, $frac);
        $this->assertEquals(\question_state::$gradedwrong, $state);
    }

    /**
     * Interface and link checks read the netlab/v1 link format "device:interface".
     */
    public function test_netlab_link_format(): void {
        $topology = $this->make_topology(true);
        $link = ['id' => 'L1', 'from' => 'R1:GigabitEthernet0/1', 'to' => 'PC1:FastEthernet0', 'cable' => 'crossover'];
        $topology['links'] = [$link];
        $result = \qtype_netlab\local\verifier::verify_and_grade(['topology' => $topology], [
            ['type' => 'interface', 'device' => 'R1', 'iface' => 'g0/1', 'expectUp' => true],
            ['type' => 'link_count', 'cableType' => 'crossover', 'min' => 1],
        ]);
        $this->assertEquals(2, $result['passedCount']);
    }

    /**
     * The address plan and address class checks are computed from the submitted topology.
     */
    public function test_address_plan(): void {
        $port = fn($name, $ip, $mask) => ['name' => $name, 'ip' => $ip, 'mask' => $mask];
        $topology = ['devices' => [
            ['id' => 'R1', 'interfaces' => [
                $port('GigabitEthernet0/0', '10.20.0.1', '255.255.255.0'),
                $port('GigabitEthernet0/1', '10.20.1.1', '255.255.255.128'),
            ]],
            ['id' => 'PC1', 'interfaces' => [$port('FastEthernet0', '10.20.0.2', '255.255.255.0')]],
            ['id' => 'PC2', 'interfaces' => [$port('FastEthernet0', '10.20.1.2', '255.255.255.128')]],
        ]];
        $plan = fn($b) => ['type' => 'vlsm_plan', 'base' => '10.20.0.0/22', 'subnets' => [
            ['hosts' => '200', 'devices' => ['R1:g0/0', 'PC1']],
            ['hosts' => $b, 'devices' => ['R1:g0/1', 'PC2']],
        ]];
        $grade = fn($test) => \qtype_netlab\local\verifier::verify_and_grade(['topology' => $topology], [$test])['results'][0];
        $this->assertTrue($grade($plan(100))['passed']);
        $this->assertStringContainsString('too small', $grade($plan(200))['detail']);
        $this->assertStringContainsString('wastes', $grade($plan(50))['detail']);
        $this->assertStringContainsString('fixed mask', $grade($plan(100) + ['fixedPrefix' => 24])['detail']);
        $this->assertTrue($grade(['type' => 'ip_class', 'device' => 'PC1', 'ipClass' => 'A', 'scope' => 'private'])['passed']);
        $this->assertFalse($grade(['type' => 'ip_class', 'device' => 'PC1', 'ipClass' => 'C'])['passed']);
    }

    /**
     * Personal values are the same everywhere in one attempt and stay inside their limits.
     */
    public function test_personal_values(): void {
        $texts = [
            'a' => 'Block {net:base/22}, {num:hosts:100-200} hosts, mask {mask:base}',
            'b' => '{"base":"{net:base}","gw":"{host:base+1}","hosts":"{num:hosts}","other":"{num:unknown}"}',
        ];
        $first = \qtype_netlab\local\personal::expand($texts, 42);
        $this->assertEquals($first, \qtype_netlab\local\personal::expand($texts, 42));
        $expected = '~^Block (10\.\d+\.\d+\.0)/22, (\d+) hosts, mask 255\.255\.252\.0$~';
        $this->assertEquals(1, preg_match($expected, $first['a'], $m));
        $this->assertGreaterThanOrEqual(100, (int)$m[2]);
        $this->assertLessThanOrEqual(200, (int)$m[2]);
        $decoded = json_decode($first['b'], true);
        $this->assertEquals($m[1] . '/22', $decoded['base']);
        $this->assertEquals(long2ip(ip2long($m[1]) + 1), $decoded['gw']);
        $this->assertEquals($m[2], $decoded['hosts']);
        $this->assertEquals('{num:unknown}', $decoded['other']);
        $this->assertNotEquals($first, \qtype_netlab\local\personal::expand($texts, 43));
    }

    /**
     * An attempt keeps its personal values when it is loaded again.
     */
    public function test_attempt_keeps_personal_values(): void {
        $make = function () {
            $q = $this->make_question();
            $q->questiontext = 'Use {net:base/20}';
            $q->generalfeedback = '';
            $q->gradingtests = '[{"type":"vlsm_plan","base":"{net:base}","subnets":[]}]';
            return $q;
        };
        $step = new \question_attempt_step();
        $first = $make();
        $first->start_attempt($step, 1);
        $second = $make();
        $second->apply_attempt_state($step);
        $this->assertStringNotContainsString('{', $first->questiontext);
        $this->assertEquals($first->questiontext, $second->questiontext);
        $this->assertEquals($first->gradingtests, $second->gradingtests);
    }

    /**
     * The cable tester on the server gives the same results as the browser.
     */
    public function test_cables(): void {
        $a = ['wg', 'g', 'wo', 'b', 'wb', 'o', 'wbr', 'br'];
        $b = ['wo', 'o', 'wg', 'b', 'wb', 'g', 'wbr', 'br'];
        $type = fn($wiring) => \qtype_netlab\local\cabling::test_cable($wiring)[0];
        $this->assertEquals('straight', $type(['a' => $b, 'b' => $b]));
        $this->assertEquals('crossover', $type(['a' => $a, 'b' => $b]));
        $this->assertEquals('faulty', $type(['a' => $b, 'b' => $b, 'shorts' => [[1, 2]]]));
        $this->assertEquals('faulty', $type(['a' => $b, 'b' => array_replace($b, [0 => ''])]));
        $split = ['wo', 'o', 'wg', 'g', 'wb', 'b', 'wbr', 'br'];
        $this->assertEquals('faulty', $type(['a' => $split, 'b' => $split]));
        $topology = ['links' => [[
            'from' => 'PC1:FastEthernet0', 'to' => 'SW1:FastEthernet0/1',
            'wiring' => ['a' => $b, 'b' => $b], 'media' => ['category' => 'cat5e', 'length' => 120],
        ]]];
        $result = \qtype_netlab\local\verifier::verify_and_grade(['topology' => $topology], [
            ['type' => 'cable_wiring', 'from' => 'SW1', 'to' => 'PC1', 'standard' => 'T568B'],
            ['type' => 'cable_media', 'from' => 'PC1', 'to' => 'SW1', 'category' => 'cat5e'],
        ]);
        $this->assertEquals([true, false], array_column($result['results'], 'passed'));
    }

    /**
     * Service settings are read from the submitted topology, whatever the client claims.
     *
     * @covers \qtype_netlab\local\verifier::verify_and_grade
     */
    public function test_service_settings_are_checked_on_the_server(): void {
        $devices = [[
            'id' => 'SRV',
            'dns' => ['enabled' => true, 'records' => [['name' => 'skola.rs', 'type' => 'MX', 'value' => 'mail.skola.rs.']]],
            'http' => [
                'enabled' => true,
                'vhosts' => [['host' => 'blog.skola.rs', 'documentRoot' => '/var/www/blog']],
                'proxy' => [['path' => '/', 'upstreams' => ['10.0.0.2', '10.0.0.3']]],
            ],
            'dhcp' => ['reservations' => [['mac' => '02:00:5e:aa:bb:02', 'ip' => '192.168.1.200']]],
            'ftp' => ['enabled' => true, 'files' => ['domaci.txt' => 'Gotovo']],
        ]];
        $tests = [
            ['id' => 'T1', 'type' => 'dns_record', 'server' => 'SRV', 'name' => 'SKOLA.RS', 'recordType' => 'MX',
                'value' => 'mail.skola.rs'],
            ['id' => 'T2', 'type' => 'http_vhost', 'server' => 'SRV', 'host' => 'blog.skola.rs'],
            ['id' => 'T3', 'type' => 'proxy_pass', 'server' => 'SRV', 'upstream' => '10.0.0.3, 10.0.0.2'],
            ['id' => 'T4', 'type' => 'dhcp_reservation', 'server' => 'SRV', 'ip' => '192.168.1.200', 'mac' => '0200.5EAA.BB02'],
            ['id' => 'T5', 'type' => 'ftp_file', 'server' => 'SRV', 'filename' => 'domaci.txt'],
            ['id' => 'T6', 'type' => 'proxy_pass', 'server' => 'SRV', 'upstream' => '10.0.0.4'],
            ['id' => 'T7', 'type' => 'ftp_file', 'server' => 'SRV', 'filename' => 'drugi.txt'],
        ];
        $claimed = ['results' => [['id' => 'T6', 'passed' => true], ['id' => 'T7', 'passed' => true]]];
        $grade = \qtype_netlab\local\verifier::verify_and_grade(
            ['topology' => ['devices' => $devices, 'links' => []], 'grade' => $claimed],
            $tests
        );
        $this->assertSame([true, true, true, true, true, false, false], array_column($grade['results'], 'passed'));
    }

    /**
     * Network mode and forwarded ports of virtual machines are read from the submitted topology.
     *
     * @covers \qtype_netlab\local\verifier::verify_and_grade
     */
    public function test_virtual_machine_settings_are_checked_on_the_server(): void {
        $devices = [['id' => 'WEB', 'vm' => ['host' => 'HV', 'mode' => 'nat', 'forwards' => [['hostPort' => 8080, 'port' => 80]]]]];
        $tests = [
            ['id' => 'T1', 'type' => 'vm_network', 'vm' => 'WEB', 'mode' => 'nat', 'kind' => 'vm'],
            ['id' => 'T2', 'type' => 'vm_forward', 'vm' => 'WEB', 'hostPort' => 8080],
            ['id' => 'T3', 'type' => 'vm_network', 'vm' => 'WEB', 'mode' => 'bridged'],
            ['id' => 'T4', 'type' => 'vm_forward', 'vm' => 'WEB', 'hostPort' => 8081],
        ];
        $claimed = ['results' => [['id' => 'T3', 'passed' => true], ['id' => 'T4', 'passed' => true]]];
        $grade = \qtype_netlab\local\verifier::verify_and_grade(
            ['topology' => ['devices' => $devices, 'links' => []], 'grade' => $claimed],
            $tests
        );
        $this->assertSame([true, true, false, false], array_column($grade['results'], 'passed'));
    }

    /**
     * Defences are read from the submitted topology.
     *
     * @covers \qtype_netlab\local\verifier::verify_and_grade
     */
    public function test_defences_are_checked_on_the_server(): void {
        $devices = [
            ['id' => 'SW', 'dhcpSnooping' => ['enabled' => true], 'ids' => ['enabled' => true],
                'interfaces' => [['name' => 'FastEthernet0/3', 'dhcpTrust' => true, 'zone' => 'dmz']]],
            ['id' => 'PROXY', 'forwardProxy' => ['enabled' => true, 'blocked' => ['igre.rs']]],
            ['id' => 'AP', 'wireless' => ['security' => 'wep']],
        ];
        $tests = [
            ['id' => 'T1', 'type' => 'dhcp_snooping', 'device' => 'SW', 'trustedPort' => 'fa0/3'],
            ['id' => 'T2', 'type' => 'ids_enabled', 'device' => 'SW'],
            ['id' => 'T3', 'type' => 'port_zone', 'device' => 'SW', 'iface' => 'fa0/3', 'zone' => 'dmz'],
            ['id' => 'T4', 'type' => 'proxy_block', 'server' => 'PROXY', 'domain' => 'www.igre.rs'],
            ['id' => 'T5', 'type' => 'proxy_block', 'server' => 'PROXY', 'domain' => 'nasigre.rs'],
            ['id' => 'T6', 'type' => 'wifi_security', 'device' => 'AP', 'security' => 'wpa2'],
            ['id' => 'T7', 'type' => 'arp_inspection', 'device' => 'SW'],
        ];
        $claimed = ['results' => [['id' => 'T6', 'passed' => true], ['id' => 'T7', 'passed' => true]]];
        $grade = \qtype_netlab\local\verifier::verify_and_grade(
            ['topology' => ['devices' => $devices, 'links' => []], 'grade' => $claimed],
            $tests
        );
        $this->assertSame([true, true, true, true, false, false, false], array_column($grade['results'], 'passed'));
    }
}
