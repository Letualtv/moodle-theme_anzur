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
 * Settings for theme_anzur.
 *
 * @package    theme_anzur
 * @copyright  2026 Antonio Pulido
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $setting = new admin_setting_configcolourpicker(
        'theme_anzur/brandcolor',
        get_string('brandcolor', 'theme_anzur'),
        get_string('brandcolor_desc', 'theme_anzur'),
        '',
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);

    $setting = new admin_setting_scsscode(
        'theme_anzur/scsspre',
        get_string('rawscsspre', 'theme_anzur'),
        get_string('rawscsspre_desc', 'theme_anzur'),
        '',
        PARAM_RAW,
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);

    $setting = new admin_setting_scsscode(
        'theme_anzur/scss',
        get_string('rawscss', 'theme_anzur'),
        get_string('rawscss_desc', 'theme_anzur'),
        '',
        PARAM_RAW,
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);
}
