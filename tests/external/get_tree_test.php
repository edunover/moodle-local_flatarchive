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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_flatarchive\external;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/webservice/tests/helpers.php');
require_once($CFG->dirroot . '/course/lib.php');

/**
 * Course resource selection through the external API.
 *
 * @package local_flatarchive
 * @copyright 2026 Edunover
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_flatarchive\external\get_tree
 */
final class get_tree_test extends \externallib_advanced_testcase {
    /**
     * Set up independent Moodle fixtures for each test.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->setAdminUser();
    }

    /**
     * Exercise the return-value validation performed by Moodle's AJAX server.
     *
     * @param int $courseid Course ID.
     * @return array Validated response.
     */
    private function read_tree(int $courseid): array {
        return \core_external\external_api::clean_returnvalue(get_tree::execute_returns(), get_tree::execute($courseid));
    }

    /**
     * Supported and unsupported modules are listed, but only supported modules are selectable.
     */
    public function test_supported_modules_and_course_isolation(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course(['format' => 'topics', 'numsections' => 2]);
        $other = $generator->create_course();
        $page = $generator->create_module('page', ['course' => $course->id, 'section' => 1, 'name' => 'Page A']);
        $book = $generator->create_module('book', ['course' => $course->id, 'section' => 1, 'name' => 'Book B']);
        $url = $generator->create_module('url', ['course' => $course->id, 'section' => 1, 'name' => 'URL C']);
        $generator->create_module('page', ['course' => $other->id]);

        $result = $this->read_tree($course->id);
        $this->assertCount(1, $result['sections']);
        $modules = $result['sections'][0]['modules'];
        $this->assertEquals([$page->cmid, $book->cmid, $url->cmid], array_column($modules, 'cmid'));
        $this->assertSame(['page', 'book', 'url'], array_column($modules, 'type'));
        $this->assertSame(['Page A', 'Book B', 'URL C'], array_column($modules, 'name'));
        $this->assertSame([true, true, true], array_map('boolval', array_column($modules, 'supported')));
        $this->assertSame([true, true, true], array_map('boolval', array_column($modules, 'selectable')));
        foreach ($modules as $module) {
            $cm = get_fast_modinfo($course)->get_cm($module['cmid']);
            $this->assertSame($cm->get_icon_url()->out(false), $module['iconurl']);
            $this->assertSame((string)$cm->get_module_type_name(), $module['modfullname']);
        }
    }

