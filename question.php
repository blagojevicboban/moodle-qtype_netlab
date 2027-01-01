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
 * NetLab question definition class.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/question/type/questionbase.php');

use qtype_netlab\local\personal;
use qtype_netlab\local\verifier;

/**
 * Represents a NetLab interactive networking question.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_netlab_question extends question_graded_automatically {
    /** @var string Preset key when initialtopology is empty. */
    public $preset = 'troubleshooting_lab';

    /** @var string Initial netlab/v1 topology JSON. */
    public $initialtopology = '';

    /** @var string JSON array of weighted grading assertions. */
    public $gradingtests = '[]';

    /** @var int Whether students may add/remove devices and cables. */
    public $allowtopologyedit = 1;

    /** @var string Feedback for a fully correct response. */
    public $correctfeedback;

    /** @var int Format of correct feedback. */
    public $correctfeedbackformat;

    /** @var string Feedback for a partially correct response. */
    public $partiallycorrectfeedback;

    /** @var int Format of partially correct feedback. */
    public $partiallycorrectfeedbackformat;

    /** @var string Feedback for an incorrect response. */
    public $incorrectfeedback;

    /** @var int Format of incorrect feedback. */
    public $incorrectfeedbackformat;

    /** @var int Whether to show the number of correct parts. */
    public $shownumcorrect;

    /** @var int|bool May students ask the Lab Tutor for hints on this question. */
    public $aihints = 0;

    /**
     * Choose the personal values of a new attempt.
     *
     * @param question_attempt_step $step
     * @param int $variant
     */
    public function start_attempt(question_attempt_step $step, $variant) {
        $seed = random_int(1, 999999999);
        $step->set_qt_var('_seed', $seed);
        $this->personalise($seed);
    }

    /**
     * Restore the personal values of an existing attempt.
     *
     * @param question_attempt_step $step
     */
    public function apply_attempt_state(question_attempt_step $step) {
        $seed = $step->get_qt_var('_seed');
        if ($seed !== null) {
            $this->personalise((int)$seed);
        }
    }

    /**
     * Replace the placeholders of the texts, the initial topology and the grading assertions.
     *
     * @param int $seed
     */
    protected function personalise(int $seed): void {
        $texts = personal::expand([
            'questiontext' => (string)$this->questiontext,
            'generalfeedback' => (string)$this->generalfeedback,
            'initialtopology' => (string)$this->initialtopology,
            'gradingtests' => (string)$this->gradingtests,
        ], $seed);
        foreach ($texts as $property => $text) {
            $this->$property = $text;
        }
    }

    /**
     * Expected response variable carrying serialized topology + deterministic grade report.
     *
     * @return array
     */
    public function get_expected_data(): array {
        return ['answer' => PARAM_RAW];
    }

    /**
     * Decode stored JSON answer.
     *
     * @param string $answer
     * @return array|null
     */
    public static function decode_answer(string $answer): ?array {
        if ($answer === '') {
            return null;
        }
        $data = json_decode($answer, true);
        if (!is_array($data) || empty($data['topology']) || empty($data['grade'])) {
            return null;
        }
        return $data;
    }

    /**
     * Check whether response is complete enough to be graded.
     *
     * @param array $response
     * @return bool
     */
    public function is_complete_response(array $response): bool {
        if (!isset($response['answer']) || $response['answer'] === '') {
            return false;
        }
        $data = self::decode_answer($response['answer']);
        return $data !== null && isset($data['grade']['fraction']);
    }

    /**
     * Validation error message for incomplete responses.
     *
     * @param array $response
     * @return string
     */
    public function get_validation_error(array $response): string {
        if ($this->is_complete_response($response)) {
            return '';
        }
        return get_string('pleaseconfigurenetwork', 'qtype_netlab');
    }

    /**
     * Check if two responses are identical.
     *
     * @param array $prevresponse
     * @param array $newresponse
     * @return bool
     */
    public function is_same_response(array $prevresponse, array $newresponse): bool {
        return ($prevresponse['answer'] ?? '') === ($newresponse['answer'] ?? '');
    }

    /**
     * Grade student response using server-side verified assertion results (partial credit supported).
     *
     * @param array $response
     * @return array
     */
    public function grade_response(array $response): array {
        if (!$this->is_gradable_response($response)) {
            return [0.0, question_state::$gradedwrong];
        }
        $data = self::decode_answer($response['answer']);
        if (!$data) {
            return [0.0, question_state::$gradedwrong];
        }
        $tests = json_decode($this->gradingtests ?: '[]', true);
        if (!is_array($tests) || count($tests) === 0) {
            $fraction = max(0.0, min(1.0, (float)($data['grade']['fraction'] ?? 0.0)));
            return [$fraction, question_state::graded_state_for_fraction($fraction)];
        }
        $verified = verifier::verify_and_grade($data, $tests);
        $fraction = $verified['fraction'];
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }

    /**
     * Plain-text summary of the student's submitted network state and test results.
     *
     * @param array $response
     * @return string
     */
    public function summarise_response(array $response): string {
        $data = self::decode_answer($response['answer'] ?? '');
        if (!$data) {
            return get_string('noresponse', 'qtype_netlab');
        }
        $tests = json_decode($this->gradingtests ?: '[]', true);
        $g = (is_array($tests) && count($tests) > 0) ? verifier::verify_and_grade($data, $tests) : $data['grade'];
        $passed = (int)($g['passedCount'] ?? 0);
        $total = (int)($g['totalCount'] ?? 0);
        $pct = round(((float)($g['fraction'] ?? 0.0)) * 100);
        return "NetLab: {$passed}/{$total} tests passed ({$pct}%)";
    }

    /**
     * Summary of expected assertions.
     *
     * @return string
     */
    public function get_right_answer_summary(): string {
        $tests = json_decode($this->gradingtests ?: '[]', true);
        if (!is_array($tests) || count($tests) === 0) {
            return '';
        }
        $labels = array_map(fn($t) => $t['label'] ?? ($t['type'] ?? 'test'), $tests);
        return implode('; ', $labels);
    }

    /**
     * No single static correct response (multiple valid IP/VLSM/routing solutions exist).
     *
     * @return array
     */
    public function get_correct_response(): array {
        return [];
    }

    /**
     * Allow the files of the combined feedback and of the hints to be shown.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @param string $component
     * @param string $filearea
     * @param array $args
     * @param bool $forcedownload
     * @return bool
     */
    public function check_file_access($qa, $options, $component, $filearea, $args, $forcedownload) {
        if ($component == 'question' && in_array($filearea, ['correctfeedback', 'partiallycorrectfeedback', 'incorrectfeedback'])) {
            return $this->check_combined_feedback_file_access($qa, $options, $filearea, $args);
        }
        if ($component == 'question' && $filearea == 'hint') {
            return $this->check_hint_file_access($qa, $options, $args);
        }
        return parent::check_file_access($qa, $options, $component, $filearea, $args, $forcedownload);
    }
}
