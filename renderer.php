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
 * NetLab question renderer class.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Renders the interactive NetLab simulator inside a Moodle quiz attempt and review page.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_netlab_renderer extends qtype_with_combined_feedback_renderer {
    /**
     * Generate the formulation and interactive simulator controls.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    public function formulation_and_controls(question_attempt $qa, question_display_options $options): string {
        if (class_exists('\\local_labtutor\\local\\question')) {
            \local_labtutor\local\question::mount($this->page, $qa, $options, 'netlab', ['shown' => true]);
        }
        $question = $qa->get_question();
        $inputname = $qa->get_qt_field_name('answer');
        $currentanswer = $qa->get_last_qt_var('answer', '');
        $containerid = 'qtype-netlab-' . $qa->get_outer_question_div_unique_id();

        $output = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        $output .= html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => $inputname,
            'id' => $containerid . '-input',
            'value' => $currentanswer,
        ]);
        $output .= html_writer::tag('div', '', [
            'id' => $containerid,
            'class' => 'qtype-netlab-mount',
        ]);

        $this->page->requires->js_call_amd('qtype_netlab/attempt-lazy', 'init', [[
            'containerId' => $containerid,
            'inputId' => $containerid . '-input',
            'preset' => $question->preset,
            'initialTopology' => $question->initialtopology,
            'gradingTests' => $question->gradingtests,
            'readOnly' => !empty($options->readonly),
            'lockTopology' => empty($question->allowtopologyedit),
        ]]);

        // Show server-verified per-assertion test breakdown during review / feedback.
        if ($options->feedback && $currentanswer !== '') {
            $decoded = qtype_netlab_question::decode_answer($currentanswer);
            if ($decoded) {
                $tests = json_decode($question->gradingtests ?: '[]', true);
                $grade = (is_array($tests) && count($tests) > 0)
                    ? \qtype_netlab\local\verifier::verify_and_grade($decoded, $tests)
                    : ($decoded['grade'] ?? []);
                if (!empty($grade['results'])) {
                    $rows = '';
                    foreach ($grade['results'] as $r) {
                        $icon = !empty($r['passed']) ? '✓' : '✕';
                        $cls = !empty($r['passed']) ? 'text-success' : 'text-danger';
                        $rows .= html_writer::tag(
                            'li',
                            html_writer::tag('strong', $icon . ' ' . s($r['label'] ?? '')) . ': ' . s($r['detail'] ?? ''),
                            ['class' => $cls]
                        );
                    }
                    $output .= html_writer::tag('ul', $rows, ['class' => 'qtype-netlab-results mt-2']);
                }
            }
        }

        return $output;
    }
}
