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
 * Upgrade steps of block_oksigeniatembiapo.
 *
 * @package    block_oksigeniatembiapo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrades the block.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_block_oksigeniatembiapo_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2026112800) {
        // «Sugerencias» and «No entiendo algo», the piece of the common kit: the proposals, the notes and the helps.
        foreach (['proposal', 'note', 'help'] as $name) {
            if (!$dbman->table_exists('block_oksigeniatembiapo_' . $name)) {
                $dbman->install_one_table_from_xmldb_file(__DIR__ . '/install.xml', 'block_oksigeniatembiapo_' . $name);
            }
        }
        upgrade_block_savepoint(true, 2026112800, 'oksigeniatembiapo', false);
    }

    if ($oldversion < 2026120800) {
        // «Sugerencias» and «No entiendo algo» from the kit of the 8th of December: the part of the site of each proposal,
        // note and help. Without the field, the notes are not read.
        $scopes = [
            'block_oksigeniatembiapo_proposal' => 'noteid',
            'block_oksigeniatembiapo_note' => 'timemissed',
            'block_oksigeniatembiapo_help' => 'timemodified',
        ];
        foreach ($scopes as $name => $after) {
            $field = new xmldb_field('scope', XMLDB_TYPE_CHAR, '100', null, null, null, null, $after);
            if (!$dbman->field_exists(new xmldb_table($name), $field)) {
                $dbman->add_field(new xmldb_table($name), $field);
            }
        }
        upgrade_block_savepoint(true, 2026120800, 'oksigeniatembiapo', false);
    }

    return true;
}
