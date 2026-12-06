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
use block_oksigeniatembiapo\local\news;

/**
 * The bubbles of contract version 3: a door counts the things that wait, not its lines, and leads to the most pressing; a
 * shortcut has its own; a new function says so for two weeks. Pretend services and example data.
 *
 * @package    block_oksigeniatembiapo
 * @category   test
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_oksigeniatembiapo\local\board
 * @covers     \block_oksigeniatembiapo\local\news
 */
#[\PHPUnit\Framework\Attributes\CoversClass(board::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(news::class)]
final class bubbles_test extends \advanced_testcase {
    /**
     * One door of a pretend service.
     *
     * @param array $alerts
     * @param array $actions
     * @return array component => doors
     */
    protected function service(array $alerts, array $actions = []): array {
        return ['local_pretend' => [['key' => 'local_pretend', 'title' => 'Comedor', 'url' => 'https://school.example/meals',
            'alerts' => $alerts, 'actions' => $actions]]];
    }

    /**
     * The bubble adds up what waits; a line without a count counts one, a line with 0 adds nothing but still says
     * something waits, and past 99 it says 99+.
     */
    public function test_badge_counts(): void {
        $this->resetAfterTest();
        $door = board::build($this->service([
            ['text' => '54 familias esperan', 'level' => 'urgent', 'count' => 54],
            ['text' => 'Ana lleva 5 horas esperando', 'level' => 'urgent', 'count' => 0],
            ['text' => 'Una sin contar', 'level' => 'today'],
        ]))['doors'][0];
        $this->assertSame(3, $door['alertcount']);
        $this->assertSame(55, $door['badge']);
        $this->assertSame('55', $door['badgelabel']);
        $this->assertTrue($door['hasbadge']);
        $this->assertTrue($door['urgent']);

        $door = board::build($this->service([['text' => 'Ya contada', 'level' => 'today', 'count' => 0]]))['doors'][0];
        $this->assertSame(1, $door['badge'], 'all its lines say 0: the bubble says how many lines');

        $door = board::build($this->service([['text' => 'Muchas', 'level' => 'today', 'count' => 250],
            ['text' => 'Mal', 'level' => 'today', 'count' => -3]]))['doors'][0];
        $this->assertSame(251, $door['badge'], 'a count below zero counts as a line without one');
        $this->assertSame('99+', $door['badgelabel']);

        $door = board::build($this->service([]))['doors'][0];
        $this->assertFalse($door['hasbadge']);
        $this->assertSame(0, $door['badge']);

        $board = board::build($this->service([['text' => 'Tres respuestas', 'level' => 'today', 'count' => 3]]));
        $this->assertSame(3, $board['alerts'][0]['count'], 'each line of «To sort out» keeps its count, for an app');
    }

    /**
     * The bubble leads to the most pressing: the urgent first, then the one due sooner; without its own address, the door.
     */
    public function test_badge_leads_to_the_first(): void {
        $this->resetAfterTest();
        $door = board::build($this->service([
            ['text' => 'Hoy, tarde', 'url' => 'https://school.example/late', 'level' => 'today', 'due' => 100],
            ['text' => 'Urgente, después', 'url' => 'https://school.example/later', 'level' => 'urgent', 'due' => 900],
            ['text' => 'Urgente, antes', 'url' => 'https://school.example/sooner', 'level' => 'urgent', 'due' => 500],
        ]))['doors'][0];
        $this->assertSame('https://school.example/sooner', $door['badgeurl']);
        $this->assertStringContainsString('Urgente, antes', $door['badgetitle']);

        $door = board::build($this->service([['text' => 'Sin dirección', 'level' => 'today']]))['doors'][0];
        $this->assertSame('https://school.example/meals', $door['badgeurl']);
    }

    /**
     * Up to three shortcuts, each with its bubble when something waits behind it.
     */
    public function test_shortcuts(): void {
        $this->resetAfterTest();
        $door = board::build($this->service([], [
            ['label' => 'Hoy', 'url' => 'https://school.example/day'],
            ['label' => 'Respuestas', 'url' => 'https://school.example/answers', 'count' => 3],
            ['label' => 'Dietas', 'url' => 'https://school.example/diets', 'count' => '0'],
            ['label' => 'Una cuarta', 'url' => 'https://school.example/fourth', 'count' => 9],
        ]))['doors'][0];
        $this->assertCount(3, $door['actions']);
        [$day, $answers, $diets] = $door['actions'];
        $this->assertFalse($day['hascount']);
        $this->assertTrue($answers['hascount']);
        $this->assertSame('3', $answers['countlabel']);
        $this->assertFalse($diets['hascount']);
        $this->assertFalse($day['isnew']);
    }

    /**
     * A new function says «New» for two weeks from the day the block first saw it, and it is the function that counts,
     * not who looks or the parameters of its address.
     */
    public function test_new(): void {
        $this->resetAfterTest();
        $now = time();
        $url = 'https://school.example/local/pretend/answers.php?centreid=1';
        $this->assertTrue(news::fresh('local_pretend', $url, $now));
        $this->assertTrue(news::fresh(
            'local_pretend',
            'https://school.example/local/pretend/answers.php?centreid=2',
            $now + news::DAYS - 1
        ));
        $this->assertFalse(news::fresh('local_pretend', $url, $now + news::DAYS));
        $this->assertTrue(news::fresh('local_other', $url, $now + news::DAYS), 'another service, another function');

        $door = board::build($this->service([], [['label' => 'Nueva', 'url' => 'https://school.example/new', 'new' => true],
            ['label' => 'De siempre', 'url' => 'https://school.example/old']]))['doors'][0];
        $this->assertTrue($door['actions'][0]['isnew']);
        $this->assertFalse($door['actions'][1]['isnew']);
        $this->assertArrayNotHasKey('new', $door['actions'][0]);
    }

    /**
     * The panel, painted: the bubble is a link to the most pressing, the shortcuts carry theirs, and «New».
     */
    public function test_painted(): void {
        global $OUTPUT;
        $this->resetAfterTest();
        $board = board::build($this->service(
            [['text' => '3 respuestas esperan', 'url' => 'https://school.example/answers', 'level' => 'today', 'count' => 3]],
            [['label' => 'Respuestas', 'url' => 'https://school.example/answers', 'count' => 3, 'new' => true]]
        ));
        $html = $OUTPUT->render_from_template('block_oksigeniatembiapo/board', $board);
        $this->assertStringContainsString('<a class="tbp-count tbp-c-attend" href="https://school.example/answers"', $html);
        $this->assertStringContainsString('<span class="tbp-dot tbp-c-attend" aria-hidden="true">3</span>', $html);
        $this->assertStringContainsString('class="tbp-new"', $html);
    }
}
