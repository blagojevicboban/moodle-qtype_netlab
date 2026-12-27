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
 * Unit tests for the optional server-side NetLab runner client.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_netlab\local\runner
 */
final class runner_test extends \advanced_testcase {
    /**
     * Configuration check requires both URL and secret.
     */
    public function test_is_configured(): void {
        $this->resetAfterTest();
        $this->assertFalse(runner::is_configured());

        set_config('runnerurl', 'https://runner.example.com', 'qtype_netlab');
        $this->assertFalse(runner::is_configured());

        set_config('runnersecret', 'top-secret', 'qtype_netlab');
        $this->assertTrue(runner::is_configured());
    }

    /**
     * Request signing matches CodeLab Runner HMAC-SHA256 base64url headers.
     */
    public function test_sign(): void {
        $body = '{"topology":{},"tests":[]}';
        $headers = runner::sign($body, 'mysecret', 'https://moodle.example.com', 1700000000, 'abcdef1234567890');
        $this->assertContains('Content-Type: application/json', $headers);
        $this->assertContains('X-CodeLab-Site: https://moodle.example.com', $headers);
        $this->assertContains('X-CodeLab-Time: 1700000000', $headers);
        $this->assertContains('X-CodeLab-Nonce: abcdef1234567890', $headers);

        $expected = rtrim(strtr(base64_encode(
            hash_hmac('sha256', "1700000000\nabcdef1234567890\n" . $body, 'mysecret', true)
        ), '+/', '-_'), '=');
        $this->assertContains('X-CodeLab-Signature: ' . $expected, $headers);
    }

    /**
     * When configured, server-side runner results override forged client dynamic test results and are cached.
     *
     * @covers \qtype_netlab\local\verifier
     */
    public function test_verifier_uses_runner_and_caches(): void {
        $this->resetAfterTest();
        $topology = [
            'devices' => [
                ['id' => 'PC1', 'hostname' => 'PC1', 'type' => 'pc', 'interfaces' => []],
            ],
            'links' => [],
        ];
        $tests = [
            ['id' => 'T1', 'type' => 'ping', 'src' => 'PC1', 'dst' => '10.0.0.1', 'weight' => 1, 'label' => 'Ping'],
        ];
        $forged = [
            'topology' => $topology,
            'grade' => [
                'results' => [
                    ['id' => 'T1', 'passed' => true, 'detail' => 'forged'],
                ],
            ],
        ];

        // Without runner, dynamic test trusts client result.
        $clientonly = verifier::verify_and_grade($forged, $tests);
        $this->assertSame(1.0, $clientonly['fraction']);

        // With runner configured, server result overrides the forged pass.
        set_config('runnerurl', 'https://runner.example.com', 'qtype_netlab');
        set_config('runnersecret', 'top-secret', 'qtype_netlab');
        \curl::mock_response(json_encode([
            'ok' => true,
            'results' => [
                ['id' => 'T1', 'passed' => false, 'detail' => 'No route to host'],
            ],
        ]));
        $verified = verifier::verify_and_grade($forged, $tests);
        $this->assertSame(0.0, $verified['fraction']);
        $this->assertSame('No route to host', $verified['results'][0]['detail']);

        // Second call uses the application cache even if the mock now fails.
        \curl::mock_response('{"ok": false}');
        $cached = verifier::verify_and_grade($forged, $tests);
        $this->assertSame(0.0, $cached['fraction']);
    }

    /**
     * Privacy provider declares external forwarding to the runner.
     *
     * @covers \qtype_netlab\privacy\provider
     */
    public function test_privacy(): void {
        $collection = \qtype_netlab\privacy\provider::get_metadata(
            new \core_privacy\local\metadata\collection('qtype_netlab')
        );
        $items = $collection->get_collection();
        $this->assertCount(1, $items);
        $this->assertSame('runner', $items[0]->get_name());
        $this->assertSame(['topology', 'site'], array_keys($items[0]->get_privacy_fields()));
    }
}