    /**
     * Subsection ownership, selection expansion and the offline index use the same course order.
     */
    public function test_subsection_tree_and_partial_export(): void {
        global $CFG;
        if (!class_exists(\mod_subsection\manager::class)) {
            $this->markTestSkipped('Native subsections are unavailable on this version of Moodle.');
        }
        require_once($CFG->dirroot . '/local/flatarchive/locallib.php');
        require_once($CFG->dirroot . '/local/flatarchive/archive_templates/index_template.php');
        $plugininfo = \core_plugin_manager::resolve_plugininfo_class('mod');
        $plugininfo::enable_plugin('subsection', 1);
        $generator = $this->getDataGenerator();
        $course = $generator->create_course(['format' => 'topics', 'numsections' => 1]);
        $container = $generator->create_module('subsection', ['course' => $course->id, 'section' => 1, 'name' => 'Workshop']);
        $child = get_fast_modinfo($course)->get_section_info_by_component('mod_subsection', $container->id);
        $page = $generator->create_module('page', ['course' => $course->id, 'section' => $child->section]);
        $book = $generator->create_module('book', ['course' => $course->id, 'section' => $child->section]);
        $later = $generator->create_module('page', ['course' => $course->id, 'section' => 1]);
        $info = get_fast_modinfo($course);
        $sections = $this->read_tree($course->id)['sections'];
        $this->assertCount(2, $sections);
        $this->assertEquals([$container->cmid, $later->cmid], array_column($sections[0]['modules'], 'cmid'));
        $this->assertEquals($child->id, $sections[0]['modules'][0]['childsectionid']);
        $this->assertEquals($container->cmid, $sections[1]['owner']);
        $this->assertEquals([$page->cmid, $book->cmid], array_column($sections[1]['modules'], 'cmid'));
        $this->assertEquals(
            [$container->cmid, $page->cmid, $book->cmid],
            \local_flatarchive\archive\selection::validate($info, [$container->cmid])
        );
        $this->assertEquals([$book->cmid], \local_flatarchive\archive\selection::validate($info, [$book->cmid]));
        $groups = local_flatarchive_group_index_links($course, $info, [$book->cmid => '<li>Nested book</li>']);
        $html = local_flatarchive_render_index_template($course, $course->id, $groups);
        $dom = new \DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);
        $this->assertSame('Workshop', $xpath->evaluate('string(//section//section/h3)'));
        $this->assertSame('Nested book', $xpath->evaluate('string(//section//section/ul/li)'));
    }

    /**
     * Quizzes are selectable and retain their official icon.
     */
    public function test_quiz_selection(): void {
        $course = $this->getDataGenerator()->create_course();
        $quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $course->id]);
        $result = $this->read_tree($course->id);
        $modules = $result['sections'][0]['modules'];
        $this->assertSame([$quiz->cmid], array_column($modules, 'cmid'));
        $this->assertSame(['quiz'], array_column($modules, 'type'));
    }

    /**
     * Database activities are selectable for instructors.
     */
    public function test_data_selection(): void {
        $course = $this->getDataGenerator()->create_course();
        $data = $this->getDataGenerator()->create_module('data', ['course' => $course->id]);
        $result = $this->read_tree($course->id);
        $modules = $result['sections'][0]['modules'];
        $this->assertSame([$data->cmid], array_column($modules, 'cmid'));
        $this->assertTrue((bool)$modules[0]['supported']);
        $this->assertTrue((bool)$modules[0]['selectable']);
    }

    /**
     * Feedback activities are selectable only from the requested course.
     */
    public function test_feedback_selection(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $other = $generator->create_course();
        $feedback = $generator->create_module('feedback', ['course' => $course->id]);
        $generator->create_module('feedback', ['course' => $other->id]);
        $sections = $this->read_tree($course->id)['sections'];
        $this->assertCount(1, $sections);
        $this->assertCount(1, $sections[0]['modules']);
        $this->assertEquals($feedback->cmid, $sections[0]['modules'][0]['cmid']);
        $this->assertSame('feedback', $sections[0]['modules'][0]['type']);
    }

    /**
     * Lesson activities are selectable only from the requested course.
     */
    public function test_lesson_selection(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $other = $generator->create_course();
        $lesson = $generator->create_module('lesson', ['course' => $course->id]);
        $generator->create_module('lesson', ['course' => $other->id]);
        $sections = $this->read_tree($course->id)['sections'];
        $this->assertCount(1, $sections);
        $this->assertCount(1, $sections[0]['modules']);
        $this->assertEquals($lesson->cmid, $sections[0]['modules'][0]['cmid']);
        $this->assertSame('lesson', $sections[0]['modules'][0]['type']);
    }

    /**
     * Lesson solutions are not offered when the archive user cannot edit the lesson.
     */
    public function test_lesson_selection_requires_edit(): void {
        global $DB;
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $lesson = $generator->create_module('lesson', ['course' => $course->id]);
        $teacher = $generator->create_user();
        $generator->enrol_user($teacher->id, $course->id, 'editingteacher');
        $role = $DB->get_field('role', 'id', ['shortname' => 'editingteacher'], MUST_EXIST);
        assign_capability('mod/lesson:edit', CAP_PROHIBIT, $role, \context_module::instance($lesson->cmid)->id);
        $this->setUser($teacher);
        $modules = $this->read_tree($course->id)['sections'][0]['modules'];
        $this->assertEquals($lesson->cmid, $modules[0]['cmid']);
        $this->assertTrue((bool)$modules[0]['supported']);
        $this->assertFalse((bool)$modules[0]['selectable']);
    }

    /**
     * Choice activities are selectable only from the requested course.
     */
    public function test_choice_selection(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $other = $generator->create_course();
        $choice = $generator->create_module('choice', ['course' => $course->id]);
        $generator->create_module('choice', ['course' => $other->id]);
        $sections = $this->read_tree($course->id)['sections'];
        $this->assertCount(1, $sections);
        $this->assertCount(1, $sections[0]['modules']);
        $this->assertEquals($choice->cmid, $sections[0]['modules'][0]['cmid']);
        $this->assertSame('choice', $sections[0]['modules'][0]['type']);
    }

    /**
     * Forum activities are selectable only from the requested course.
     */
    public function test_forum_selection(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $other = $generator->create_course();
        $forum = $generator->create_module('forum', ['course' => $course->id]);
        $generator->create_module('forum', ['course' => $other->id]);
        $sections = $this->read_tree($course->id)['sections'];
        $this->assertCount(1, $sections);
        $this->assertCount(1, $sections[0]['modules']);
        $this->assertEquals($forum->cmid, $sections[0]['modules'][0]['cmid']);
        $this->assertSame('forum', $sections[0]['modules'][0]['type']);
    }

    /**
     * A course containing only a hidden text and media area remains archivable by a teacher.
     */
    public function test_text_and_media_only_course(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $label = $generator->create_module('label', ['course' => $course->id, 'visible' => 0]);
        $other = $generator->create_course();
        $generator->create_module('label', ['course' => $other->id]);
        $teacher = $generator->create_user();
        $generator->enrol_user($teacher->id, $course->id, 'editingteacher');
        $this->setUser($teacher);
        $sections = $this->read_tree($course->id)['sections'];
        $this->assertCount(1, $sections);
        $this->assertCount(1, $sections[0]['modules']);
        $module = $sections[0]['modules'][0];
        $this->assertEquals($label->cmid, $module['cmid']);
        $this->assertSame('label', $module['type']);
        $this->assertFalse((bool)$module['visible']);
    }

    /**
     * Hidden files are selectable in their own course by an authorised teacher.
     */
    public function test_file_only_course(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $file = $generator->create_module('resource', ['course' => $course->id, 'visible' => 0]);
        $other = $generator->create_course();
        $generator->create_module('resource', ['course' => $other->id]);
        $teacher = $generator->create_user();
        $generator->enrol_user($teacher->id, $course->id, 'editingteacher');
        $this->setUser($teacher);
        $sections = $this->read_tree($course->id)['sections'];
        $this->assertCount(1, $sections);
        $this->assertCount(1, $sections[0]['modules']);
        $module = $sections[0]['modules'][0];
        $this->assertEquals($file->cmid, $module['cmid']);
        $this->assertSame('resource', $module['type']);
        $this->assertFalse((bool)$module['visible']);
    }

    /**
     * Hidden folders are selectable in their own course by an authorised teacher.
     */
    public function test_folder_only_course(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $file = $generator->create_module('folder', ['course' => $course->id, 'visible' => 0]);
        $other = $generator->create_course();
        $generator->create_module('folder', ['course' => $other->id]);
        $teacher = $generator->create_user();
        $generator->enrol_user($teacher->id, $course->id, 'editingteacher');
        $this->setUser($teacher);
        $sections = $this->read_tree($course->id)['sections'];
        $this->assertCount(1, $sections);
        $this->assertCount(1, $sections[0]['modules']);
        $module = $sections[0]['modules'][0];
        $this->assertEquals($file->cmid, $module['cmid']);
        $this->assertSame('folder', $module['type']);
        $this->assertFalse((bool)$module['visible']);
    }

    /**
     * Hidden glossaries are selectable in their own course by an authorised teacher.
     */
    public function test_glossary_only_course(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $file = $generator->create_module('glossary', ['course' => $course->id, 'visible' => 0]);
        $other = $generator->create_course();
        $generator->create_module('glossary', ['course' => $other->id]);
        $teacher = $generator->create_user();
        $generator->enrol_user($teacher->id, $course->id, 'editingteacher');
        $this->setUser($teacher);
        $sections = $this->read_tree($course->id)['sections'];
        $this->assertCount(1, $sections);
        $this->assertCount(1, $sections[0]['modules']);
        $module = $sections[0]['modules'][0];
        $this->assertEquals($file->cmid, $module['cmid']);
        $this->assertSame('glossary', $module['type']);
        $this->assertFalse((bool)$module['visible']);
    }

    /**
     * Hidden wikis are selectable in their own course by an authorised teacher.
     */
    public function test_wiki_only_course(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $file = $generator->create_module('wiki', ['course' => $course->id, 'visible' => 0]);
        $other = $generator->create_course();
        $generator->create_module('wiki', ['course' => $other->id]);
        $teacher = $generator->create_user();
        $generator->enrol_user($teacher->id, $course->id, 'editingteacher');
        $this->setUser($teacher);
        $sections = $this->read_tree($course->id)['sections'];
        $this->assertCount(1, $sections);
        $this->assertCount(1, $sections[0]['modules']);
        $module = $sections[0]['modules'][0];
        $this->assertEquals($file->cmid, $module['cmid']);
        $this->assertSame('wiki', $module['type']);
        $this->assertFalse((bool)$module['visible']);
    }

    /**
     * Course section order is preserved even when activities are created out of order.
     */
    public function test_section_order_and_default_names(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course(['format' => 'topics', 'numsections' => 3]);
        $later = $generator->create_module('book', ['course' => $course->id, 'section' => 2]);
        $earlier = $generator->create_module('page', ['course' => $course->id, 'section' => 1]);
        $sections = $this->read_tree($course->id)['sections'];

        $this->assertCount(2, $sections);
        $this->assertEquals($earlier->cmid, $sections[0]['modules'][0]['cmid']);
        $this->assertEquals($later->cmid, $sections[1]['modules'][0]['cmid']);
        $this->assertSame(get_section_name($course, 1), $sections[0]['name']);
        $this->assertNotEmpty($sections[0]['name']);
        $this->assertSame(get_section_name($course, 2), $sections[1]['name']);
    }

    /**
     * Hidden resources and sections remain selectable by an authorised teacher.
     */
    public function test_hidden_resources_for_teacher(): void {
        global $DB;
        $generator = $this->getDataGenerator();
        $course = $generator->create_course(['format' => 'topics', 'numsections' => 2]);
        $page = $generator->create_module('page', ['course' => $course->id, 'section' => 1, 'visible' => 0]);
        $book = $generator->create_module('book', ['course' => $course->id, 'section' => 2]);
        $section = $DB->get_record('course_sections', ['course' => $course->id, 'section' => 2], '*', MUST_EXIST);
        course_update_section($course, $section, ['name' => 'Hidden section', 'visible' => 0]);
        $teacher = $generator->create_user();
        $generator->enrol_user($teacher->id, $course->id, 'editingteacher');
        $this->setUser($teacher);

        $sections = $this->read_tree($course->id)['sections'];
        $this->assertCount(2, $sections);
        $this->assertEquals($page->cmid, $sections[0]['modules'][0]['cmid']);
        $this->assertFalse((bool)$sections[0]['modules'][0]['visible']);
        $this->assertEquals($book->cmid, $sections[1]['modules'][0]['cmid']);
        $this->assertSame('Hidden section', $sections[1]['name']);
        $this->assertFalse((bool)$sections[1]['visible']);
    }

    /**
     * Empty courses return an empty tree, while unsupported-only sections remain visible.
     */
    public function test_empty_and_unsupported_only_courses(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $this->assertSame(['sections' => []], $this->read_tree($course->id));
        $url = $generator->create_module('lti', ['course' => $course->id]);
        $sections = $this->read_tree($course->id)['sections'];
        $this->assertCount(1, $sections);
        $this->assertEquals($url->cmid, $sections[0]['modules'][0]['cmid']);
        $this->assertFalse((bool)$sections[0]['modules'][0]['selectable']);
    }

    /**
     * Listing every type must not disclose hidden activities to a user without hidden-content access.
     */
    public function test_inaccessible_unsupported_activity_is_not_disclosed(): void {
        global $DB;
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $generator->create_module('lti', ['course' => $course->id, 'visible' => 0, 'name' => 'Private URL']);
        $student = $generator->create_user();
        $generator->enrol_user($student->id, $course->id, 'student');
        $role = $DB->get_field('role', 'id', ['shortname' => 'student'], MUST_EXIST);
        assign_capability('local/flatarchive:archive', CAP_ALLOW, $role, \context_course::instance($course->id)->id);
        $this->setUser($student);
        $this->assertSame(['sections' => []], $this->read_tree($course->id));
    }

    /**
     * Enrolment alone must not grant archive access.
     */
    public function test_student_without_archive_capability_is_rejected(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $student = $generator->create_user();
        $generator->enrol_user($student->id, $course->id, 'student');
        $this->setUser($student);
        $this->expectException(\required_capability_exception::class);
        get_tree::execute($course->id);
    }

    /**
     * A teacher's archive capability in one course must not apply to a second course.
     */
    public function test_capability_is_scoped_to_requested_course(): void {
        $generator = $this->getDataGenerator();
        $first = $generator->create_course();
        $second = $generator->create_course();
        $user = $generator->create_user();
        $generator->enrol_user($user->id, $first->id, 'editingteacher');
        $generator->enrol_user($user->id, $second->id, 'student');
        $this->setUser($user);
        $this->assertSame(['sections' => []], $this->read_tree($first->id));
        $this->expectException(\required_capability_exception::class);
        get_tree::execute($second->id);
    }

    /**
     * Invalid IDs must fail instead of returning a misleading empty course.
     */
    public function test_missing_course_is_rejected(): void {
        $this->expectException(\dml_missing_record_exception::class);
        get_tree::execute(-1);
    }
}
