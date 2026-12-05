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
 * Server check of the virtual machine settings of a submitted topology.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_netlab\local;

/**
 * Checks the network mode and the forwarded ports of virtual machines and containers.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class virtual_machine {
    /**
     * Check one setting of a guest.
     *
     * @param array $test
     * @param array $devices
     * @return array{passed: bool, detail: string}
     */
    public static function evaluate(array $test, array $devices): array {
        $name = (string)($test['vm'] ?? '');
        $vm = $devices[$name]['vm'] ?? null;
        if (!is_array($vm)) {
            return ['passed' => false, 'detail' => "{$name}: not a virtual machine"];
        }
        if ($test['type'] === 'vm_network') {
            $vm += ['kind' => 'vm'];
            $passed = true;
            foreach (['host', 'mode', 'network', 'kind'] as $key) {
                if (!empty($test[$key]) && ($vm[$key] ?? '') !== $test[$key]) {
                    $passed = false;
                }
            }
            return ['passed' => $passed, 'detail' => "{$name}: {$vm['kind']} in " . ($vm['mode'] ?? '') . ' mode'];
        }
        $hostport = (int)($test['hostPort'] ?? 0);
        $port = (int)(($test['port'] ?? 0) ?: 80);
        $passed = false;
        foreach (is_array($vm['forwards'] ?? null) ? $vm['forwards'] : [] as $forward) {
            if ((int)($forward['hostPort'] ?? 0) === $hostport && (int)($forward['port'] ?? 0) === $port) {
                $passed = true;
            }
        }
        $state = $passed ? 'forwarded' : 'not forwarded';
        return ['passed' => $passed, 'detail' => "{$name}: host port {$hostport} {$state}"];
    }
}
