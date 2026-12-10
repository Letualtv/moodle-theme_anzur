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

namespace theme_anzur;

/**
 * Tests for the SCSS callbacks of theme_anzur.
 *
 * @package    theme_anzur
 * @copyright  2026 Antonio Pulido
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_anzur_get_main_scss_content')]
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_anzur_get_scss_partials')]
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_anzur_get_pre_scss')]
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_anzur_get_extra_scss')]
final class lib_test extends \advanced_testcase {
    #[\Override]
    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/anzur/lib.php');
        parent::setUpBeforeClass();
    }

    /**
     * Without settings the theme adds nothing before or after its own SCSS.
     */
    public function test_callbacks_without_settings(): void {
        $this->resetAfterTest();
        $theme = \theme_config::load('anzur');

        $this->assertSame('', theme_anzur_get_pre_scss($theme));
        $this->assertSame('', theme_anzur_get_extra_scss($theme));
    }

    /**
     * The brand colour becomes $primary and the raw SCSS settings are added in place.
     */
    public function test_callbacks_with_settings(): void {
        $this->resetAfterTest();
        set_config('brandcolor', '#123456', 'theme_anzur');
        set_config('scsspre', '$secondary: #654321;', 'theme_anzur');
        set_config('scss', '.example { color: red; }', 'theme_anzur');
        $theme = \theme_config::load('anzur');

        $pre = theme_anzur_get_pre_scss($theme);
        $this->assertStringContainsString('$primary: #123456;', $pre);
        $this->assertStringContainsString('$secondary: #654321;', $pre);
        $this->assertLessThan(strpos($pre, '$secondary'), strpos($pre, '$primary'));
        $this->assertStringContainsString('.example { color: red; }', theme_anzur_get_extra_scss($theme));
    }

    /**
     * The main SCSS puts the theme variables before Boost's preset and the theme rules after it.
     */
    public function test_main_scss_order(): void {
        $scss = theme_anzur_get_main_scss_content(\theme_config::load('anzur'));

        $variables = strpos($scss, '$anzur-albero');
        $boost = strpos($scss, '@import "design-system"');
        $rules = strpos($scss, '.anzur-hero');
        $this->assertNotFalse($variables);
        $this->assertNotFalse($boost);
        $this->assertNotFalse($rules);
        $this->assertLessThan($boost, $variables);
        $this->assertLessThan($rules, $boost);
    }

    /**
     * Every partial listed by the theme exists.
     */
    public function test_partials_exist(): void {
        global $CFG;

        foreach (theme_anzur_get_scss_partials() as $partial) {
            $this->assertFileExists($CFG->dirroot . '/theme/anzur/scss/anzur/_' . $partial . '.scss');
        }
    }

    /**
     * The whole stylesheet compiles with the theme settings applied.
     */
    public function test_stylesheet_compiles(): void {
        $this->resetAfterTest();
        set_config('brandcolor', '#123456', 'theme_anzur');
        $theme = \theme_config::load('anzur');

        $css = $theme->get_css_content_debug('scss', null, null);

        $this->assertIsString($css);
        $this->assertStringContainsString('.anzur-hero', $css);
        $this->assertStringContainsString('.anzur-course-card', $css);
        $this->assertStringContainsString('font-family: "Source Serif 4"', $css);
    }
}
