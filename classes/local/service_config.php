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
 * Server check of the service and virtual machine settings of a submitted topology.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_netlab\local;

/**
 * Checks the settings of the services of a server or router.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class service_config {
    /** @var string[] Assertion types this class checks. */
    public const TYPES = ['dns_record', 'http_vhost', 'proxy_pass', 'dhcp_reservation', 'ftp_file'];

    /**
     * Check one setting of a service.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    public static function evaluate(array $test, array $devices): array {
        $server = (string)($test['server'] ?? '');
        $dev = $devices[$server] ?? [];
        switch ($test['type']) {
            case 'dns_record':
                $what = 'record ' . ($test['name'] ?? '');
                $passed = self::dns_record($test, $dev);
                break;
            case 'http_vhost':
                $what = 'virtual host ' . ($test['host'] ?? '');
                $passed = self::http_vhost($test, $dev);
                break;
            case 'proxy_pass':
                $what = 'proxy_pass to ' . ($test['upstream'] ?? '');
                $passed = self::proxy_pass($test, $dev);
                break;
            case 'dhcp_reservation':
                $what = 'reservation of ' . ($test['ip'] ?? '');
                $passed = self::dhcp_reservation($test, $dev);
                break;
            default:
                $what = 'file ' . ($test['filename'] ?? '');
                $passed = !empty($dev['ftp']['enabled'])
                    && array_key_exists((string)($test['filename'] ?? ''), self::items($dev['ftp']['files'] ?? null));
        }
        return ['passed' => $passed, 'detail' => "{$server}: {$what} " . ($passed ? 'present' : 'missing')];
    }

    /**
     * A value of the submitted topology as an array.
     *
     * @param mixed $value
     * @return array
     */
    private static function items($value): array {
        return is_array($value) ? $value : [];
    }

    /**
     * Compare two names without case and without the final dot.
     *
     * @param mixed $a
     * @param mixed $b
     * @return bool
     */
    private static function same($a, $b): bool {
        return rtrim(strtolower((string)$a), '.') === rtrim(strtolower((string)$b), '.');
    }

    /**
     * Whether the DNS server holds a record.
     *
     * @param array $test
     * @param array $dev
     * @return bool
     */
    private static function dns_record(array $test, array $dev): bool {
        if (empty($dev['dns']['enabled'])) {
            return false;
        }
        foreach (self::items($dev['dns']['records'] ?? null) as $record) {
            if (
                self::same($record['name'] ?? '', $test['name'] ?? '')
                    && self::same($record['type'] ?? '', ($test['recordType'] ?? '') ?: 'A')
                    && (empty($test['value']) || self::same($record['value'] ?? '', $test['value']))
            ) {
                return true;
            }
        }
        return false;
    }

    /**
     * Whether the web server has a virtual host.
     *
     * @param array $test
     * @param array $dev
     * @return bool
     */
    private static function http_vhost(array $test, array $dev): bool {
        if (empty($dev['http']['enabled'])) {
            return false;
        }
        foreach (self::items($dev['http']['vhosts'] ?? null) as $vhost) {
            if (
                self::same($vhost['host'] ?? '', $test['host'] ?? '')
                    && (empty($test['documentRoot']) || ($vhost['documentRoot'] ?? '') === $test['documentRoot'])
            ) {
                return true;
            }
        }
        return false;
    }

    /**
     * Whether a proxy rule names all the wanted upstreams.
     *
     * @param array $test
     * @param array $dev
     * @return bool
     */
    private static function proxy_pass(array $test, array $dev): bool {
        $wanted = array_filter(array_map('trim', explode(',', (string)($test['upstream'] ?? ''))));
        if (empty($dev['http']['enabled']) || !$wanted) {
            return false;
        }
        foreach (self::items($dev['http']['proxy'] ?? null) as $rule) {
            if (!array_diff($wanted, self::items($rule['upstreams'] ?? null))) {
                return true;
            }
        }
        return false;
    }

    /**
     * Whether the DHCP server reserves an address, optionally for one MAC address.
     *
     * @param array $test
     * @param array $dev
     * @return bool
     */
    private static function dhcp_reservation(array $test, array $dev): bool {
        $hex = fn($mac) => preg_replace('/[^0-9a-f]/', '', strtolower((string)$mac));
        foreach (self::items($dev['dhcp']['reservations'] ?? null) as $reservation) {
            if (
                ($reservation['ip'] ?? '') === ($test['ip'] ?? '')
                    && (empty($test['mac']) || $hex($reservation['mac'] ?? '') === $hex($test['mac']))
            ) {
                return true;
            }
        }
        return false;
    }
}
