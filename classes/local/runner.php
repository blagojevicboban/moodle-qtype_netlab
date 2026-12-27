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

namespace qtype_netlab\local;

/**
 * Optional server-side Node.js grading client (CodeLab Runner POST /netlab/grade).
 *
 * When configured by the site administrator, dynamic simulation assertions (ping, OSPF, HTTP, DHCP, NAT, BGP, etc.)
 * are re-evaluated deterministically on the runner from the submitted topology JSON so client-forged results cannot
 * inflate exam scores.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class runner {
    /** @var int Seconds before retrying the same answer after a runner failure. */
    public const RETRY_AFTER = 300;

    /**
     * Whether a runner URL and HMAC secret are configured.
     *
     * @return bool
     */
    public static function is_configured(): bool {
        $url = trim((string) get_config('qtype_netlab', 'runnerurl'));
        $secret = trim((string) get_config('qtype_netlab', 'runnersecret'));
        return $url !== '' && $secret !== '';
    }

    /**
     * Sign a request body using the CodeLab Runner HMAC-SHA256 protocol.
     *
     * @param string $body JSON request body
     * @param string $secret shared HMAC secret
     * @param string $site Moodle site identifier
     * @param int $timestamp Unix timestamp in seconds
     * @param string $nonce random 16-64 character nonce
     * @return string[] HTTP headers
     */
    public static function sign(string $body, string $secret, string $site, int $timestamp, string $nonce): array {
        $signed = $timestamp . "\n" . $nonce . "\n" . $body;
        $raw = hash_hmac('sha256', $signed, $secret, true);
        $sig = rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
        return [
            'Content-Type: application/json',
            'X-CodeLab-Site: ' . $site,
            'X-CodeLab-Time: ' . $timestamp,
            'X-CodeLab-Nonce: ' . $nonce,
            'X-CodeLab-Signature: ' . $sig,
        ];
    }

    /**
     * Evaluate dynamic assertions on the runner (or read from cache).
     *
     * @param array $topology submitted netlab/v1 topology
     * @param array $tests dynamic tests to evaluate
     * @return array<string, array>|null map of test id => result array, or null when unavailable/failed
     */
    public static function grade(array $topology, array $tests): ?array {
        if (empty($tests) || !self::is_configured()) {
            return null;
        }
        $body = json_encode(['topology' => $topology, 'tests' => array_values($tests)]);
        if (!is_string($body)) {
            return null;
        }
        $cache = \cache::make('qtype_netlab', 'grades');
        $key = sha1(trim((string) get_config('qtype_netlab', 'runnerurl')) . "\n" . $body);
        $known = $cache->get($key);
        if (is_array($known) && ($known['results'] !== null || $known['time'] > time() - self::RETRY_AFTER)) {
            return $known['results'];
        }
        $results = self::request($body);
        $cache->set($key, ['time' => time(), 'results' => $results]);
        return $results;
    }

    /**
     * Send one signed grading request to the runner.
     *
     * @param string $body JSON request body
     * @return array<string, array>|null map of test id => result array, or null on failure
     */
    private static function request(string $body): ?array {
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');
        $base = rtrim(trim((string) get_config('qtype_netlab', 'runnerurl')), '/');
        $secret = trim((string) get_config('qtype_netlab', 'runnersecret'));
        $timeout = max(3, min(60, (int) (get_config('qtype_netlab', 'runnertimeout') ?: 15)));
        $nonce = bin2hex(random_bytes(16));
        $headers = self::sign($body, $secret, $CFG->wwwroot, time(), $nonce);

        $curl = new \curl();
        $curl->setHeader($headers);
        $response = $curl->post($base . '/netlab/grade', $body, [
            'CURLOPT_TIMEOUT' => $timeout,
            'CURLOPT_CONNECTTIMEOUT' => min(5, $timeout),
        ]);
        if ($curl->get_errno()) {
            return null;
        }
        $info = $curl->get_info();
        if (($info['http_code'] ?? 0) !== 200) {
            return null;
        }
        $decoded = json_decode((string) $response, true);
        if (!is_array($decoded) || empty($decoded['ok']) || !is_array($decoded['results'] ?? null)) {
            return null;
        }
        $byid = [];
        foreach ($decoded['results'] as $idx => $res) {
            if (!is_array($res)) {
                continue;
            }
            $id = isset($res['id']) ? (string) $res['id'] : ('T' . ($idx + 1));
            $byid[$id] = $res;
        }
        return $byid;
    }
}
