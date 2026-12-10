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

namespace theme_anzur\output\core;

use core\url;
use theme_anzur\output\course_cards;

defined('MOODLE_INTERNAL') || die();

require_once(\core_component::get_component_directory('core_course') . '/renderer.php');

/**
 * Course renderer for theme_anzur.
 *
 * Only the course list of the site home is overridden: it is shown as a grid of cards, see
 * {@see course_cards}. Category pages and the full course list keep Moodle's default output.
 *
 * @package    theme_anzur
 * @copyright  2026 Antonio Pulido
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_renderer extends \core_course_renderer {
    #[\Override]
    public function frontpage_available_courses() {
        global $CFG;

        $options = ['recursive' => true, 'limit' => $CFG->frontpagecourselimit];
        $top = \core_course_category::top();
        $courses = $top->get_courses($options);
        $total = $top->get_courses_count($options);

        // With no courses, or while editing, keep Moodle's output: it offers to add a course.
        if (!$courses || $this->page->user_is_editing()) {
            return parent::frontpage_available_courses();
        }

        $moreurl = $total > count($courses) ? new url('/course/index.php') : null;
        return $this->render_from_template(
            'theme_anzur/course_cards',
            (new course_cards(array_values($courses), $moreurl))->export_for_template($this),
        );
    }
}
