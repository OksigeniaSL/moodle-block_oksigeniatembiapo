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

namespace block_oksigeniatembiapo\local;

/**
 * What is new in a service: a shortcut its plugin marks as a new function (`new` in the contract) says «New» for two weeks
 * from the day the block first saw it on this site, whatever version of the plugin brought it and whenever the site
 * installed it; then it is one more shortcut, also if the plugin keeps the mark. The days are the site's, not each
 * person's: a function is new for everybody at once, and nothing has to be clicked to make it go.
 *
 * What the block remembers is one setting of its own: when it first saw each new shortcut, by service and the path of its
 * address (its parameters can change with the person, the function does not). It is written only the first time a shortcut
 * is seen, and what is older than a season goes then.
 *
 * @package    block_oksigeniatembiapo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class news {
    /** @var int How long a new function says so, in seconds. */
    const DAYS = 14 * DAYSECS;

    /** @var int What the block forgets: shortcuts first seen longer ago than this. */
    const FORGET = 90 * DAYSECS;

    /** @var string The setting where it is kept. */
    const SETTING = 'newseen';

    /**
     * Whether a shortcut a plugin marks as new still says so.
     *
     * @param string $component The service
     * @param string $url The address of the shortcut
     * @param int|null $now Timestamp; now when null
     * @return bool
     */
    public static function fresh(string $component, string $url, ?int $now = null): bool {
        $now = $now ?? time();
        $key = self::key($component, $url);
        $seen = self::seen();
        if (!isset($seen[$key])) {
            $seen = array_filter($seen, fn($time) => $time > $now - self::FORGET);
            $seen[$key] = $now;
            try {
                set_config(self::SETTING, json_encode($seen), 'block_oksigeniatembiapo');
            } catch (\Throwable $e) {
                debugging('«Your work», what is new is not kept: ' . $e->getMessage(), DEBUG_DEVELOPER);
            }
        }
        return $now - $seen[$key] < self::DAYS;
    }

    /**
     * When each new shortcut was first seen.
     *
     * @return int[] key => timestamp
     */
    protected static function seen(): array {
        $seen = json_decode((string) get_config('block_oksigeniatembiapo', self::SETTING), true);
        return is_array($seen) ? array_filter($seen, 'is_int') : [];
    }

    /**
     * The key of a shortcut: its service and the path of its address.
     *
     * @param string $component
     * @param string $url
     * @return string
     */
    protected static function key(string $component, string $url): string {
        global $CFG;
        $path = (string) parse_url($url, PHP_URL_PATH);
        $host = (string) parse_url($url, PHP_URL_HOST);
        $site = (string) parse_url($CFG->wwwroot, PHP_URL_HOST);
        return sha1($component . '|' . ($host === $site ? '' : $host) . $path);
    }
}
