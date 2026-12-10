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
 * SCSS callbacks for theme_anzur.
 *
 * @package    theme_anzur
 * @copyright  2026 Antonio Pulido
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Returns the partials under scss/anzur, in the order they are added to the stylesheet.
 *
 * @return string[] File names without the leading underscore and the extension.
 */
function theme_anzur_get_scss_partials(): array {
    return ['fonts', 'base', 'navbar', 'login', 'course', 'frontpage', 'components'];
}

/**
 * Returns the main SCSS: the theme variables, Boost's default preset and the theme partials.
 *
 * The variables in scss/pre.scss use !default, so the brand colour set in the theme settings,
 * which is prepended by {@see theme_anzur_get_pre_scss()}, takes precedence.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_anzur_get_main_scss_content(theme_config $theme): string {
    global $CFG;

    $scss = file_get_contents(__DIR__ . '/scss/pre.scss') . "\n"
        . file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss') . "\n";
    foreach (theme_anzur_get_scss_partials() as $partial) {
        $scss .= file_get_contents(__DIR__ . '/scss/anzur/_' . $partial . '.scss') . "\n";
    }
    return $scss;
}

/**
 * Returns the SCSS to prepend: the brand colour and the raw initial SCSS from the settings.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_anzur_get_pre_scss(theme_config $theme): string {
    $scss = '';
    if (!empty($theme->settings->brandcolor)) {
        $scss .= '$primary: ' . $theme->settings->brandcolor . ";\n";
    }
    if (!empty($theme->settings->scsspre)) {
        $scss .= $theme->settings->scsspre . "\n";
    }
    return $scss;
}

/**
 * Returns the SCSS to append: the raw SCSS from the settings.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_anzur_get_extra_scss(theme_config $theme): string {
    return !empty($theme->settings->scss) ? $theme->settings->scss . "\n" : '';
}
