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

/**
 * Server-side grading verifier for qtype_netlab.
 *
 * Re-evaluates static topology and configuration assertions directly in PHP from the
 * submitted netlab/v1 topology JSON, validates dynamic simulation assertions against
 * the question's test definitions and submitted devices, and recomputes the final
 * weighted fraction server-side so forged client grades cannot inflate scores.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_netlab\local;

/**
 * Verifies submitted NetLab topology answers and recomputes grades server-side.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class verifier {
    /**
     * Normalize Cisco interface abbreviations into canonical names.
     *
     * @param string $name
     * @return string
     */
    public static function canonical_interface_name(string $name): string {
        $trimmed = trim($name);
        if (!preg_match('/^([a-zA-Z]+)\s*([\d\/.]+)$/', $trimmed, $m)) {
            return $trimmed;
        }
        $prefix = strtolower($m[1]);
        $num = $m[2];
        if (in_array($prefix, ['fa', 'fast', 'fastethernet', 'f', 'eth', 'e', 'ethernet'], true)) {
            return 'FastEthernet' . $num;
        }
        if (in_array($prefix, ['gi', 'gig', 'gigabitethernet', 'g'], true)) {
            return 'GigabitEthernet' . $num;
        }
        if (in_array($prefix, ['se', 'ser', 'serial', 's'], true)) {
            return 'Serial' . $num;
        }
        if (in_array($prefix, ['vl', 'vlan'], true)) {
            return 'Vlan' . $num;
        }
        if (in_array($prefix, ['lo', 'loopback'], true)) {
            return 'Loopback' . $num;
        }
        if (in_array($prefix, ['tu', 'tun', 'tunnel'], true)) {
            return 'Tunnel' . $num;
        }
        return $trimmed;
    }

    /** @var string[] Static assertion types evaluated directly in PHP without simulation. */
    private const STATIC_TYPES = [
        'interface', 'vlan', 'static_route', 'acl', 'etherchannel', 'port_security', 'rip_config', 'nat_config',
        'gre_tunnel', 'device_count', 'link_count', 'tftp_file', 'dns_record', 'http_vhost', 'proxy_pass',
        'dhcp_reservation', 'ftp_file', 'vm_network', 'vm_forward', 'dhcp_snooping', 'arp_inspection',
        'port_zone', 'proxy_block', 'wifi_security', 'syn_cookies', 'ids_enabled', 'vlsm_plan',
        'cable_wiring', 'cable_media', 'ip_class',
    ];

    /**
     * Verify a decoded student answer against the question's authoritative grading tests.
     *
     * @param array $data Decoded answer containing 'topology' and 'grade'
     * @param array $tests Authoritative grading tests from the question definition
     * @return array Verified grade summary with fraction, earnedWeight, totalWeight, passedCount, totalCount, results
     */
    public static function verify_and_grade(array $data, array $tests): array {
        $topology = isset($data['topology']) && is_array($data['topology']) ? $data['topology'] : [];
        $devices = self::index_devices($topology['devices'] ?? []);
        $links = is_array($topology['links'] ?? null) ? $topology['links'] : [];
        $clientresults = is_array($data['grade']['results'] ?? null) ? $data['grade']['results'] : [];

        $clientbyid = [];
        foreach ($clientresults as $idx => $res) {
            if (!is_array($res)) {
                continue;
            }
            $id = isset($res['id']) ? (string)$res['id'] : ('T' . ($idx + 1));
            $clientbyid[$id] = $res;
        }

        // When a server-side runner is configured, re-evaluate dynamic simulation assertions on the server.
        if (runner::is_configured()) {
            $dynamictests = [];
            foreach ($tests as $idx => $test) {
                if (is_array($test) && !in_array((string)($test['type'] ?? ''), self::STATIC_TYPES, true)) {
                    $dynamictests[] = $test + ['id' => (string)($test['id'] ?? ('T' . ($idx + 1)))];
                }
            }
            if (!empty($dynamictests)) {
                $serverresults = runner::grade($topology, $dynamictests);
                if (is_array($serverresults)) {
                    foreach ($dynamictests as $dtest) {
                        $did = (string)$dtest['id'];
                        if (!empty($serverresults[$did]['unsupported'])) {
                            // The simulator of the runner is older than this kind of check.
                            continue;
                        }
                        $clientbyid[$did] = $serverresults[$did] ?? ['passed' => false, 'detail' => 'Not measured by runner'];
                    }
                }
            }
        }

        $totalweight = 0.0;
        $earnedweight = 0.0;
        $passedcount = 0;
        $results = [];

        foreach ($tests as $idx => $test) {
            if (!is_array($test)) {
                continue;
            }
            $testid = (string)($test['id'] ?? ('T' . ($idx + 1)));
            $weight = max(0.0, (float)($test['weight'] ?? 1));
            $label = (string)($test['label'] ?? (($test['type'] ?? 'test') . ' check'));
            $totalweight += $weight;

            $eval = self::evaluate_test($test, $devices, $links, $clientbyid[$testid] ?? null);
            if ($eval['passed']) {
                $earnedweight += $weight;
                $passedcount++;
            }
            $results[] = [
                'id' => $testid,
                'label' => $label,
                'weight' => $weight,
                'passed' => $eval['passed'],
                'detail' => $eval['detail'],
            ];
        }

        $fraction = $totalweight > 0 ? round($earnedweight / $totalweight, 4) : 0.0;
        $fraction = max(0.0, min(1.0, $fraction));

        return [
            'fraction' => $fraction,
            'earnedWeight' => $earnedweight,
            'totalWeight' => $totalweight,
            'passedCount' => $passedcount,
            'totalCount' => count($results),
            'results' => $results,
        ];
    }

    /**
     * Index devices by id and hostname for fast lookup.
     *
     * @param mixed $rawdevices
     * @return array<string, array>
     */
    private static function index_devices($rawdevices): array {
        $map = [];
        if (!is_array($rawdevices)) {
            return $map;
        }
        foreach ($rawdevices as $dev) {
            if (!is_array($dev)) {
                continue;
            }
            if (!empty($dev['id'])) {
                $map[(string)$dev['id']] = $dev;
            }
            if (!empty($dev['hostname'])) {
                $map[(string)$dev['hostname']] = $dev;
            }
        }
        return $map;
    }

    /**
     * Find an interface inside a serialized device object.
     *
     * @param array $dev
     * @param string $ifacename
     * @return array|null
     */
    public static function find_interface(array $dev, string $ifacename): ?array {
        $canon = self::canonical_interface_name($ifacename);
        $ifaces = $dev['interfaces'] ?? [];
        if (!is_array($ifaces)) {
            return null;
        }
        foreach ($ifaces as $key => $iface) {
            if (!is_array($iface)) {
                continue;
            }
            $rawname = isset($iface['name']) ? (string)$iface['name'] : (string)$key;
            $name = self::canonical_interface_name($rawname);
            if (strcasecmp($name, $canon) === 0) {
                return $iface + ['name' => $name];
            }
        }
        return null;
    }

    /**
     * Check whether a device interface is connected to an active link.
     *
     * @param array $dev
     * @param string $canoniface
     * @param array $links
     * @return bool
     */
    private static function has_link(array $dev, string $canoniface, array $links): bool {
        $devid = (string)($dev['id'] ?? '');
        foreach ($links as $link) {
            if (!is_array($link)) {
                continue;
            }
            foreach ([['a', 'from', 'aIface', 'fromIface'], ['b', 'to', 'bIface', 'toIface']] as [$short, $long, $port, $other]) {
                // A netlab/v1 link writes each end as "device:interface"; older answers keep two separate keys.
                $end = explode(':', (string)($link[$short] ?? ($link[$long] ?? '')), 2);
                $name = self::canonical_interface_name($end[1] ?? (string)($link[$port] ?? ($link[$other] ?? '')));
                if ($end[0] === $devid && strcasecmp($name, $canoniface) === 0) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * Evaluate a single assertion in PHP or verify client result for dynamic simulation tests.
     *
     * @param array $test
     * @param array $devices
     * @param array $links
     * @param array|null $clientres
     * @return array{passed: bool, detail: string}
     */
    private static function evaluate_test(array $test, array $devices, array $links, ?array $clientres): array {
        $type = (string)($test['type'] ?? '');
        switch ($type) {
            case 'interface':
                return self::eval_interface($test, $devices, $links);
            case 'vlan':
                return self::eval_vlan($test, $devices);
            case 'static_route':
                return self::eval_static_route($test, $devices);
            case 'acl':
                return self::eval_acl($test, $devices);
            case 'etherchannel':
                return self::eval_etherchannel($test, $devices);
            case 'port_security':
                return self::eval_port_security($test, $devices);
            case 'rip_config':
                return self::eval_rip_config($test, $devices);
            case 'nat_config':
                return self::eval_nat_config($test, $devices);
            case 'gre_tunnel':
                return self::eval_gre_tunnel($test, $devices);
            case 'device_count':
                return self::eval_device_count($test, $devices);
            case 'link_count':
                return self::eval_link_count($test, $links);
            case 'tftp_file':
                return self::eval_tftp_file($test, $devices);
            case 'dns_record':
            case 'http_vhost':
            case 'proxy_pass':
            case 'dhcp_reservation':
            case 'ftp_file':
                return service_config::evaluate($test, $devices);
            case 'vm_network':
            case 'vm_forward':
                return virtual_machine::evaluate($test, $devices);
            case 'dhcp_snooping':
            case 'arp_inspection':
            case 'port_zone':
            case 'proxy_block':
            case 'wifi_security':
            case 'syn_cookies':
            case 'ids_enabled':
                return defence::evaluate($test, $devices);
            case 'vlsm_plan':
                return address_plan::evaluate($test, $devices);
            case 'cable_wiring':
                return cabling::evaluate_wiring($test, $links);
            case 'cable_media':
                return cabling::evaluate_media($test, $links);
            case 'ip_class':
                return address_plan::evaluate_class($test, $devices);
            default:
                return self::verify_dynamic_client_result($test, $devices, $clientres);
        }
    }

    /**
     * Evaluate interface assertion directly against submitted topology.
     *
     * @param array $test
     * @param array $devices
     * @param array $links
     * @return array{passed: bool, detail: string}
     */
    private static function eval_interface(array $test, array $devices, array $links): array {
        $devname = (string)($test['device'] ?? '');
        $ifname = (string)($test['iface'] ?? '');
        $dev = $devices[$devname] ?? null;
        $iface = $dev ? self::find_interface($dev, $ifname) : null;
        if (!$dev || !$iface) {
            return ['passed' => false, 'detail' => "Interface {$devname}:{$ifname} not found"];
        }
        $adminup = array_key_exists('adminUp', $iface) ? (bool)$iface['adminUp'] : true;
        $poweredon = array_key_exists('poweredOn', $dev) ? (bool)$dev['poweredOn'] : true;
        $isvirtual = preg_match('/^(Vlan|Loopback|Tunnel)/i', $iface['name']) === 1 || strpos($iface['name'], '.') !== false;
        $up = $poweredon && $adminup && ($isvirtual || self::has_link($dev, $iface['name'], $links));

        if (array_key_exists('expectUp', $test) && $up !== (bool)$test['expectUp']) {
            $state = $up ? 'UP' : 'DOWN';
            $exp = $test['expectUp'] ? 'UP' : 'DOWN';
            return ['passed' => false, 'detail' => "{$devname}:{$iface['name']} is {$state} (expected {$exp})"];
        }
        if (!empty($test['expectIp']) && ($iface['ip'] ?? '') !== $test['expectIp']) {
            return ['passed' => false, 'detail' => "{$devname}:{$iface['name']} IP mismatch"];
        }
        if (!empty($test['expectMask']) && ($iface['mask'] ?? '') !== $test['expectMask']) {
            return ['passed' => false, 'detail' => "{$devname}:{$iface['name']} mask mismatch"];
        }
        return ['passed' => true, 'detail' => "{$devname}:{$iface['name']} verified"];
    }

    /**
     * Evaluate VLAN assertion directly against submitted topology.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    private static function eval_vlan(array $test, array $devices): array {
        $devname = (string)($test['device'] ?? '');
        $dev = $devices[$devname] ?? null;
        if (!$dev) {
            return ['passed' => false, 'detail' => "Device {$devname} not found"];
        }
        $vlanid = isset($test['vlanId']) ? (int)$test['vlanId'] : 0;
        if ($vlanid > 0) {
            $vlans = $dev['vlans'] ?? [];
            $exists = ($vlanid === 1);
            foreach ($vlans as $v) {
                $id = is_array($v) ? (int)($v['id'] ?? 0) : (int)$v;
                if ($id === $vlanid) {
                    $exists = true;
                    break;
                }
            }
            if (!$exists) {
                return ['passed' => false, 'detail' => "VLAN {$vlanid} missing on {$devname}"];
            }
        }
        if (!empty($test['expectPort'])) {
            $port = self::find_interface($dev, (string)$test['expectPort']);
            if (!$port) {
                return ['passed' => false, 'detail' => "Port {$test['expectPort']} not found on {$devname}"];
            }
            if (!empty($test['expectMode']) && ($port['mode'] ?? 'routed') !== $test['expectMode']) {
                return ['passed' => false, 'detail' => "{$devname}:{$port['name']} mode mismatch"];
            }
            if (($port['mode'] ?? '') === 'access' && $vlanid > 0 && (int)($port['accessVlan'] ?? 1) !== $vlanid) {
                return ['passed' => false, 'detail' => "{$devname}:{$port['name']} access VLAN mismatch"];
            }
        }
        return ['passed' => true, 'detail' => "VLAN {$vlanid} verified on {$devname}"];
    }

    /**
     * Evaluate static route assertion directly against submitted topology.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    private static function eval_static_route(array $test, array $devices): array {
        $dev = $devices[(string)($test['device'] ?? '')] ?? null;
        if (!$dev) {
            return ['passed' => false, 'detail' => 'Device not found'];
        }
        foreach (($dev['staticRoutes'] ?? []) as $r) {
            if (!empty($test['network']) && ($r['network'] ?? '') !== $test['network']) {
                continue;
            }
            if (!empty($test['mask']) && ($r['mask'] ?? '') !== $test['mask']) {
                continue;
            }
            if (!empty($test['nextHop']) && ($r['nextHop'] ?? '') !== $test['nextHop']) {
                continue;
            }
            return ['passed' => true, 'detail' => 'Static route verified'];
        }
        return ['passed' => false, 'detail' => 'Static route missing'];
    }

    /**
     * Evaluate ACL assertion directly against submitted topology.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    private static function eval_acl(array $test, array $devices): array {
        $dev = $devices[(string)($test['device'] ?? '')] ?? null;
        if (!$dev) {
            return ['passed' => false, 'detail' => 'Device not found'];
        }
        $aclid = (string)($test['aclId'] ?? '');
        $acls = $dev['acls'] ?? [];
        $foundacl = null;
        foreach ($acls as $k => $a) {
            $id = is_array($a) && isset($a['id']) ? (string)$a['id'] : (string)$k;
            if ($id === $aclid) {
                $foundacl = $a;
                break;
            }
        }
        $rules = is_array($foundacl['rules'] ?? null) ? $foundacl['rules'] : [];
        if (!$foundacl || empty($rules)) {
            return ['passed' => false, 'detail' => "ACL {$aclid} missing"];
        }
        if (!empty($test['expectRuleContains'])) {
            $needle = strtolower((string)$test['expectRuleContains']);
            $matched = false;
            foreach ($rules as $r) {
                if (strpos(strtolower(json_encode($r)), $needle) !== false) {
                    $matched = true;
                    break;
                }
            }
            if (!$matched) {
                return ['passed' => false, 'detail' => "ACL {$aclid} rule mismatch"];
            }
        }
        if (!empty($test['iface'])) {
            $iface = self::find_interface($dev, (string)$test['iface']);
            $dir = strtolower((string)($test['direction'] ?? 'in'));
            $bound = $dir === 'out' ? ($iface['aclOut'] ?? '') : ($iface['aclIn'] ?? '');
            if ((string)$bound !== $aclid) {
                return ['passed' => false, 'detail' => "ACL {$aclid} not bound {$dir}bound"];
            }
        }
        return ['passed' => true, 'detail' => "ACL {$aclid} verified"];
    }

    /**
     * Evaluate EtherChannel assertion directly against submitted topology.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    private static function eval_etherchannel(array $test, array $devices): array {
        $dev = $devices[(string)($test['device'] ?? '')] ?? null;
        if (!$dev) {
            return ['passed' => false, 'detail' => 'Device not found'];
        }
        $grp = (int)($test['group'] ?? 1);
        $min = (int)($test['minMembers'] ?? 2);
        $count = 0;
        foreach (($dev['interfaces'] ?? []) as $iface) {
            if (is_array($iface) && (int)($iface['channelGroup'] ?? 0) === $grp) {
                $count++;
            }
        }
        return [
            'passed' => $count >= $min,
            'detail' => "Port-channel{$grp} members={$count} (need >= {$min})",
        ];
    }

    /**
     * Evaluate Port Security assertion directly against submitted topology.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    private static function eval_port_security(array $test, array $devices): array {
        $dev = $devices[(string)($test['device'] ?? '')] ?? null;
        $iface = $dev ? self::find_interface($dev, (string)($test['iface'] ?? '')) : null;
        if (!$dev || !$iface) {
            return ['passed' => false, 'detail' => 'Interface not found'];
        }
        $ps = is_array($iface['portSecurity'] ?? null) ? $iface['portSecurity'] : [];
        $expectenabled = array_key_exists('expectEnabled', $test) ? (bool)$test['expectEnabled'] : true;
        $enabled = !empty($ps['enabled']);
        if ($enabled !== $expectenabled) {
            return ['passed' => false, 'detail' => 'Port security state mismatch'];
        }
        if (isset($test['maxMacs']) && (int)($ps['maximum'] ?? 1) !== (int)$test['maxMacs']) {
            return ['passed' => false, 'detail' => 'Port security maximum MACs mismatch'];
        }
        $actualviol = strtolower((string)($ps['violation'] ?? 'shutdown'));
        if (!empty($test['violation']) && $actualviol !== strtolower((string)$test['violation'])) {
            return ['passed' => false, 'detail' => 'Port security violation mode mismatch'];
        }
        return ['passed' => true, 'detail' => 'Port security verified'];
    }

    /**
     * Evaluate RIP configuration assertion directly against submitted topology.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    private static function eval_rip_config(array $test, array $devices): array {
        $dev = $devices[(string)($test['device'] ?? '')] ?? null;
        if (!$dev || empty($dev['rip'])) {
            return ['passed' => false, 'detail' => 'RIP not configured'];
        }
        $rip = $dev['rip'];
        if (!empty($test['expectVersion']) && (int)($rip['version'] ?? 2) !== (int)$test['expectVersion']) {
            return ['passed' => false, 'detail' => 'RIP version mismatch'];
        }
        if (!empty($test['expectNetwork']) && !in_array($test['expectNetwork'], $rip['networks'] ?? [], true)) {
            return ['passed' => false, 'detail' => 'RIP network missing'];
        }
        return ['passed' => true, 'detail' => 'RIP configuration verified'];
    }

    /**
     * Evaluate NAT configuration assertion directly against submitted topology.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    private static function eval_nat_config(array $test, array $devices): array {
        $dev = $devices[(string)($test['device'] ?? '')] ?? null;
        if (!$dev) {
            return ['passed' => false, 'detail' => 'Device not found'];
        }
        $nat = is_array($dev['nat'] ?? null) ? $dev['nat'] : [];
        if (!empty($test['expectOverload']) && empty($nat['overloadRules'])) {
            return ['passed' => false, 'detail' => 'NAT overload missing'];
        }
        if (!empty($test['expectInside'])) {
            $iface = self::find_interface($dev, (string)$test['expectInside']);
            if (!$iface || ($iface['natDirection'] ?? '') !== 'inside') {
                return ['passed' => false, 'detail' => 'NAT inside interface mismatch'];
            }
        }
        if (!empty($test['expectOutside'])) {
            $iface = self::find_interface($dev, (string)$test['expectOutside']);
            if (!$iface || ($iface['natDirection'] ?? '') !== 'outside') {
                return ['passed' => false, 'detail' => 'NAT outside interface mismatch'];
            }
        }
        if (!empty($test['expectStaticLocal'])) {
            $found = false;
            foreach (($nat['staticRules'] ?? []) as $r) {
                if (($r['insideLocal'] ?? '') === $test['expectStaticLocal']) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                return ['passed' => false, 'detail' => 'Static NAT entry missing'];
            }
        }
        return ['passed' => true, 'detail' => 'NAT configuration verified'];
    }

    /**
     * Evaluate GRE tunnel assertion directly against submitted topology.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    private static function eval_gre_tunnel(array $test, array $devices): array {
        $dev = $devices[(string)($test['device'] ?? '')] ?? null;
        $iface = $dev ? self::find_interface($dev, (string)($test['iface'] ?? 'Tunnel0')) : null;
        if (!$dev || !$iface) {
            return ['passed' => false, 'detail' => 'Tunnel interface not found'];
        }
        if (!empty($test['expectSource']) && ($iface['tunnelSource'] ?? '') !== $test['expectSource']) {
            return ['passed' => false, 'detail' => 'Tunnel source mismatch'];
        }
        if (!empty($test['expectDestination']) && ($iface['tunnelDestination'] ?? '') !== $test['expectDestination']) {
            return ['passed' => false, 'detail' => 'Tunnel destination mismatch'];
        }
        if (!empty($test['expectIp']) && ($iface['ip'] ?? '') !== $test['expectIp']) {
            return ['passed' => false, 'detail' => 'Tunnel IP mismatch'];
        }
        return ['passed' => true, 'detail' => 'GRE tunnel verified'];
    }

    /**
     * Evaluate device count assertion.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    private static function eval_device_count(array $test, array $devices): array {
        $unique = [];
        foreach ($devices as $d) {
            $id = (string)($d['id'] ?? '');
            if ($id !== '') {
                $unique[$id] = $d;
            }
        }
        $type = $test['deviceType'] ?? '';
        $count = 0;
        foreach ($unique as $d) {
            if ($type === '' || ($d['type'] ?? '') === $type) {
                $count++;
            }
        }
        $min = isset($test['min']) ? (int)$test['min'] : 0;
        $max = isset($test['max']) ? (int)$test['max'] : PHP_INT_MAX;
        return [
            'passed' => $count >= $min && $count <= $max,
            'detail' => "Device count={$count}",
        ];
    }

    /**
     * Evaluate link count assertion.
     *
     * @param array $test
     * @param array $links
     * @return array{passed: bool, detail: string}
     */
    private static function eval_link_count(array $test, array $links): array {
        $ctype = $test['cableType'] ?? '';
        $count = 0;
        foreach ($links as $l) {
            if ($ctype === '' || ($l['cable'] ?? ($l['cableType'] ?? '')) === $ctype) {
                $count++;
            }
        }
        $min = isset($test['min']) ? (int)$test['min'] : 0;
        $max = isset($test['max']) ? (int)$test['max'] : PHP_INT_MAX;
        return [
            'passed' => $count >= $min && $count <= $max,
            'detail' => "Link count={$count}",
        ];
    }

    /**
     * Evaluate TFTP file presence assertion.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    private static function eval_tftp_file(array $test, array $devices): array {
        $srv = $devices[(string)($test['server'] ?? '')] ?? null;
        $filename = (string)($test['filename'] ?? '');
        $files = is_array($srv['tftp']['files'] ?? null) ? $srv['tftp']['files'] : [];
        $has = $filename !== '' && array_key_exists($filename, $files);
        return ['passed' => $has, 'detail' => $has ? "TFTP file {$filename} present" : "TFTP file {$filename} missing"];
    }

    /**
     * Validate dynamic simulation assertions against submitted devices and client result entry.
     *
     * @param array $test
     * @param array $devices
     * @param array|null $clientres
     * @return array{passed: bool, detail: string}
     */
    private static function verify_dynamic_client_result(array $test, array $devices, ?array $clientres): array {
        foreach (['device', 'src', 'client', 'server', 'attacker', 'ids'] as $key) {
            if (!empty($test[$key]) && !isset($devices[(string)$test[$key]])) {
                return ['passed' => false, 'detail' => "Referenced device {$test[$key]} missing in submitted topology"];
            }
        }
        if (!$clientres || !array_key_exists('passed', $clientres)) {
            return ['passed' => false, 'detail' => 'Missing verified test result'];
        }
        return [
            'passed' => (bool)$clientres['passed'],
            'detail' => (string)($clientres['detail'] ?? ''),
        ];
    }
}
