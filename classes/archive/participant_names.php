<?php
// This file is part of Moodle - https://moodle.org/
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
 * Participant display names and full-name mentions within one archive.
 *
 * @package local_flatarchive
 * @copyright 2026 Edunover
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class participant_names {
    /** @var array<int, string> Real user IDs never leave this lookup. */
    private array $aliases = [];
    /** @var array<string, string> Normalised full names mapped to pseudonyms. */
    private array $mentions = [];
    /** @var string[]|null Compiled in batches for large courses. */
    private ?array $patterns = null;
    /** @var int Next number within this archive, including unattributed homonyms. */
    private int $next = 1;

    /** @var bool Use pseudonymous participant names throughout the export. */
    private bool $anonymous;

    /**
     * Start a fresh name map.
     * @param bool $anonymous Whether identity fields must use pseudonyms
     */
    public function __construct(bool $anonymous = false) {
        $this->anonymous = $anonymous;
    }

    /**
     * Prepare the dictionary before rendering user-authored text or ZIP paths.
     * @param \context_course $context Course being archived
     * @param array $options Submitted course options
     * @return self Name policy for this export
     */
    public static function for_course(\context_course $context, array $options): self {
        $anonymous = !in_array('participants', $options, true) || !has_capability('moodle/course:viewparticipants', $context);
        $names = new self($anonymous);
        if ($anonymous) {
            $fields = 'u.id, u.' . implode(', u.', \core_user\fields::get_name_fields());
            $users = array_values(get_enrolled_users($context, '', 0, $fields));
            shuffle($users);
            foreach ($users as $user) {
                $names->display($user);
            }
        }
        return $names;
    }

    /**
     * Use the real identity as key, including for former participants returned by an activity.
     * @param \stdClass $user User with Moodle name fields
     * @param bool $override Existing Moodle full-name permission
     * @return string Plain display name
     */
    public function display(\stdClass $user, bool $override = false): string {
        if (!$this->anonymous) {
            return fullname($user, $override);
        }
        if (!isset($this->aliases[$user->id])) {
            $alias = $this->new_alias();
            $this->aliases[$user->id] = $alias;
            $variants = [fullname($user), fullname($user, true),
                $user->firstname . ' ' . $user->lastname, $user->lastname . ' ' . $user->firstname];
            foreach (array_unique($variants) as $variant) {
                $key = self::key($variant);
                if ($key === '') {
                    continue;
                }
                if (!isset($this->mentions[$key])) {
                    $this->mentions[$key] = $alias;
                } else if ($this->mentions[$key] !== $alias) {
                    // A plain-text homonym cannot be attributed to either participant.
                    $this->mentions[$key] = $this->new_alias();
                }
            }
            $this->patterns = null;
        }
        return $this->aliases[$user->id];
    }

    /**
     * Identify an attempt owner in archive paths.
     * @param \stdClass $user User whose attempts are archived
     * @return string Opaque identifier for filenames in pseudonymous mode
     */
    public function file_id(\stdClass $user): string {
        return $this->anonymous ? $this->display($user) : (string)$user->id;
    }

    /**
     * Allocate an archive-local pseudonym.
     * @return string Pseudonym unrelated to the Moodle user ID
     */
    private function new_alias(): string {
        return sprintf('flatarchive_anon_%04d', $this->next++);
    }

    /**
     * Normalise full-name variants for matching.
     * @param string $name Name in text or a filename
     * @return string Case- and separator-normalised name
     */
    private static function key(string $name): string {
        $name = \Normalizer::normalize($name, \Normalizer::FORM_C);
        return trim(preg_replace('/[\s\p{Z}_.-]+/u', ' ', mb_convert_case($name, MB_CASE_FOLD_SIMPLE, 'UTF-8')));
    }

    /**
     * Replace known full-name mentions in text, including common filename separators.
     * @param string $text Unescaped text
     * @return string Redacted text
     */
    public function redact(string $text): string {
        foreach (array_reverse($this->matches($text), true) as $start => [$length, $alias]) {
            $text = substr_replace($text, $alias, $start, $length);
        }
        return $text;
    }

    /**
     * Find non-overlapping mentions, preferring the longest name at the same offset.
     * @param string $text Unescaped text
     * @return array Byte offsets mapped to matched length and alias
     */
    private function matches(string $text): array {
        if (!$this->mentions || trim($text) === '') {
            return [];
        }
        if ($this->patterns === null) {
            $this->patterns = [];
            $keys = array_keys($this->mentions);
            $decomposed = array_map(static fn($key) => \Normalizer::normalize($key, \Normalizer::FORM_D), $keys);
            $keys = array_unique(array_merge($keys, $decomposed));
            usort($keys, static fn($a, $b) => strlen($b) <=> strlen($a));
            foreach (array_chunk($keys, 50) as $chunk) {
                $words = array_map(static fn($key) => str_replace(' ', '[\s\p{Z}_.-]+', preg_quote($key, '~')), $chunk);
                $this->patterns[] = '~(?<![\p{L}\p{M}\p{N}])(?:' . implode('|', $words) . ')(?![\p{L}\p{M}\p{N}])~iu';
            }
        }
        $found = [];
        foreach ($this->patterns as $pattern) {
            if (preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE) === false) {
                throw new \moodle_exception('archivefailed', 'local_flatarchive');
            }
            foreach ($matches[0] as [$name, $start]) {
                $length = strlen($name);
                $key = self::key($name);
                if (!isset($this->mentions[$key])) {
                    throw new \moodle_exception('archivefailed', 'local_flatarchive');
                }
                if ($length > ($found[$start][0] ?? 0)) {
                    $found[$start] = [$length, $this->mentions[$key]];
                }
            }
        }
        ksort($found);
        $end = 0;
        foreach ($found as $start => [$length]) {
            if ($start < $end) {
                unset($found[$start]);
            } else {
                $end = $start + $length;
            }
        }
        return $found;
    }

    /**
     * Replace mentions even when formatting splits a name across adjacent text nodes.
     * @param array $nodes Consecutive inline text nodes
     */
    private function redact_run(array $nodes): void {
        if (!$nodes) {
            return;
        }
        $text = '';
        $offsets = [];
        foreach ($nodes as $node) {
            $offsets[] = strlen($text);
            $text .= $node->nodeValue;
        }
        $i = count($nodes) - 1;
        foreach (array_reverse($this->matches($text), true) as $start => [$length, $alias]) {
            $end = $start + $length;
            while ($offsets[$i] >= $end) {
                $i--;
            }
            while ($offsets[$i] > $start) {
                $nodes[$i]->nodeValue = substr($nodes[$i]->nodeValue, $end - $offsets[$i]);
                $end = $offsets[$i--];
            }
            $nodes[$i]->nodeValue = substr_replace($nodes[$i]->nodeValue, $alias, $start - $offsets[$i], $end - $start);
        }
    }

    /**
     * Mask names rendered by Moodle and names typed into generated pages.
     * @param \DOMDocument $dom Offline document
     */
    public function redact_document(\DOMDocument $dom): void {
        if (!$this->anonymous) {
            return;
        }
        $inline = array_flip(explode(' ', 'a abbr b bdi bdo cite code del em i ins kbd mark q s samp small span ' .
            'strong sub sup u var'));
        $nodes = [];
        $visit = function ($node) use (&$visit, &$nodes, $inline): void {
            if ($node instanceof \DOMText) {
                $nodes[] = $node;
                return;
            }
            if (!($node instanceof \DOMElement)) {
                return;
            }
            $boundary = !isset($inline[$node->tagName]);
            if ($boundary) {
                $this->redact_run($nodes);
                $nodes = [];
            }
            if (!in_array($node->tagName, ['script', 'style'], true)) {
                foreach ($node->childNodes as $child) {
                    $visit($child);
                }
            }
            if ($boundary) {
                $this->redact_run($nodes);
                $nodes = [];
            }
        };
        $visit($dom->documentElement);
        $xpath = new \DOMXPath($dom);
        foreach ($xpath->query('//@alt | //@title | //@aria-label | //@value | //meta[@name]/@content') as $attribute) {
            $attribute->ownerElement->setAttribute($attribute->name, $this->redact($attribute->value));
        }
        foreach ($xpath->query('//*[@href or @src]') as $element) {
            foreach (['href', 'src'] as $attr) {
                $url = rawurldecode($element->getAttribute($attr));
                // Remove identifying profile links, avatars and named remote URLs. ZIP links were already remapped.
                if (
                    preg_match('~(?:^|/)(?:user/(?:view|profile)\.php|user/(?:icon|pix)\/|user/pix\.php)~i', $url) ||
                        (preg_match('~^(?:[a-z][a-z0-9+.-]*:|//|/)~i', $url) && $this->redact($url) !== $url)
                ) {
                    $element->removeAttribute($attr);
                }
            }
        }
    }
}
