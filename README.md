# Your work (Oksigenia Tembiapo)

A Moodle dashboard block for the people who run something: the canteen, the library, the office, the screens, whatever
the site has. One panel, whichever services and however many: above, **To sort out**, the alerts of all of them in one
list, by class and the urgent first, each straight to where it is sorted out; below, **Your services**, a door into each, all the same
size. Whoever runs nothing sees nothing: the block does not show.

*Tembiapo* is «work» in Guarani.

- Moodle 4.5 to 6.0, PHP 8.1 or later.
- The block knows no product: it finds the plugins that take part. A new one fits in by adding one function, without a
  new version of the block.
- On install it goes to the top of the default dashboard and of the dashboards people have made their own, without
  touching anything else of theirs; across the whole width, also on a theme that lays the dashboard out in columns.
- Settings: the order of the services and the ones to hide (the list fills itself with what is installed; one that
  arrives later goes at the end), and «My courses» out of the main bar for whoever is enrolled in no course (on by
  default; it comes back as soon as they have one).
- A service that fails keeps its place: the door stays for whoever had it, with a question mark and since when it does not
  answer, and «To sort out» has a line of it. Nothing and not knowing are never the same.
- What it stores: of whoever runs something, the name and the address of their doors and when each service last answered,
  as preferences of theirs.

## The panel

- **To sort out** shows only when there is something, in groups by class, each with its mark, its name in its colour and
  how many lines: «Urgent» (red, a disc with «!»), «No news» (a service that did not answer), «To attend to» (blue, a
  clock) and «To review» (green, a magnifying glass). Within a group, the ones that are due sooner (`due`), then the order
  of the services. Each line says its service, with its logo, and leads to where it is sorted out. Every line in sight.
  Colour and mark go together, never colour alone, with the same values on any theme, light and dark.
- **Your services**: one door per service, with its logo, its name, a line of its state and its bubble: how many things
  wait, in the colour and with the mark of the most pressing of them, to which it leads; its shortcuts below, each with its own bubble when
  something waits behind it, and «New» for two weeks when it is a new function. An alert is never repeated as text in its
  door.
- **A service that does not answer** (it throws, or nothing of its answer fits) keeps the doors the person had the last
  time it did, with its logo: since when it does not answer instead of its state, a question mark instead of the number.
  Its line in «To sort out» goes after the urgent, in «No news». Whoever had no door there sees nothing of it.
- **A fixed order**, never the one the plugins answer in: the one the site chose, and the rest by name.
- **The grid fits the number**: one wide door; two to four in a row; five to eight, rows of four; more, compact doors.
  Narrower screens, two per row and then one.

## How a plugin takes part — contract version 3

Any plugin can add its doors. It writes one function in its `lib.php`; without this block installed nobody calls it,
and the plugin works the same.

```php
/**
 * The doors of this plugin in «Your work», for one person.
 *
 * @param int $userid
 * @return array[] its doors; [] when the person runs nothing here
 */
function local_example_oksigenia_work(int $userid): array {
    return [[
        'key' => 'local_example',
        'title' => 'Canteen',
        'url' => (new moodle_url('/local/example/index.php'))->out(false),
        'status' => '312 menus today · 4 without a choice',
        'alerts' => [
            ['text' => '4 pupils without a menu for tomorrow; it closes at 10:30', 'url' => '…', 'level' => 'urgent',
                'due' => $closes, 'count' => 4],
            ['text' => '3 answers of families wait', 'url' => '…', 'level' => 'today', 'count' => 3],
        ],
        'actions' => [
            ['label' => 'Today\'s menu', 'url' => '…'],
            ['label' => 'Answers of the families', 'url' => '…', 'count' => 3, 'new' => true],
        ],
    ]];
}
```

| Field | | What it is |
|---|---|---|
| `key` | yes | Unique across the site: the component, or the component and something of its own (`local_example-3`) when a plugin gives several doors. |
| `title` | yes | The short name of the service, as the person knows it. |
| `url` | yes | The door: the main page of the service for this person. Once they go in, they are inside the service. |
| `status` | | One line with figures: what the service is like now. |
| `alerts` | | What is waiting to be sorted out, each `['text', 'url', 'level', 'due', 'count']`: `level` is `urgent` (it cannot wait), `attend` (someone waits for an answer or a step) or `review` (to look at when there is a moment), and `today`, of versions 1 to 3, is read as `attend`; `due`, optional, the Unix time it is due by, to put the sooner first; `count`, optional, how many things wait in that line (see «The bubbles»). Empty when there is nothing; never «all fine». Without its own `url`, an alert goes to the door, but it is better straight to where it is sorted out. |
| `actions` | | Up to three shortcuts inside the service, each `['label', 'url', 'count', 'new', 'level']`: `count`, optional, how many things wait behind it; `new`, optional, `true` for a function that is new; `level`, optional, the class of what waits behind it, as in the alerts (without it, the class of the alert of the door that goes to the same address, or `attend`). |

