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

use block_oksigeniatembiapo\local\board;

/**
 * The classes of contract version 4: urgent, to attend to and to review, «today» read as to attend to, the bubble of a door
 * in the class of its most pressing line, the shortcuts in theirs, and «To sort out» by class. Pretend services and example
 * data.
 *
 * @package    block_oksigeniatembiapo
 * @category   test
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_oksigeniatembiapo\local\board
 */
#[\PHPUnit\Framework\Attributes\CoversClass(board::class)]
final class classes_test extends \advanced_testcase {
    /**
     * One door of a pretend service.
     *
     * @param string $title
     * @param array $alerts
     * @param array $actions
     * @return array A door.
     */
    protected function door(string $title, array $alerts, array $actions = []): array {
        return ['key' => 'local_' . $title, 'title' => $title, 'url' => 'https://school.example/' . $title,
            'alerts' => $alerts, 'actions' => $actions];
    }

    /**
     * What a plugin gives: the three classes and the old «today»; anything else is left out.
     */
    public function test_the_classes(): void {
        $this->assertSame('urgent', board::level('urgent'));
        $this->assertSame('attend', board::level('attend'));
        $this->assertSame('review', board::level('review'));
        $this->assertSame('attend', board::level('today'));
        $this->assertNull(board::level('unknown'));
        $this->assertNull(board::level('loud'));
        $this->assertNull(board::level(3));
    }

    /**
     * The bubble of a door takes the class of its most pressing line; a shortcut, its own, or that of the line that goes
     * to the same place, or to attend to.
     */
    public function test_the_colours(): void {
        $this->resetAfterTest();
        $board = board::build(['local_pretend' => [
            $this->door('meals', [
                ['text' => 'Recetas sin alérgenos', 'level' => 'review', 'url' => 'https://school.example/recipes', 'count' => 4],
                ['text' => '8 familias sin carta', 'level' => 'today', 'url' => 'https://school.example/letters', 'count' => 8],
            ], [
                ['label' => 'Cartas', 'url' => 'https://school.example/letters', 'count' => 8],
                ['label' => 'Recetas', 'url' => 'https://school.example/recipes', 'count' => 4],
                ['label' => 'Menú', 'url' => 'https://school.example/menu', 'count' => 1, 'level' => 'urgent'],
                ['label' => 'Fuera', 'url' => 'https://school.example/other'],
            ]),
            $this->door('library', [['text' => 'Dos libros por mirar', 'level' => 'review']]),
            $this->door('screens', []),
        ]]);
        // The doors go by title: library, meals, screens.
        [$library, $meals, $screens] = $board['doors'];
        $this->assertSame('attend', $meals['level']);
        $this->assertSame('https://school.example/letters', $meals['badgeurl']);
        $this->assertSame(['attend', 'review', 'urgent'], array_column($meals['actions'], 'level'));
        $this->assertSame('review', $library['level']);
        $this->assertSame('', $screens['level']);
    }

    /**
     * «To sort out» by class, the most pressing first and a service that did not answer after the urgent; each line keeps
     * its way to where it is sorted out.
     */
    public function test_the_groups(): void {
        $this->resetAfterTest();
        $board = board::build(['local_pretend' => [
            $this->door('meals', [
                ['text' => 'Recetas sin alérgenos', 'level' => 'review', 'url' => 'https://school.example/recipes'],
                ['text' => '8 familias sin carta', 'level' => 'attend', 'url' => 'https://school.example/letters'],
                ['text' => 'Sin menú para mañana', 'level' => 'urgent', 'url' => 'https://school.example/menu'],
                ['text' => 'Una respuesta', 'level' => 'today', 'url' => 'https://school.example/answers'],
            ]),
        ]], [], null, ['local_silent' => ['doors' => [['key' => 'local_silent', 'title' => 'Pantallas',
            'url' => 'https://school.example/screens', 'alerts' => [], 'actions' => []]], 'since' => time() - 600]]);
        $this->assertSame(['urgent', 'unknown', 'attend', 'review'], array_column($board['groups'], 'level'));
        $this->assertSame(['Urgent', 'No news', 'To attend to', 'To review'], array_column($board['groups'], 'label'));
        $attend = $board['groups'][2];
        $this->assertSame(2, $attend['linecount']);
        $this->assertSame(
            ['https://school.example/letters', 'https://school.example/answers'],
            array_column($attend['alerts'], 'url')
        );
        $this->assertSame(['attend', 'attend'], array_column($attend['alerts'], 'level'));
        // The flat list stays as it was for whoever reads it (the app): the urgent first.
        $this->assertTrue($board['alerts'][0]['urgent']);
    }
}
