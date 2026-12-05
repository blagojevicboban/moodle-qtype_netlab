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
 * Server check of the defences of a submitted topology.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_netlab\local;

/**
 * Checks the settings of DHCP snooping, ARP inspection, firewall zones, proxies, wireless protection and detection.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class defence {
    /**
     * Check one defence.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    public static function evaluate(array $test, array $devices): array {
        $name = (string)(($test['device'] ?? '') ?: ($test['server'] ?? ''));
        $dev = $devices[$name] ?? [];
        switch ($test['type']) {
            case 'dhcp_snooping':
                $port = (string)($test['trustedPort'] ?? '');
                $passed = !empty($dev['dhcpSnooping']['enabled'])
                    && ($port === '' || !empty(verifier::find_interface($dev, $port)['dhcpTrust']));
                break;
            case 'arp_inspection':
                $passed = !empty($dev['arpInspection']['enabled']);
                break;
            case 'port_zone':
                $iface = $dev ? verifier::find_interface($dev, (string)($test['iface'] ?? '')) : null;
                $passed = $iface !== null && ($iface['zone'] ?? '') === ($test['zone'] ?? null);
                break;
            case 'proxy_block':
                $passed = !empty($dev['forwardProxy']['enabled'])
                    && self::is_blocked($dev['forwardProxy']['blocked'] ?? null, (string)($test['domain'] ?? ''));
                break;
            case 'wifi_security':
                $wifi = $dev['wireless'] ?? [];
                $passed = ($wifi['security'] ?? '') === (($test['security'] ?? '') ?: 'wpa2')
                    && (empty($test['hidden']) || !empty($wifi['hidden']))
                    && (empty($test['macFilter']) || !empty($wifi['macFilter']));
                break;
            case 'syn_cookies':
                $passed = !empty($dev['synCookies']);
                break;
            default:
                $passed = !empty($dev['ids']['enabled']);
        }
        $what = str_replace('_', ' ', $test['type']);
        return ['passed' => $passed, 'detail' => "{$name}: {$what} " . ($passed ? 'in place' : 'missing')];
    }

    /**
     * Whether a proxy refuses a host name: the domain itself or a name below it.
     *
     * @param mixed $blocked
     * @param string $host
     * @return bool
     */
    private static function is_blocked($blocked, string $host): bool {
        $name = strtolower($host);
        foreach (is_array($blocked) ? $blocked : [] as $domain) {
            $wanted = strtolower((string)$domain);
            if ($wanted !== '' && ($name === $wanted || substr($name, -strlen($wanted) - 1) === ".{$wanted}")) {
                return true;
            }
        }
        return false;
    }
}
