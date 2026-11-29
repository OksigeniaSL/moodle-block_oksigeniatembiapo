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

namespace block_oksigeniatembiapo;

use block_oksigeniatembiapo\local\notes;
use block_oksigeniatembiapo\local\proposals;
use block_oksigeniatembiapo\privacy\provider;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\writer;

/**
 * «Sugerencias» and «No entiendo algo» of the common kit at the foot of «Your work»: the help of each named part, the
 * button, the tables and what is kept of a person.
 *
 * @package    block_oksigeniatembiapo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_oksigeniatembiapo\privacy\provider
 * @covers     \block_oksigeniatembiapo\privacy\suggestions
 */
#[\PHPUnit\Framework\Attributes\CoversClass(provider::class)]
final class suggestions_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    public function test_every_named_part_is_on_the_panel_and_has_its_help(): void {
        global $CFG;
        $c = 'block_oksigeniatembiapo';
        $board = file_get_contents($CFG->dirroot . '/blocks/oksigeniatembiapo/templates/board.mustache');
        $helps = component_callback($c, 'oks_ayudas', [], []);
        $this->assertSame(['work.todo', 'work.services', 'work.door', 'work.silent'], array_keys($helps));
        foreach (array_keys($helps) as $piece) {
            $this->assertTrue(notes::named($piece), $piece);
            $this->assertGreaterThan(60, \core_text::strlen(get_string('help:' . $piece, $c)), $piece);
            [, $name] = explode('.', $piece);
            $this->assertTrue(str_contains($board, 'data-oks-anchor="work.' . $name . '"')
                || str_contains($board, '{{#silent}}' . $name . '{{/silent}}') || str_contains($board, '{{^silent}}' . $name), $piece);
        }
        $help = notes::help($c, 'work.todo');
        $this->assertSame(get_string('alerts', $c), $help['title']);
        $this->assertSame(get_string('help:work.todo', $c), $help['text']);
        $this->assertNull(notes::help($c, 'work.nothinghere'));
    }

    public function test_the_button_and_the_tables(): void {
        global $DB;
        $this->setAdminUser();
        $html = proposals::button('block_oksigeniatembiapo', 'Tu trabajo', 'tbp-suggest');
        $this->assertStringContainsString('data-marandu-proposal="block_oksigeniatembiapo"', $html);
        $this->assertStringContainsString('data-service="block_oksigeniatembiapo_proposal_send"', $html);
        $this->assertTrue(has_capability('block/oksigeniatembiapo:proposals', \context_system::instance()));
        $this->setGuestUser();
        $this->assertSame('', proposals::button('block_oksigeniatembiapo', 'Tu trabajo'));
        $dbman = $DB->get_manager();
        foreach (['proposal', 'note', 'help'] as $table) {
            $this->assertTrue($dbman->table_exists('block_oksigeniatembiapo_' . $table), $table);
        }
    }

    public function test_what_someone_proposed_is_exported_and_forgotten(): void {
        global $DB;
        $c = 'block_oksigeniatembiapo';
        $person = $this->getDataGenerator()->create_user();
        $now = time();
        $DB->insert_record(proposals::TABLE, (object) ['userid' => $person->id, 'component' => $c, 'screen' => 'Tu trabajo',
            'body' => 'Que las puertas se puedan ordenar', 'status' => 'new', 'kind' => 'idea', 'timecreated' => $now,
            'timemodified' => $now]);
        $system = \context_system::instance();
        $this->assertContains((int) $system->id, array_map('intval', provider::get_contexts_for_userid((int) $person->id)
            ->get_contextids()));
        $approved = new approved_contextlist($person, $c, [$system->id]);
        provider::export_user_data($approved);
        $data = writer::with_context($system)->get_data([get_string('pluginname', $c), get_string('proposal:button', $c)]);
        $this->assertSame('Que las puertas se puedan ordenar', $data->proposals[0]['text']);
        provider::delete_data_for_user($approved);
        $this->assertFalse($DB->record_exists(proposals::TABLE, ['userid' => $person->id]));
    }
}
