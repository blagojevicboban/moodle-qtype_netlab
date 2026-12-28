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

    /** @var int Largest request the runner takes, in bytes; the ready labs have some tens of kilobytes. */
    public const MAX_BYTES = 2097152;

    /**
     * Whether there is a runner to ask: its own URL and secret, or the connection key of CodeLab when the administrator
     * allows its use.
     *
     * @return bool
     */
    public static function is_configured(): bool {
        return self::connection() !== null;
    }

    /**
     * The runner that is asked. The URL and secret of this plugin come first, then the connection key of tiny_codelab.
     *
     * @return array|null keys url, secret and site, or null when there is no runner
     */
    public static function connection(): ?array {
        $url = rtrim(trim((string) get_config('qtype_netlab', 'runnerurl')), '/');
        $secret = trim((string) get_config('qtype_netlab', 'runnersecret'));
        if ($url !== '' && $secret !== '') {
            return ['url' => $url, 'secret' => $secret, 'site' => self::site()];
        }
        if (!get_config('qtype_netlab', 'usecodelabkey')) {
            return null;
        }
        return self::decode_key((string) get_config('tiny_codelab', 'cloudkey'));
    }

    /**
     * Read a connection key of CodeLab: base64 of a JSON object with url (wss://...), secret and site. A hosted runner
     * finds the customer by the site of the key, which is not the identifier made from the address of this Moodle.
     *
     * @param string $key
     * @return array|null keys url (https://...), secret and site, or null when the key cannot be used
     */
    public static function decode_key(string $key): ?array {
        $data = json_decode((string) base64_decode(trim($key), true), true);
        if (!is_array($data)) {
            return null;
        }
        $part = fn(string $name): string => is_string($data[$name] ?? null) ? trim($data[$name]) : '';
        // Only an encrypted address: the answers of the students go over the internet.
        if (!preg_match('~^(?:wss|https)://(.+)$~i', rtrim($part('url'), '/'), $m) || $part('secret') === '') {
            return null;
        }
        return ['url' => 'https://' . $m[1], 'secret' => $part('secret'), 'site' => $part('site') ?: self::site()];
    }

    /**
     * The identifier of this site for the runner, the same as tiny_codelab uses (a runner may have a secret for each site).
     *
     * @return string first 12 characters of the SHA-1 of the site address
     */
    public static function site(): string {
        global $CFG;
        return substr(sha1($CFG->wwwroot), 0, 12);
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
        $connection = self::connection();
        if (empty($tests) || $connection === null) {
            return null;
        }
        $body = json_encode(['topology' => $topology, 'tests' => array_values($tests)]);
        if (!is_string($body) || strlen($body) > self::MAX_BYTES) {
            // Only the topology can cause this. The results of the browser must not count, or a student could choose them.
            return self::all_failed($tests);
        }
        $cache = \cache::make('qtype_netlab', 'grades');
        $key = sha1($connection['url'] . "\n" . $body);
        $known = $cache->get($key);
        if (is_array($known) && ($known['results'] !== null || $known['time'] > time() - self::RETRY_AFTER)) {
            return $known['results'];
        }
        $results = self::request($body, $connection);
        $cache->set($key, ['time' => time(), 'results' => $results]);
        return $results;
    }

    /**
     * Failed results for an answer the runner cannot get.
     *
     * @param array $tests dynamic tests
     * @return array<string, array>
     */
    private static function all_failed(array $tests): array {
        $results = [];
        foreach (array_values($tests) as $idx => $test) {
            $id = (string) ($test['id'] ?? ('T' . ($idx + 1)));
            $results[$id] = ['id' => $id, 'passed' => false, 'detail' => 'The topology could not be simulated'];
        }
        return $results;
    }

    /**
     * Send one signed grading request to the runner.
     *
     * @param string $body JSON request body
     * @param array $connection keys url, secret and site
     * @return array<string, array>|null map of test id => result array, or null on failure
     */
    private static function request(string $body, array $connection): ?array {
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');
        $timeout = max(3, min(60, (int) (get_config('qtype_netlab', 'runnertimeout') ?: 15)));
        $nonce = bin2hex(random_bytes(16));
        $headers = self::sign($body, $connection['secret'], $connection['site'], time(), $nonce);

        $curl = new \curl();
        $curl->setHeader($headers);
        $response = $curl->post($connection['url'] . '/netlab/grade', $body, [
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
