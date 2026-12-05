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

namespace qtype_netlab;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/format/xml/format.php');

/**
 * Moodle XML import and export of NetLab questions.
 *
 * @package    qtype_netlab
 * @category   test
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class xml_test extends \advanced_testcase {
    /**
     * Every question of the bank in examples/ is read with its preset, assertions and feedback fields.
     *
     * @covers \qtype_netlab::import_from_xml
     */
    public function test_question_bank_imports(): void {
        $files = glob(__DIR__ . '/../examples/rm-3/*.xml');
        $this->assertCount(5, $files);
        foreach ($files as $file) {
            $format = new \qformat_xml();
            $questions = $format->readquestions(file($file));
            $netlab = array_filter($questions, fn($q) => $q->qtype === 'netlab');
            $this->assertGreaterThanOrEqual(5, count($netlab), basename($file));
            $this->assertLessThanOrEqual(8, count($netlab), basename($file));
            foreach ($netlab as $question) {
                $this->assertNotEmpty($question->preset);
                $tests = json_decode($question->gradingtests, true);
                $this->assertNotEmpty($tests, $question->name);
                $this->assertArrayHasKey('text', $question->correctfeedback);
            }
        }
    }

    /**
     * A question written to XML is read back unchanged.
     *
     * @covers \qtype_netlab::export_to_xml
     */
    public function test_export_and_import_agree(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category();
        $format = new \qformat_xml();
        $source = $format->readquestions(file(__DIR__ . '/../examples/rm-3/topic-4-virtualization.xml'));
        $question = array_values(array_filter($source, fn($q) => $q->qtype === 'netlab'))[0];
        $question->category = $category->id;
        $question->context = \context::instance_by_id($category->contextid);
        $question->createdby = 2;
        $question->modifiedby = 2;
        $question->timecreated = time();
        $question->timemodified = time();
        $question->idnumber = null;
        $saved = \question_bank::get_qtype('netlab')->save_question((object)[
            'category' => $category->id . ',' . $category->contextid, 'qtype' => 'netlab', 'createdby' => 2,
        ], $question);
        $data = \question_bank::load_question_data($saved->id);
        $data->contextid = $category->contextid;
        $xml = $format->writequestion($data);
        $again = $format->readquestions(explode("\n", "<quiz>\n{$xml}\n</quiz>"));
        $this->assertEquals($question->preset, $again[0]->preset);
        $this->assertEquals($question->correctfeedback['text'], $again[0]->correctfeedback['text']);
        $this->assertEquals(json_decode($question->gradingtests, true), json_decode($again[0]->gradingtests, true));
    }
}
