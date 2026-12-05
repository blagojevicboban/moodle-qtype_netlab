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
 * Personal values of a NetLab question: each attempt gets its own networks and numbers.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_netlab\local;

/**
 * Replaces the placeholders {net:name/prefix}, {num:name:min-max}, {net:name}, {num:name}, {mask:name} and {host:name+n}.
 *
 * A definition (with a prefix or a range) may stand in any of the texts; the same name gives the same value everywhere.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class personal {
    /**
     * Replace the placeholders in several texts of one question.
     *
     * @param array $texts Strings keyed by any name
     * @param int $seed Seed of the attempt
     * @return array The same keys with the placeholders replaced
     */
    public static function expand(array $texts, int $seed): array {
        $all = implode("\n", $texts);
        $nets = [];
        preg_match_all('/\{net:([a-z][a-z0-9_]*)\/(\d{1,2})\}/i', $all, $matches, PREG_SET_ORDER);
        foreach ($matches as $m) {
            $prefix = (int)$m[2];
            if (!isset($nets[$m[1]]) && $prefix >= 8 && $prefix <= 30) {
                $index = self::random($seed, 'net:' . $m[1], 0, (1 << ($prefix - 8)) - 1);
                $nets[$m[1]] = [(10 << 24) + ($index << (32 - $prefix)), $prefix];
            }
        }
        $numbers = [];
        preg_match_all('/\{num:([a-z][a-z0-9_]*):(\d{1,9})-(\d{1,9})\}/i', $all, $matches, PREG_SET_ORDER);
        foreach ($matches as $m) {
            if (!isset($numbers[$m[1]]) && (int)$m[2] <= (int)$m[3]) {
                $numbers[$m[1]] = self::random($seed, 'num:' . $m[1], (int)$m[2], (int)$m[3]);
            }
        }

        $replace = function (array $m) use ($nets, $numbers): string {
            $kind = strtolower($m[1]);
            $name = $m[2];
            if ($kind === 'num') {
                return isset($numbers[$name]) ? (string)$numbers[$name] : $m[0];
            }
            if (!isset($nets[$name])) {
                return $m[0];
            }
            [$network, $prefix] = $nets[$name];
            if ($kind === 'mask') {
                return long2ip((0xffffffff << (32 - $prefix)) & 0xffffffff);
            }
            if ($kind === 'host') {
                $offset = isset($m[3]) ? (int)$m[3] : 0;
                return long2ip($network + $offset);
            }
            return long2ip($network) . '/' . $prefix;
        };
        $pattern = '/\{(net|num|mask|host):([a-z][a-z0-9_]*)(?:\+(\d{1,9})|\/\d{1,2}|:\d{1,9}-\d{1,9})?\}/i';
        return array_map(fn($text) => preg_replace_callback($pattern, $replace, (string)$text), $texts);
    }

    /**
     * Deterministic number between two limits for a seed and a name.
     *
     * @param int $seed
     * @param string $name
     * @param int $min
     * @param int $max
     * @return int
     */
    private static function random(int $seed, string $name, int $min, int $max): int {
        $number = hexdec(substr(hash('sha256', $seed . ':' . $name), 0, 12));
        return $min + (int)($number % ($max - $min + 1));
    }
}
