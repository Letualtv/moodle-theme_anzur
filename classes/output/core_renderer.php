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

use core\url;

/**
 * Core renderer for theme_anzur.
 *
 * Only the logo methods are overridden: the theme ships its own logo, used while no logo has been
 * uploaded in Site administration > Appearance > Logos. An uploaded logo always wins.
 *
 * @package    theme_anzur
 * @copyright  2026 Antonio Pulido
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {
    #[\Override]
    public function get_logo_url($maxwidth = null, $maxheight = 200) {
        return parent::get_logo_url($maxwidth, $maxheight) ?: $this->get_theme_logo_url();
    }

    #[\Override]
    public function get_compact_logo_url($maxwidth = 300, $maxheight = 300) {
        return parent::get_compact_logo_url($maxwidth, $maxheight) ?: $this->get_theme_logo_url();
    }

    /**
     * Returns the URL of the logo that comes with the theme, pix/logo.svg.
     *
     * The same horizontal logo is used in the top bar and on the login page: it is an SVG, so it
     * scales to both sizes.
     *
     * @return url
     */
    protected function get_theme_logo_url(): url {
        return $this->image_url('logo', 'theme_anzur');
    }
}
