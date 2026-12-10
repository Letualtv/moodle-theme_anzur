# Anzur (theme_anzur)

A child theme of Boost for Moodle 5.2 and 5.3, made for the Academia Anzur demo site.

Status: beta.

## What it does

- Inherits Boost's layouts, templates and renderers. Nothing is copied from Boost, so Moodle
  upgrades apply to this theme without merging.
- Sets its own palette and type scale in `scss/pre.scss`, before Boost's preset, using `!default`
  so the brand colour setting still wins.
- Adds a few rules in `scss/post.scss`: top bar, login page, course cards, reading width for
  pages and books, and two content classes used by the demo:
  - `anzur-hero`: welcome banner for the site home.
  - `anzur-demo-access`: box with the demo accounts.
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

Copyright 2026 Antonio Pulido.