**The bubbles.** The bubble of a door adds up the `count` of its alerts: an alert without one counts 1, and one with
`count` 0 shows in «To sort out» and makes the bubble red if it is urgent, but adds nothing, for a line about something
another line already counts (a conversation that waits too long, among «Mine»); the lines of a door never count the same
thing twice. If all its lines say 0, the bubble says how many lines there are. Past 99 it says «99+». The bubble is a link
to the most pressing alert of the door: the urgent first, then those to attend to, then those to review, and within a
class the one due sooner; it takes the colour of that alert's class. A shortcut's own `count` is its own bubble, in the
colour of its class, so the way to what waits is one click from the dashboard: give it to the shortcut that leads exactly
there.

**The classes.** «To sort out» puts the alerts together by class, the most pressing first, each line with its own way to
where it is sorted out. `urgent`: it cannot wait (a menu not set for tomorrow, a screen down). `attend`: someone waits for
an answer or a step (the answers of families, a letter not sent). `review`: to look at when there is a moment (a recipe
without its allergens). Choose by what happens if nobody does it today, not by how many there are.

**What is new.** A shortcut with `new` says «New» for two weeks from the day the block first sees it on the site, whatever
version of the plugin brought it and whenever the site installed it; then it is one more shortcut, also if the plugin
keeps the mark (better to take it out in a later version). For a function people would not find by themselves, not for
every change.

**The logo** of each door is the plugin's own icon, `pix/icon.svg` (or `pix/icon.png`), the one Moodle shows for it, in
the colours of its brand: the block does not paint it over. A plugin without one gets the block's neutral one. The `icon`
field of contract version 1 is ignored.

The rules, the same for every plugin:

- **Only with permission.** A person who runs nothing in the plugin gets `[]`.
- **Cheap.** It runs on every load of the dashboard: under 50 ms, with a cache of its own (a minute is enough). A slower
  one is noted for developers.
- **Generic texts**, by what the permission lets the person do, without the name of any centre.
- **Plain text** in every field: the block takes out any markup. Dates and figures already written for the person.
- **Tolerant both ways.** The block ignores the fields it does not know and copes with the optional ones missing; a door
  without a title or an address is left out, and the other services show the same whatever one does.
- **Let it throw.** `[]` means «this person runs nothing here», never «I could not find out». A function that fails lets its
  exception go: the block catches it, notes it for developers and shows the door as not answering. A function that catches
  it and returns `[]` makes the door vanish, and whoever runs the service reads that as nothing waiting.

### Trying it

The block builds the panel from what the plugins return, so a plugin can check its doors in a PHPUnit test of its own:

```php
$board = \block_oksigeniatembiapo\local\board::build(['local_example' => local_example_oksigenia_work($userid)]);
$this->assertTrue($board['hasdoors']);
```

On a site, the block's settings list every plugin that takes part.

Another plugin that shows the same panel somewhere else (an app) asks the block, and gets the services that did not answer
too: `$asked = board::ask($userid, $skip)`, then `board::build($asked['raw'], $order, $icons, $asked['silent'])`. Their
doors have `silent`, and their alerts the level `unknown`, which no plugin gives. Each door has `alertcount` (its lines in
«To sort out»), `badge` (what its bubble says, as a number) and `badgeurl` (the way to the most pressing); each shortcut,
`count`, `isnew` and `level`; each alert, its `count`; the doors, `level` (the class of their bubble, empty without
alerts); and the board, `groups`, «To sort out» by class (`level`, `label`, `alerts`, `linecount`).

### Versions of the contract

| Version | Since | Change |
|---|---|---|
| 4 | 0.6.0 | The classes: `level` of an alert is `urgent`, `attend` or `review` (`today` is read as `attend`), and a shortcut can have its own `level`. A plugin of version 3 works the same: its lines of today are to attend to. |
| 3 | 0.5.0 | `count` in the alerts and in the shortcuts, for the bubbles; `new` in the shortcuts; up to three shortcuts. A plugin of version 2 works the same: its bubble counts its lines. |
| 2 | 0.2.0 | `due` in the alerts; the logo is the plugin's `pix/icon`, and the `icon` field is ignored. |
| 1 | 0.1.0 | `key`, `title`, `url`, `status`, `alerts` (`text`, `url`, `level`), `actions`, `icon`. |

A change that a plugin of the previous version would not survive gets a new version number and is agreed first.

## Development

```bash
php admin/tool/phpunit/cli/init.php
vendor/bin/phpunit --testsuite block_oksigeniatembiapo_testsuite
```

## Licence

GNU GPL v3 or later. © 2026 Oksigenia SL.
