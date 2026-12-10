# Anzur (theme_anzur)

A child theme of Boost for Moodle 5.2 and 5.3, made for the Academia Anzur demo site.

Status: beta.

## What it does

- Inherits Boost's layouts, templates and renderers. No Boost template is copied, so Moodle
  upgrades apply to this theme without merging.
- Brand: its own logo (`pix/logo.svg`, `pix/favicon.ico`), a palette named after Lucena (tinta,
  rio, olivo, albero and cal) and a type scale with Source Serif 4 for headings and Inter for the
  interface. The fonts are served from `fonts/`, with no requests to third parties.
- `scss/pre.scss` sets the variables before Boost's preset, using `!default` so the brand colour
  setting still wins. The rules are split by area in `scss/anzur/`: fonts, base, navbar, login,
  course, frontpage and components.
- Two renderer overrides, each limited to what it changes:
  - `theme_anzur\output\core_renderer`: uses the theme logo while no logo has been uploaded in
    Site administration > Appearance > Logos.
  - `theme_anzur\output\core\course_renderer`: shows the site home course list as cards
    (`templates/course_cards.mustache`), with the course image or Moodle's generated pattern.
- Content components for the site home, used by the demo:

  | Class | Use |
  | --- | --- |
  | `anzur-hero` | Dark band at the top, with a text column and a side box. |
  | `anzur-band`, `anzur-band-cal` | Full-width section; the second one on the cal background. |
  | `anzur-container` | Centres the content of a band. |
  | `anzur-eyebrow` | Small uppercase label above a title. |
  | `anzur-section-intro` | Introductory paragraph of a band. |
  | `anzur-steps` | Numbered steps (an `ol`). |
  | `anzur-example` | Example question and answer. |
  | `anzur-stack` | Grid of short facts (a `ul`). |
  | `anzur-credits` | Credits line at the end of a band. |
  | `anzur-demo-access` | Box with the demo accounts, on the site home and the login page. |

- Settings: brand colour, raw initial SCSS and raw SCSS.

## Requirements

- Moodle 5.2 or 5.3.
- PHP 8.3 or 8.4.

## Installation

1. Copy the theme to `public/theme/anzur` in your Moodle code.
2. Visit Site administration > Notifications to install it.
3. Select it in Site administration > Appearance > Themes.

## Development

- Coding style: Moodle coding style, checked with moodle-cs.
- Tests: `vendor/bin/phpunit --testsuite theme_anzur_testsuite`
- CI: GitHub Actions with moodle-plugin-ci on Moodle 5.2 (PHP 8.3 with MariaDB 10.11, PHP 8.4
  with PostgreSQL 16) and Moodle 5.3.

## Licence

GNU GPL v3 or later. See LICENSE.

The fonts in `fonts/` (Inter and Source Serif 4) are distributed under the SIL Open Font
License 1.1; see `fonts/OFL-Inter.txt` and `fonts/OFL-SourceSerif4.txt`.

Copyright 2026 Antonio Pulido.
