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

/**
 * Generate a static HTML course archive and its download link.
 *
 * @package local_flatarchive
 * @copyright 2025 Edunover
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/filelib.php');
require_once(__DIR__ . '/locallib.php');
require_once(__DIR__ . '/archive_templates/index_template.php');
require_once(__DIR__ . '/archive_templates/page_template.php');
require_once(__DIR__ . '/archive_templates/book_toc_template.php');

global $DB;

use local_flatarchive\archive\folder_exporter;
use local_flatarchive\archive\url_exporter;
use local_flatarchive\archive\assign_exporter;
use local_flatarchive\archive\h5p_exporter;
use local_flatarchive\archive\workshop_exporter;
use local_flatarchive\archive\glossary_exporter;
use local_flatarchive\archive\wiki_exporter;
use local_flatarchive\archive\feedback_exporter;
use local_flatarchive\archive\choice_exporter;
use local_flatarchive\archive\forum_exporter;
use local_flatarchive\archive\lesson_exporter;
use local_flatarchive\archive\quiz_exporter;
use local_flatarchive\archive\data_exporter;
use local_flatarchive\archive\label_exporter;
use local_flatarchive\archive\paths;
use local_flatarchive\archive\resource_exporter;
use local_flatarchive\archive\temporary_archive;

$courseid = required_param('id', PARAM_INT);
$courseoptions = array_values(array_intersect(
    ['settings', 'participants', 'grades', 'reports'],
    optional_param_array('courseoptions', [], PARAM_ALPHA)
));
$cmids = array_values(array_unique(optional_param_array('cmid', [], PARAM_INT)));

$course = get_course($courseid);
require_login($course);
$context = context_course::instance($courseid);
require_capability('local/flatarchive:archive', $context);
require_sesskey();
if (!data_submitted()) {
    throw new moodle_exception('invalidrequest');
}

if (empty($cmids) && empty($courseoptions)) {
    throw new moodle_exception('noselection', 'local_flatarchive');
}

$PAGE->set_url(new moodle_url('/local/flatarchive/archive_process.php', ['id' => $courseid]));
$PAGE->set_context($context);
$PAGE->set_title(get_string('processing_archive', 'local_flatarchive'));
$PAGE->set_heading($course->fullname);

$modinfo = get_fast_modinfo($course);
$cms = $modinfo->get_cms();

// Validate the whole selection before creating any files.
$cmids = \local_flatarchive\archive\selection::validate($modinfo, $cmids);

// An authorised course export is a bulk operation, bounded by Moodle's administrator limits.
raise_memory_limit(MEMORY_EXTRA);
\core_php_time_limit::raise(300);
$generationstart = hrtime(true);
$workspace = temporary_archive::create();
$tempdir = $workspace['directory'];
try {
    temporary_archive::prepare($workspace['token'], $courseid);
    // Resolve group selections while their session defaults can still be saved.
    groups_get_course_group($course, true);
    foreach ($cmids as $cmid) {
        if (in_array($cms[$cmid]->modname, ['choice', 'quiz', 'lesson'], true)) {
            groups_get_activity_group($cms[$cmid]);
        }
    }
    // Long-running exports must not block other requests from the same browser session.
    \core\session\manager::write_close();
    $names = \local_flatarchive\archive\participant_names::for_course($context, $courseoptions);
    $sharedfolder = $tempdir . '/shared';
    mkdir($sharedfolder, 0755, true);

    $stylecss = __DIR__ . '/style/moodle.css';
    if (!copy($stylecss, $sharedfolder . '/moodle.css')) {
        throw new moodle_exception('archivefailed', 'local_flatarchive');
    }

    $indexitems = [];
    $activityexports = [];
    $zipfiles = [];
    $zipfiles['shared/moodle.css'] = $sharedfolder . '/moodle.css';
    $zipfiles += \local_flatarchive\archive\appearance::write($tempdir);

    foreach ($cmids as $cmid) {
        $cm = $cms[$cmid];

        if ($cm->modname === 'subsection') {
            // Its section heading, summary and children are rendered together in the course index.
            continue;
        }

        $documenttypes = ['glossary', 'wiki', 'feedback', 'choice', 'forum', 'lesson', 'quiz',
            'data', 'url', 'assign', 'h5pactivity', 'workshop'];
        if (in_array($cm->modname, $documenttypes, true)) {
            $exporters = [
                'wiki' => wiki_exporter::class,
                'glossary' => glossary_exporter::class,
                'feedback' => feedback_exporter::class,
                'choice' => choice_exporter::class,
                'forum' => forum_exporter::class,
                'lesson' => lesson_exporter::class,
                'quiz' => quiz_exporter::class,
                'data' => data_exporter::class,
                'url' => url_exporter::class,
                'assign' => assign_exporter::class,
                'h5pactivity' => h5p_exporter::class,
                'workshop' => workshop_exporter::class,
            ];
            $exporter = $exporters[$cm->modname];
            $export = match ($cm->modname) {
                'data' => data_exporter::render($cm, $modinfo, $tempdir, in_array('settings', $courseoptions, true), $names),
                'url' => url_exporter::render($cm, $modinfo, $tempdir),
                default => $exporter::render($cm, $modinfo, $tempdir, $names),
            };
            $activityexports[$cmid] = $export;
            $indexitems[$cmid] = $export['item'];
            foreach ($export['filenames'] as $filename) {
                $zipfiles[$filename] = $tempdir . '/' . $filename;
            }
            $DB->get_field_sql('SELECT 1');
            continue;
        }

        if ($cm->modname === 'folder') {
            $export = folder_exporter::render($cm, $modinfo, $tempdir);
            $indexitems[$cmid] = $export['item'];
            $zipfiles[$export['filename']] = $tempdir . '/' . $export['filename'];
            $DB->get_field_sql('SELECT 1');
            continue;
        }

        if ($cm->modname === 'resource') {
            $indexitems[$cmid] = resource_exporter::render($cm, $modinfo, $tempdir);
            continue;
        }

        if ($cm->modname === 'label') {
            $indexitems[$cmid] = label_exporter::render($cm, $modinfo, $tempdir);
            continue;
        }

        if ($cm->modname === 'page') {
            $pageinstance = $DB->get_record('page', ['id' => $cm->instance], '*', MUST_EXIST);
            $pagecontext = context_module::instance($cm->id);
            $rawcontent = $pageinstance->content;
            $rawcontent = local_flatarchive_copy_pluginfiles_and_rewrite(
                $rawcontent,
                $pagecontext,
                'mod_page',
                'content',
                0,
                $tempdir,
                (int) $cm->id,
                ''
            );
            $pagecontent = format_text(
                $rawcontent,
                $pageinstance->contentformat,
                ['context' => $pagecontext, 'filter' => false, 'noclean' => false]
            );
            $pagefile = paths::stem($names->redact($cm->name), 'page', (int)$cm->id) . '.html';
            $pagepath = $tempdir . '/' . $pagefile;
            $badges = local_flatarchive_visibility_badges($cm, $modinfo);
            $html = local_flatarchive_render_page_template($course, $cm, $cm->name, $pagecontent, '', $badges);
            local_flatarchive_write_file($pagepath, $html);
            $indexitems[$cmid] = '<li><a href="' . s(rawurlencode($pagefile)) . '">' . s($cm->name) . '</a>'
                . ($badges ? ' ' . $badges : '') . '</li>';
            $zipfiles[$pagefile] = $pagepath;
            $DB->get_field_sql('SELECT 1'); // Keepalive MySQL (wait_timeout=60s sur LWS).
            continue;
        }

        if ($cm->modname === 'book') {
            $bookshortname = paths::stem($names->redact($cm->name), 'book', (int)$cm->id);
            $bookdir = $tempdir . '/' . $bookshortname;
            if (!is_dir($bookdir)) {
                mkdir($bookdir, 0755, true);
            }
            $relativeshared = '../';
            $pagecontext = context_module::instance($cm->id);
            $bookbadges = local_flatarchive_visibility_badges($cm, $modinfo);
            $chapterlinks = [];
            $chapters = $DB->get_recordset('book_chapters', ['bookid' => $cm->instance], 'pagenum, id');
            try {
                foreach ($chapters as $chapter) {
                    if ($chapter->hidden && !has_capability('mod/book:viewhiddenchapters', $pagecontext)) {
                        continue;
                    }
                    $rawcontent = $chapter->content;
                    $rawcontent = local_flatarchive_copy_pluginfiles_and_rewrite(
                        $rawcontent,
                        $pagecontext,
                        'mod_book',
                        'chapter',
                        (int) $chapter->id,
                        $tempdir,
                        (int) $cm->id,
                        $relativeshared
                    );
                    $chaptercontent = format_text(
                        $rawcontent,
                        $chapter->contentformat,
                        ['context' => $pagecontext, 'filter' => false, 'noclean' => false]
                    );
                    $chaptercontent = \local_flatarchive\archive\tags::render('mod_book', 'book_chapters', (int)$chapter->id)
                        . $chaptercontent;
                    $chfile = paths::stem($names->redact($chapter->title), 'chapter', (int)$chapter->id) . '.html';
                    $chpath = $bookdir . '/' . $chfile;
                    $html = local_flatarchive_render_page_template(
                        $course,
                        null,
                        $chapter->title,
                        $chaptercontent,
                        $relativeshared
                    );
                    local_flatarchive_write_file($chpath, $html);
                    $chbadge = !empty($chapter->hidden)
                        ? ' <span class="fa-vis-badge fa-vis-hidden">'
                            . get_string('visibility_chapter_hidden', 'local_flatarchive') . '</span>'
                        : '';
                    $chapterlinks[] = '<li><a href="' . s(rawurlencode($chfile)) . '">' . s($chapter->title) . '</a>'
                        . $chbadge . '</li>';
                    $zipfiles[$bookshortname . '/' . $chfile] = $chpath;
                    $DB->get_field_sql('SELECT 1'); // Keepalive MySQL (wait_timeout=60s sur LWS).
                }
            } finally {
                $chapters->close();
            }

            // Table des matières du Livre (bookshortname/index.html).
            $tochtml = local_flatarchive_render_book_toc_template(
                $course,
                $cm->name,
                $chapterlinks,
                $relativeshared,
                $bookbadges,
                (int)$cm->id
            );
            local_flatarchive_write_file($bookdir . '/index.html', $tochtml);
            $zipfiles[$bookshortname . '/index.html'] = $bookdir . '/index.html';

            // Une seule entrée dans l'index principal, pointant vers la TOC du Livre.
            $indexitems[$cmid] = '<li><a href="' . s(rawurlencode($bookshortname) . '/index.html')
                . '">' . s($cm->name) . '</a>'
                . ($bookbadges ? ' ' . $bookbadges : '') . '</li>';
            continue;
        }
    }

    $settings = in_array('settings', $courseoptions, true)
        ? \local_flatarchive\archive\settings_snapshot::add($indexitems, $modinfo, $tempdir, $cmids)
        : ['items' => $indexitems, 'files' => [], 'courselink' => '', 'sectionlinks' => []];
    $indexitems = $settings['items'];
    $zipfiles += $settings['files'];

    $reports = \local_flatarchive\archive\reports::write($modinfo, $activityexports, $tempdir, $courseoptions, $names);
    $zipfiles += $reports['files'];

    $index = \local_flatarchive\archive\index_icons::add($indexitems, $modinfo, $tempdir);
    $indexitems = $index['items'];
    $zipfiles += $index['files'];
    $sections = local_flatarchive_group_index_links($course, $modinfo, $indexitems, $settings['sectionlinks'], $cmids, $tempdir);
    $indexhtml = local_flatarchive_render_index_template(
        $course,
        $courseid,
        $sections,
        $settings['courselink'],
        $reports['link']
    );
    local_flatarchive_write_file($tempdir . '/index.html', $indexhtml);
    $zipfiles['index.html'] = $tempdir . '/index.html';

    // Fichiers dans files/ (images, etc.) à inclure dans le ZIP.
    $filesdir = $tempdir . '/files';
    if (is_dir($filesdir)) {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($filesdir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );
        foreach ($iterator as $item) {
            if ($item->isFile()) {
                $rel = str_replace($tempdir . '/', '', $item->getPathname());
                $zipfiles[$rel] = $item->getPathname();
            }
        }
    }

    $zipfiles = \local_flatarchive\archive\layout::organise($zipfiles, $names);

    $shortname = clean_filename(clean_param($names->redact($course->shortname), PARAM_FILE)) ?: 'course_' . $courseid;
    $zipname = 'archive_' . $shortname . '_' . date('YmdHi') . '.zip';
    $zippath = $tempdir . '/archive.zip';
    $DB->get_field_sql('SELECT 1'); // Keepalive avant la création du ZIP.
    $packer = get_file_packer('application/zip');
    if (!$packer->archive_to_pathname($zipfiles, $zippath, true)) {
        throw new moodle_exception('archivefailed', 'local_flatarchive');
    }
    $duration = (int)ceil((hrtime(true) - $generationstart) / 1000000000);
    temporary_archive::register($workspace['token'], $courseid, $zipname, $duration);
} catch (Throwable $error) {
    fulldelete($tempdir);
    throw $error;
}

// Redirect after POST so language changes and refreshes never submit another export.
redirect(\local_flatarchive\archive\download_page::url($workspace['token']));
