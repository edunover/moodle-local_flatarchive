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

use local_flatarchive\archive\dom_traversal;

/**
 * Bounded DOM traversal for large reports.
 *
 * @package local_flatarchive
 * @copyright 2026 Edunover
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_flatarchive\archive\dom_traversal
 */
final class dom_traversal_test extends \advanced_testcase {
    /**
     * Walk only the requested subtree, including its root, text and comments.
     */
    public function test_subtree_order(): void {
        $dom = new \DOMDocument();
        $dom->loadXML('<root><section>A<b>B</b><!--note--><i>C</i>D</section><aside>E</aside></root>');
        $section = $dom->getElementsByTagName('section')->item(0);
        $actual = [];
        foreach (dom_traversal::nodes($section) as $node) {
            $actual[] = $node->nodeName;
        }
        $this->assertSame(['section', '#text', 'b', '#text', '#comment', 'i', '#text', '#text'], $actual);
        $empty = new \DOMDocument();
        $this->assertSame([$empty], iterator_to_array(dom_traversal::nodes($empty)));
    }

    /**
     * Replacing a text leaf must visit following siblings without converting new content again.
     */
    public function test_leaf_replacement(): void {
        $dom = new \DOMDocument();
        $dom->loadXML('<root>A<b>B</b>C<i>D</i>E</root>');
        $visited = '';
        foreach (dom_traversal::nodes($dom) as $node) {
            if ($node instanceof \DOMText) {
                $visited .= $node->data;
                $replacement = $dom->createElement('span', strtolower($node->data));
                $node->parentNode->replaceChild($replacement, $node);
            }
        }
        $this->assertSame('ABCDE', $visited);
        $this->assertSame('abcde', $dom->documentElement->textContent);
        $this->assertSame(5, $dom->getElementsByTagName('span')->length);
    }

    /**
     * Large tables must not materialise thousands of PHP DOM wrappers at once.
     */
    public function test_large_table_has_bounded_traversal_memory(): void {
        $dom = new \DOMDocument();
        $dom->loadXML('<table>' . str_repeat('<tr><td>Value</td><td>10</td></tr>', 20000) . '</table>');
        $before = memory_get_usage();
        $maximum = $before;
        $cells = 0;
        foreach (dom_traversal::nodes($dom) as $node) {
            if ($node instanceof \DOMElement && $node->tagName === 'td') {
                $cells++;
            }
            $maximum = max($maximum, memory_get_usage());
        }
        $this->assertSame(40000, $cells);
        $this->assertLessThan(4 * 1024 * 1024, $maximum - $before);
    }
}
