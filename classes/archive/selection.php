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

namespace local_flatarchive\archive;

/**
 * Shared selection policy for the interface and the export endpoint.
 *
 * @package local_flatarchive
 * @copyright 2026 Edunover
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class selection {
    /** @var array Required module capabilities, in addition to course archive permission. */
    private const CAPABILITIES = [
        'subsection' => [],
        'page' => ['mod/page:view'],
        'book' => ['mod/book:read'],
        'label' => [],
        'resource' => ['mod/resource:view'],
        'folder' => ['mod/folder:view'],
        'glossary' => ['mod/glossary:view'],
        'wiki' => ['mod/wiki:viewpage'],
        'feedback' => ['mod/feedback:view'],
        'choice' => ['mod/choice:view'],
        'forum' => ['mod/forum:viewdiscussion'],
        'lesson' => ['mod/lesson:view', 'mod/lesson:edit'],
        'quiz' => ['mod/quiz:view'],
        'data' => ['mod/data:viewentry', 'mod/data:manageentries'],
        'url' => ['mod/url:view'],
        'assign' => ['mod/assign:view'],
        'h5pactivity' => ['mod/h5pactivity:view', 'moodle/course:manageactivities'],
        'workshop' => ['mod/workshop:view', 'moodle/course:manageactivities'],
    ];

    /**
     * Whether an exporter exists for a module type.
     * @param string $type Module type
     * @return bool
     */
    public static function supported(string $type): bool {
        return array_key_exists($type, self::CAPABILITIES);
    }

    /**
     * Check visibility and module capabilities for the current user.
     * @param \cm_info $cm Course module
     * @return bool
     */
    public static function permitted(\cm_info $cm): bool {
        if (!self::supported($cm->modname) || !$cm->uservisible) {
            return false;
        }
        foreach (self::CAPABILITIES[$cm->modname] as $capability) {
            if (!has_capability($capability, $cm->context)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Visible section tree in course order. A subsection is reached only through its owning module.
     *
     * @param \course_modinfo $modinfo Course structure for the requesting user
     * @return array Entries keyed by section ID, with each module mapped to its child section ID or zero
     */
    public static function sections(\course_modinfo $modinfo): array {
        $sections = [];
        $modules = $modinfo->get_sections();
        $visit = static function ($section, int $owner) use (&$visit, &$sections, $modules, $modinfo): void {
            if (!$section->uservisible || isset($sections[$section->id])) {
                return;
            }
            $sections[$section->id] = ['info' => $section, 'owner' => $owner, 'modules' => []];
            foreach ($modules[$section->section] ?? [] as $cmid) {
                $cm = $modinfo->get_cm($cmid);
                if (!$cm->uservisible) {
                    continue;
                }
                $childid = 0;
                if ($cm->modname === 'subsection') {
                    $child = $modinfo->get_section_info_by_component('mod_subsection', $cm->instance);
                    if (!$child || !$child->uservisible || isset($sections[$child->id])) {
                        continue;
                    }
                    $childid = (int)$child->id;
                    $visit($child, $cmid);
                }
                $sections[$section->id]['modules'][$cmid] = $childid;
            }
        };
        foreach ($modinfo->get_section_info_all() as $section) {
            if (($section->component ?? '') !== 'mod_subsection') {
                $visit($section, 0);
            }
        }
        return $sections;
    }

    /**
     * Resolve submitted IDs against the same visible tree as the selector.
     * Selecting a container includes its permitted contents. Explicit invalid IDs fail the request.
     *
     * @param \course_modinfo $modinfo Authorised course module information
     * @param array $ids Requested course module IDs
     * @return array Selected module IDs, including selected containers
     */
    public static function validate(\course_modinfo $modinfo, array $ids): array {
        $requested = array_fill_keys($ids, true);
        $selected = [];
        foreach (self::sections($modinfo) as $section) {
            $whole = isset($selected[$section['owner']]);
            foreach ($section['modules'] as $cmid => $childid) {
                if (($whole || isset($requested[$cmid])) && self::permitted($modinfo->get_cm($cmid))) {
                    $selected[$cmid] = true;
                    unset($requested[$cmid]);
                }
            }
        }
        if ($requested) {
            throw new \moodle_exception('invalidselection', 'local_flatarchive');
        }
        return array_keys($selected);
    }
}
