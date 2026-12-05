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
}
