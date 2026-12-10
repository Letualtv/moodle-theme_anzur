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

namespace theme_anzur\output;

/**
 * Tests for the logo methods of the theme_anzur core renderer.
 *
 * @package    theme_anzur
 * @copyright  2026 Antonio Pulido
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(core_renderer::class)]
final class core_renderer_test extends \advanced_testcase {
    /**
     * Returns the core renderer of the theme for a fresh page.
     *
     * @return core_renderer
     */
    private function get_renderer(): core_renderer {
        $page = new \moodle_page();
        $page->set_context(\core\context\system::instance());
        $page->force_theme('anzur');
        $renderer = $page->get_renderer('core', null, RENDERER_TARGET_GENERAL);
        $this->assertInstanceOf(core_renderer::class, $renderer);
        return $renderer;
    }

    /**
     * Without an uploaded logo, both logos point to the theme's own SVG.
     */
    public function test_theme_logo_by_default(): void {
        $this->resetAfterTest();
        $renderer = $this->get_renderer();

        $this->assertStringContainsString('/anzur/theme_anzur/', $renderer->get_logo_url()->out(false));
        $this->assertStringContainsString('logo', $renderer->get_logo_url()->out(false));
        $this->assertSame($renderer->get_logo_url()->out(false), $renderer->get_compact_logo_url()->out(false));
        $this->assertTrue($renderer->should_display_navbar_logo());
    }

    /**
     * A logo uploaded in Site administration > Appearance > Logos wins over the theme's.
     */
    public function test_uploaded_logo_wins(): void {
        $this->resetAfterTest();
        set_config('logo', '/academia.png', 'core_admin');
        set_config('logocompact', '/academia-compact.png', 'core_admin');
        $renderer = $this->get_renderer();

        $this->assertStringContainsString('/core_admin/logo/', $renderer->get_logo_url()->out(false));
        $this->assertStringContainsString('/core_admin/logocompact/', $renderer->get_compact_logo_url()->out(false));
    }
}
