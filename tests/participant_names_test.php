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

namespace local_flatarchive;

use local_flatarchive\archive\layout;
use local_flatarchive\archive\participant_names;

/**
 * Test consistent aliases in generated content and ZIP paths.
 *
 * @package local_flatarchive
 * @copyright 2026 Edunover
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_flatarchive\archive\participant_names
 * @covers \local_flatarchive\archive\layout
 */
final class participant_names_test extends \advanced_testcase {
    /**
     * Both structured and authored names are masked without losing attachments or links.
     */
    public function test_names_content_and_paths(): void {
        global $CFG;
        require_once($CFG->dirroot . '/local/flatarchive/locallib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $context = \context_course::instance($course->id);
        $user = $generator->create_user(['firstname' => 'Joëlle', 'lastname' => "D'Haen"]);
        $generator->enrol_user($user->id, $course->id);
        $names = participant_names::for_course($context, ['grades']);
        $alias = $names->display($user);
        $this->assertMatchesRegularExpression('/^flatarchive_anon_[0-9]{4}$/', $alias);
        $this->assertSame(fullname($user), participant_names::for_course($context, ['participants'])->display($user));
        $directory = make_request_directory();
        $page = $directory . '/index.html';
        $first = "files/Joëlle D'Haen.txt";
        $second = "files/D'Haen_Joëlle.txt";
        file_put_contents($page, '<!doctype html><html><head><title>Joëlle D&#39;Haen</title></head><body>' .
            '<p>Joëlle <b>D&#39;Haen</b> &amp; Joëlle D&#39;Haen</p>' .
            '<a href="' . s($first) . '" title="Joëlle D&#39;Haen">one</a>' .
            '<a href="' . s($second) . '">two</a></body></html>');
        file_put_contents($directory . '/one', 'original one');
        file_put_contents($directory . '/two', 'original two');
        $zip = layout::organise(['index.html' => $page, $first => $directory . '/one', $second => $directory . '/two'], $names);
        $dom = new \DOMDocument();
        @$dom->loadHTMLFile($page);
        $this->assertSame("$alias & $alias", $dom->getElementsByTagName('p')->item(0)->textContent);
        $this->assertSame($alias, $dom->getElementsByTagName('title')->item(0)->textContent);
        foreach (['one', 'two'] as $index => $expected) {
            $link = $dom->getElementsByTagName('a')->item($index);
            $href = rawurldecode($link->getAttribute('href'));
            $this->assertStringContainsString($alias, $href);
            $this->assertSame("original $expected", file_get_contents($zip[$href]));
        }
        $this->assertSame($alias, $dom->getElementsByTagName('a')->item(0)->getAttribute('title'));
        $twin = $generator->create_user(['firstname' => $user->firstname, 'lastname' => $user->lastname]);
        $this->assertNotSame($alias, $names->display($twin));
        $this->assertSame($alias, $names->display($user));
        $this->assertNotContains($names->redact(fullname($user)), [$alias, $names->display($twin)]);
    }
}
