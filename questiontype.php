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
 * NetLab question type class.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/engine/lib.php');

/**
 * The NetLab network simulation question type.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_netlab extends question_type {
    /**
     * Extra database fields stored in qtype_netlab_options.
     *
     * @return array
     */
    public function extra_question_fields(): array {
        return [
            'qtype_netlab_options',
            'preset',
            'initialtopology',
            'gradingtests',
            'allowtopologyedit',
            'aihints',
        ];
    }

    /**
     * Save question options including combined feedback.
     *
     * @param object $question
     * @return object
     */
    public function save_question_options($question) {
        global $DB;
        $context = $question->context;
        $options = $DB->get_record('qtype_netlab_options', ['questionid' => $question->id]);
        if (!$options) {
            $options = new stdClass();
            $options->questionid = $question->id;
            $options->id = $DB->insert_record('qtype_netlab_options', $options);
        }

        $options->preset = $question->preset ?? 'troubleshooting_lab';
        $options->initialtopology = $question->initialtopology ?? '';
        $options->gradingtests = $question->gradingtests ?? '[]';
        $options->allowtopologyedit = !empty($question->allowtopologyedit) ? 1 : 0;
        $options->aihints = !empty($question->aihints) ? 1 : 0;
        $options = $this->save_combined_feedback_helper($options, $question, $context, true);
        $DB->update_record('qtype_netlab_options', $options);
        $this->save_hints($question, true);
        return $options;
    }

    /**
     * Load the options of a question, the combined feedback included.
     *
     * @param object $question
     * @return bool
     */
    public function get_question_options($question) {
        global $DB;
        if (!parent::get_question_options($question)) {
            return false;
        }
        $options = $DB->get_record('qtype_netlab_options', ['questionid' => $question->id], '*', MUST_EXIST);
        foreach (['correct', 'partiallycorrect', 'incorrect'] as $kind) {
            $question->options->{$kind . 'feedback'} = $options->{$kind . 'feedback'};
            $question->options->{$kind . 'feedbackformat'} = $options->{$kind . 'feedbackformat'};
        }
        $question->options->shownumcorrect = $options->shownumcorrect;
        return true;
    }

    /**
     * Write the combined feedback and the options of a question to Moodle XML.
     *
     * @param object $question
     * @param qformat_xml $format
     * @param mixed $extra
     * @return string
     */
    public function export_to_xml($question, qformat_xml $format, $extra = null) {
        return parent::export_to_xml($question, $format, $extra)
            . $format->write_combined_feedback($question->options, $question->id, $question->contextid);
    }

    /**
     * Read a question from Moodle XML.
     *
     * @param array $data
     * @param object $question
     * @param qformat_xml $format
     * @param mixed $extra
     * @return object|false
     */
    public function import_from_xml($data, $question, qformat_xml $format, $extra = null) {
        // The method of the base class expects answers, which this type does not have.
        if (($data['@']['type'] ?? '') !== $this->name()) {
            return false;
        }
        $imported = $format->import_headers($data);
        $imported->qtype = $this->name();
        $fields = $this->extra_question_fields();
        array_shift($fields);
        foreach ($fields as $field) {
            $imported->$field = $format->getpath($data, ['#', $field, 0, '#'], '');
        }
        $imported->aihints = (int) $imported->aihints;
        $format->import_combined_feedback($imported, $data, false);
        $format->import_hints($imported, $data, false, false, $format->get_format($imported->questiontextformat));
        return $imported;
    }

    /**
     * Populate question instance fields from question data.
     *
     * @param question_definition $question
     * @param object $questiondata
     */
    protected function initialise_question_instance(question_definition $question, $questiondata) {
        parent::initialise_question_instance($question, $questiondata);
        $this->initialise_combined_feedback($question, $questiondata, true);
    }

    /**
     * Move the files of the question to another context.
     *
     * @param int $questionid question id
     * @param int $oldcontextid old context id
     * @param int $newcontextid new context id
     */
    public function move_files($questionid, $oldcontextid, $newcontextid) {
        parent::move_files($questionid, $oldcontextid, $newcontextid);
        $this->move_files_in_combined_feedback($questionid, $oldcontextid, $newcontextid);
        $this->move_files_in_hints($questionid, $oldcontextid, $newcontextid);
    }

    /**
     * Delete the files of the question.
     *
     * @param int $questionid question id
     * @param int $contextid context id
     */
    protected function delete_files($questionid, $contextid) {
        parent::delete_files($questionid, $contextid);
        $this->delete_files_in_combined_feedback($questionid, $contextid);
        $this->delete_files_in_hints($questionid, $contextid);
    }
}
