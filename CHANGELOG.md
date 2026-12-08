# Changelog

## 0.7.1

- «Suggestions» and «I don't understand something», copied again from the common kit: at most 10 suggestions and doubts
  in an hour and 30 in a day from each person, the picture read whole and stored again as an image, one vote per person
  and piece, and the part of the site of each suggestion, note and help (the new field `scope`, which the upgrade adds).
- In Spanish, «enviar» where the texts said «mandar».

## 0.7.0

- **A colour and a mark for each class of what waits**, the same on any theme, light and dark: «Urgent» in red with the
  disc with «!», «To attend to» in blue with a clock, «To review» in green with a magnifying glass, and «No news» (a
  service that did not answer) in the ink of the text with its question mark.
- **«To sort out» in groups by class**, the most pressing first, each with its mark, its name and how many lines. Every
  line in sight, each with its way to where it is sorted out and «Sort it out» always written; no more «and N more».
- **The bubbles in the colour of their class**: a door's, that of its most pressing line, with its mark inside; each
  shortcut's, its own. Screen readers say the class first.
- `board::build()` no longer gives `shown`, `more`, `hasmore`, `morecount` and `morelabel`; `alerts`, in one list, stays.

## 0.6.0

- **Contract version 4, the classes of what waits.** An alert is `urgent` (it cannot wait), `attend` (someone waits for an
  answer or a step) or `review` (to look at when there is a moment); `today`, of the versions before, is read as `attend`,
  so a plugin of version 3 works the same. A shortcut can say its own class; without it, it takes the class of the line of
  its door that goes to the same address.
- `board::build()` gives each door the class of its bubble (`level`, that of its most pressing line), each shortcut its
  `level`, and the board `groups`, «To sort out» by class with each line's own way to where it is sorted out, for the
  colours by class that come next and for an app that shows the same panel. The panel looks as before.

## 0.5.0

- **Bubbles that say how much waits.** The bubble of each door counts the things waiting in it, not its lines (54
  families waiting, not «1»), red when one is urgent, and it is a link straight to the most pressing. Each shortcut can
  have its own bubble with what waits behind it, so what is to be done is one click from the dashboard.
- **What is new says so.** A shortcut a plugin marks as a new function says «New» for two weeks from the day the block
  first sees it on the site; then it is one more shortcut.
- Contract version 3: `count` in the alerts and in the shortcuts, `new` in the shortcuts, up to three shortcuts. A plugin
  of version 2 works the same: its bubble counts its lines. `board::build()` gives each door `badge` and `badgeurl`, and
  each shortcut `count` and `isnew`, for an app that shows the same panel.

## 0.4.2

- «No entiendo algo» and the marks of «Sugerencias» no longer pick what is not on view: rounding the space of a closed
  menu used to name that menu. On a phone, the page moves up so the ring of the piece shows above the sheet.

## 0.4.1

- html2canvas, the library that draws the picture of a suggestion, declared in thirdpartylibs.xml and left out of the
  scan of secrets: its minified data looked like a key.

## 0.4.0

- «Sugerencias» at the foot of the panel, the piece of the common kit: an idea or something that does not work, marked on
  a picture of the page, goes to whoever gathers them on the site, with the answer back to who proposed it and, for what
  belongs to the tool, «Pasar a Oksigenia». It does not need Oksigenia Marandu on the site.
- «No entiendo algo»: «To sort out», «Your services», each door and a door that does not answer carry a common name, and
  whoever does not understand one rounds it and gets what it is for; if that is not enough, they ask whoever runs the
  platform.
- Privacy: the suggestions, notes and doubts of a person are exported and forgotten.

## 0.3.0

- **A service that fails no longer vanishes.** Its doors stay for whoever had them, with their logo, saying since when the
  service does not answer, with a question mark instead of the number of alerts, and with a line in «To sort out», always
  in sight: nothing waiting and not knowing are not the same. The block keeps, of whoever runs something, the name and the
  address of their doors and when each service last answered, as preferences of theirs.
- The contract: a function that fails lets its exception go instead of returning `[]`. `board::ask()` gives the services
  that did not answer, for an app that shows the same panel.

## 0.2.2

- The name of each service in «To sort out» is read whole also on a wide screen: its column is as wide as the longest name
  in the list, and past the widest it allows the name wraps to a second line instead of being cut.

## 0.2.1

- The setting of the services is written when Moodle applies its default, so it no longer shows as a new setting on every upgrade of any plugin.

## 0.2.0

- **One panel, whichever services and however many.** «To sort out»: the alerts of every service in one list, the urgent
  first, then by when they are due (`due`, new in the contract), five in sight and the rest behind «and N more»; each
  line says its service, with its logo. «Your services»: a door into each, all the same size, with how many alerts it has;
  one wide door, a row of up to four, rows of four, or compact doors when there are many.
- **A fixed order**, never the one the plugins answer in: the site's, set in the block's settings with the services to
  hide; the list fills itself with what is installed.
- **Each door carries the logo of its product**, its plugin's own icon, in its colours; the block's neutral one when it
  has none.
- The block knows no product, and the README is the contract any new one follows, now version 2.
- **The art direction's design**: the urgent with a red disc and a soft veil, those of today with an amber clock, each
  line straight to «Sort it out»; doors with the product's logo on a plate that stays light also in dark mode, the figures
  of the state in bold, an arrow by the name, and how many alerts it has; compact doors without the shortcuts.

## 0.1.1

- At the top and across the whole width also on a dashboard whose theme lays its blocks out in columns.

## 0.1.0

- First version: what is waiting to be sorted out across every service, the urgent first, and a door into each; the
  contract any plugin uses to take part (`<component>_oksigenia_work`); on install, at the top of every dashboard; and
  «My courses» out of the main bar for whoever has no course. A plain look until the art direction's design.
