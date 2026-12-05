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
 * Server-side twin of filter_netlab/engine/cabling and the cable checks of the grader.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_netlab\local;

/**
 * Checks the cables of a submitted topology.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cabling {
    /** @var string[] Wire colours. */
    private const WIRES = ['wo', 'o', 'wg', 'g', 'wb', 'b', 'wbr', 'br'];

    /** @var array Wire order of the standards. */
    private const STANDARDS = [
        'T568A' => ['wg', 'g', 'wo', 'b', 'wb', 'o', 'wbr', 'br'],
        'T568B' => ['wo', 'o', 'wg', 'b', 'wb', 'g', 'wbr', 'br'],
    ];

    /** @var array Longest segment of each category in metres. */
    private const MAXLENGTH = ['cat5e' => 100, 'cat6' => 100, 'stp' => 100, 'coax' => 185, 'fiber_mm' => 550, 'fiber_sm' => 10000];

    /**
     * Check how the cable between two devices is wired.
     *
     * @param array $test
     * @param array $links
     * @return array{passed: bool, detail: string}
     */
    public static function evaluate_wiring(array $test, array $links): array {
        $from = (string)($test['from'] ?? '');
        $to = (string)($test['to'] ?? '');
        $link = self::find_link($links, $from, $to);
        if (!is_array($link['wiring'] ?? null)) {
            return ['passed' => false, 'detail' => "No wired cable between {$from} and {$to}"];
        }
        [$type, $standards] = self::test_cable($link['wiring']);
        $passed = $type === ($test['expect'] ?? 'straight')
            && (empty($test['standard']) || in_array($test['standard'], $standards, true));
        return ['passed' => $passed, 'detail' => "Cable {$from} - {$to} is {$type}"];
    }

    /**
     * Check the category and length of the cable between two devices.
     *
     * @param array $test
     * @param array $links
     * @return array{passed: bool, detail: string}
     */
    public static function evaluate_media(array $test, array $links): array {
        $from = (string)($test['from'] ?? '');
        $to = (string)($test['to'] ?? '');
        $link = self::find_link($links, $from, $to);
        $category = (string)($link['media']['category'] ?? '');
        if ($category === '') {
            return ['passed' => false, 'detail' => "No cable category chosen between {$from} and {$to}"];
        }
        $wanted = array_filter(array_map('trim', explode(',', (string)($test['category'] ?? ''))));
        $length = (float)($link['media']['length'] ?? 0);
        $toolong = isset(self::MAXLENGTH[$category]) && $length > self::MAXLENGTH[$category];
        $wired = !is_array($link['wiring'] ?? null) || self::test_cable($link['wiring'])[0] !== 'faulty';
        $passed = (!$wanted || in_array($category, $wanted, true)) && !$toolong && $wired;
        return ['passed' => $passed, 'detail' => "Cable {$from} - {$to} is {$category}, {$length} m"];
    }

    /**
     * Result of the cable tester.
     *
     * @param array $wiring
     * @return array Type ('straight', 'crossover' or 'faulty') and the standards of both plugs
     */
    public static function test_cable(array $wiring): array {
        $plugs = [];
        foreach (['a', 'b'] as $end) {
            $plug = [];
            for ($i = 0; $i < 8; $i++) {
                $wire = $wiring[$end][$i] ?? '';
                $plug[] = in_array($wire, self::WIRES, true) ? $wire : '';
            }
            $plugs[] = $plug;
        }
        [$a, $b] = $plugs;
        $standards = array_map(fn($plug) => array_search($plug, self::STANDARDS, true) ?: null, $plugs);

        foreach ($plugs as $plug) {
            foreach ([[0, 1], [2, 5], [3, 4], [6, 7]] as [$x, $y]) {
                [$first, $second] = [preg_replace('/^w/', '', $plug[$x]), preg_replace('/^w/', '', $plug[$y])];
                if ($plug[$x] !== '' && $plug[$y] !== '' && $first !== $second) {
                    return ['faulty', $standards];
                }
            }
        }
        $shorted = [];
        foreach ((array)($wiring['shorts'] ?? []) as $short) {
            $shorted = array_merge($shorted, array_map('intval', (array)$short));
        }
        $map = '';
        foreach ($a as $i => $wire) {
            $once = $wire !== '' && count(array_keys($a, $wire, true)) === 1 && count(array_keys($b, $wire, true)) === 1;
            $map .= $once && !in_array($i + 1, $shorted, true) ? (string)(array_search($wire, $b, true) + 1) : '0';
        }
        if ($map === '12345678') {
            return ['straight', $standards];
        }
        return [in_array($map, ['36145278', '36178245', '36187245'], true) ? 'crossover' : 'faulty', $standards];
    }

    /**
     * The link between two devices.
     *
     * @param array $links
     * @param string $from
     * @param string $to
     * @return array|null
     */
    private static function find_link(array $links, string $from, string $to): ?array {
        foreach ($links as $link) {
            if (!is_array($link)) {
                continue;
            }
            $a = explode(':', (string)($link['from'] ?? ''))[0];
            $b = explode(':', (string)($link['to'] ?? ''))[0];
            if (($a === $from && $b === $to) || ($a === $to && $b === $from)) {
                return $link;
            }
        }
        return null;
    }
}
