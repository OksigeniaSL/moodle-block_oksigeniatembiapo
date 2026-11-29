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

namespace block_oksigeniatembiapo\privacy;

use block_oksigeniatembiapo\local\memory;
use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * «Your work» keeps, of whoever runs something, the doors they had the last time each service answered, as preferences of
 * theirs; Moodle deletes them with the person. And the suggestions they made, pinned or asked from the panel (suggestions).
 *
 * @package    block_oksigeniatembiapo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider,
    \core_privacy\local\request\user_preference_provider {
    /**
     * What is kept.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_user_preference(memory::PREFIX . '*', 'privacy:metadata:preference:door');
        // The suggestions: what someone proposed, pinned or asked, with the picture of the screen.
        suggestions::metadata($collection);
        return $collection;
    }

    /**
     * The preferences of a person.
     *
     * @param int $userid
     * @return void
     */
    public static function export_user_preferences(int $userid) {
        foreach (get_user_preferences(null, null, $userid) as $name => $value) {
            if (strpos($name, memory::PREFIX) === 0) {
                writer::export_user_preference(
                    'block_oksigeniatembiapo',
                    $name,
                    (string) $value,
                    get_string('privacy:metadata:preference:door', 'block_oksigeniatembiapo')
                );
            }
        }
    }

    /**
     * The system context, if the person made, pinned or asked a suggestion.
     *
     * @param int $userid
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $list = new contextlist();
        if (suggestions::has_data($userid)) {
            $list->add_system_context();
        }
        return $list;
    }

    /**
     * Who made, pinned or asked a suggestion, in the system context.
     *
     * @param userlist $userlist
     */
    public static function get_users_in_context(userlist $userlist): void {
        if ($userlist->get_context()->contextlevel == CONTEXT_SYSTEM) {
            suggestions::add_users($userlist);
        }
    }

    /**
     * The suggestions of a person.
     *
     * @param approved_contextlist $contextlist
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel == CONTEXT_SYSTEM) {
                suggestions::export((int) $contextlist->get_user()->id);
            }
        }
    }

    /**
     * Every suggestion, when the system context goes.
     *
     * @param \context $context
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        if ($context->contextlevel == CONTEXT_SYSTEM) {
            suggestions::delete_all();
        }
    }

    /**
     * What is a person's among the suggestions.
     *
     * @param approved_contextlist $contextlist
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel == CONTEXT_SYSTEM) {
                suggestions::delete_users([(int) $contextlist->get_user()->id]);
            }
        }
    }

    /**
     * What is these people's among the suggestions.
     *
     * @param approved_userlist $userlist
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        if ($userlist->get_context()->contextlevel == CONTEXT_SYSTEM && $userlist->get_userids()) {
            suggestions::delete_users(array_map('intval', $userlist->get_userids()));
        }
    }
}
