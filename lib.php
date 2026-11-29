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

/**
 * Callbacks of block_oksigeniatembiapo.
 *
 * @package    block_oksigeniatembiapo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * The picture of a suggestion, only for whoever reads them.
 *
 * @param stdClass $course
 * @param stdClass|null $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool false if the file is not found
 */
function block_oksigeniatembiapo_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    global $USER;
    if ($context->contextlevel != CONTEXT_SYSTEM || $filearea !== \block_oksigeniatembiapo\local\proposals::AREA) {
        return false;
    }
    require_login();
    if (!\block_oksigeniatembiapo\local\proposals::can_read((int) $USER->id)) {
        return false;
    }
    $itemid = (int) array_shift($args);
    $file = get_file_storage()->get_file($context->id, 'block_oksigeniatembiapo', $filearea, $itemid, '/', array_pop($args));
    if (!$file || $file->is_directory()) {
        return false;
    }
    send_stored_file($file, 0, 0, $forcedownload, ['cacheability' => 'private'] + $options);
}

/**
 * The help of each part of the panel with a common name (data-oks-anchor), for «No entiendo algo» of the common kit.
 *
 * @return array name of the part => titulo and cadena
 */
function block_oksigeniatembiapo_oks_ayudas(): array {
    $c = 'block_oksigeniatembiapo';
    return [
        'work.todo' => ['titulo' => get_string('alerts', $c), 'cadena' => 'help:work.todo'],
        'work.services' => ['titulo' => get_string('doors', $c), 'cadena' => 'help:work.services'],
        'work.door' => ['cadena' => 'help:work.door'],
        'work.silent' => ['cadena' => 'help:work.silent'],
    ];
}
