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
 * Server-side twin of the address plan and address class checks of filter_netlab/grader.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_netlab\local;

/**
 * Checks the addresses of a submitted topology.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class address_plan {
    /**
     * Check a whole address plan inside a block.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    public static function evaluate(array $test, array $devices): array {
        $parts = explode('/', (string)($test['base'] ?? ''));
        $base = count($parts) === 2 ? self::block($parts[0], (int)$parts[1]) : null;
        if (!$base) {
            return ['passed' => false, 'detail' => 'Invalid base block'];
        }
        $used = [];
        $assigned = [];
        foreach ((array)($test['subnets'] ?? []) as $wanted) {
            [$error, $subnet] = self::check_subnet($test, $base, (array)$wanted, $devices, $used);
            if ($error !== null) {
                return ['passed' => false, 'detail' => $error];
            }
            foreach ($assigned as $other) {
                if ($subnet['first'] <= $other['last'] && $other['first'] <= $subnet['last']) {
                    return ['passed' => false, 'detail' => "Subnets overlap: {$other['text']} and {$subnet['text']}"];
                }
            }
            $assigned[] = $subnet;
        }
        if (!$assigned) {
            return ['passed' => false, 'detail' => 'The address plan lists no subnets'];
        }
        return ['passed' => true, 'detail' => 'Address plan verified: ' . implode(', ', array_column($assigned, 'text'))];
    }

    /**
     * Check the class, scope and mask of one address.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    public static function evaluate_class(array $test, array $devices): array {
        $devname = (string)($test['device'] ?? '');
        $dev = $devices[$devname] ?? null;
        $iface = $dev ? verifier::find_interface($dev, (string)($test['iface'] ?? 'FastEthernet0')) : null;
        $ip = (string)($iface['ip'] ?? '');
        $number = ip2long($ip);
        if ($number === false) {
            return ['passed' => false, 'detail' => "{$devname} has no IPv4 address"];
        }
        $class = self::address_class($number);
        $scope = self::scope($number);
        $passed = (empty($test['ipClass']) || $test['ipClass'] === $class)
            && (empty($test['scope']) || $test['scope'] === $scope)
            && (empty($test['mask']) || ($iface['mask'] ?? '') === $test['mask']);
        return ['passed' => $passed, 'detail' => "{$devname}: {$ip} is a {$scope} class {$class} address"];
    }

    /**
     * Check one subnet of a plan.
     *
     * @param array $test
     * @param array $base
     * @param array $wanted
     * @param array $devices
     * @param array $used Addresses already taken, extended by this call
     * @return array Error text or null, and the subnet or null
     */
    private static function check_subnet(array $test, array $base, array $wanted, array $devices, array &$used): array {
        $refs = (array)($wanted['devices'] ?? []);
        $needed = self::needed_prefix(max((int)($wanted['hosts'] ?? 0), count($refs)));
        $subnet = null;
        foreach ($refs as $ref) {
            [$devname, $ifname] = array_pad(explode(':', (string)$ref, 2), 2, 'FastEthernet0');
            $dev = $devices[$devname] ?? null;
            $iface = $dev ? verifier::find_interface($dev, $ifname) : null;
            $prefix = self::mask_prefix((string)($iface['mask'] ?? ''));
            $own = $prefix === null ? null : self::block((string)($iface['ip'] ?? ''), $prefix);
            if (!$own) {
                return ["Missing IP/mask on {$ref}", null];
            }
            if ($subnet && $subnet['text'] !== $own['text']) {
                return ["{$ref} is in {$own['text']}, the others in {$subnet['text']}", null];
            }
            $subnet = $own;
            if ($own['first'] < $base['first'] || $own['last'] > $base['last']) {
                return ["{$ref}: {$own['text']} is outside {$base['text']}", null];
            }
            if ($own['address'] === $own['first'] || $own['address'] === $own['last']) {
                return ["{$ref}: {$iface['ip']} is the network or broadcast address", null];
            }
            if (isset($used[$own['address']])) {
                return ["Address {$iface['ip']} is used twice", null];
            }
            $used[$own['address']] = true;
            $error = self::size_error($test, $wanted, $prefix, $needed);
            if ($error !== null) {
                return ["{$ref}: {$error}", null];
            }
        }
        return $subnet ? [null, $subnet] : ['A subnet of the plan lists no interfaces', null];
    }

    /**
     * Why a mask does not fit the plan, or null.
     *
     * @param array $test
     * @param array $wanted
     * @param int $prefix
     * @param int|null $needed
     * @return string|null
     */
    private static function size_error(array $test, array $wanted, int $prefix, ?int $needed): ?string {
        $hosts = (int)($wanted['hosts'] ?? 0);
        $fixed = (int)($test['fixedPrefix'] ?? 0);
        if ($fixed) {
            $fits = $prefix === $fixed && $needed !== null && $prefix <= $needed;
            return $fits ? null : "expected the fixed mask /{$fixed}, got /{$prefix}";
        }
        if ($needed === null || $prefix > $needed) {
            return "/{$prefix} is too small for {$hosts} hosts";
        }
        if (($test['optimal'] ?? true) !== false && $prefix < $needed) {
            return "/{$prefix} wastes addresses, /{$needed} is enough for {$hosts} hosts";
        }
        return null;
    }

    /**
     * The block that holds an address.
     *
     * @param string $ip
     * @param int $prefix
     * @return array|null
     */
    private static function block(string $ip, int $prefix): ?array {
        $number = ip2long($ip);
        if ($number === false || $prefix < 0 || $prefix > 32) {
            return null;
        }
        $mask = $prefix === 0 ? 0 : (0xffffffff << (32 - $prefix)) & 0xffffffff;
        $first = $number & $mask;
        return [
            'address' => $number,
            'first' => $first,
            'last' => $first | (~$mask & 0xffffffff),
            'text' => long2ip($first) . '/' . $prefix,
        ];
    }

    /**
     * Prefix length of a contiguous mask.
     *
     * @param string $mask
     * @return int|null
     */
    private static function mask_prefix(string $mask): ?int {
        $number = ip2long($mask);
        if ($number === false) {
            return null;
        }
        $bits = str_pad(decbin($number), 32, '0', STR_PAD_LEFT);
        return preg_match('/^1*0*$/', $bits) ? substr_count($bits, '1') : null;
    }

    /**
     * Longest prefix that holds a number of hosts.
     *
     * @param int $hosts
     * @return int|null
     */
    private static function needed_prefix(int $hosts): ?int {
        for ($prefix = 30; $prefix >= 0; $prefix--) {
            if ((1 << (32 - $prefix)) - 2 >= max(1, $hosts)) {
                return $prefix;
            }
        }
        return null;
    }

    /**
     * Classful address class.
     *
     * @param int $number
     * @return string
     */
    private static function address_class(int $number): string {
        $first = $number >> 24;
        foreach ([1 => 'this', 127 => 'A', 128 => 'loopback', 192 => 'B', 224 => 'C', 240 => 'D'] as $limit => $name) {
            if ($first < $limit) {
                return $name;
            }
        }
        return 'E';
    }

    /**
     * Public, private or another reserved range.
     *
     * @param int $number
     * @return string
     */
    private static function scope(int $number): string {
        $ranges = [
            ['10.0.0.0', 8, 'private'], ['172.16.0.0', 12, 'private'], ['192.168.0.0', 16, 'private'],
            ['127.0.0.0', 8, 'loopback'], ['169.254.0.0', 16, 'linklocal'], ['224.0.0.0', 4, 'multicast'],
            ['240.0.0.0', 4, 'reserved'], ['0.0.0.0', 8, 'reserved'],
        ];
        foreach ($ranges as [$network, $prefix, $name]) {
            if (($number >> (32 - $prefix)) === (ip2long($network) >> (32 - $prefix))) {
                return $name;
            }
        }
        return 'public';
    }
}
