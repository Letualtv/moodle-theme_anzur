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

use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;
use core\url;
use core_course\external\course_summary_exporter;
use core_course_list_element;

/**
 * Grid of course cards for the site home.
 *
 * Each card shows the course image (or Moodle's generated pattern when the course has none), the
 * number of topics, the name, the summary and a link to enter the course.
 *
 * @package    theme_anzur
 * @copyright  2026 Antonio Pulido
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_cards implements renderable, templatable {
    /**
     * Constructor.
     *
     * @param core_course_list_element[] $courses The courses to show, in order.
     * @param url|null $moreurl Link to the full course list, or null when every course is shown.
     */
    public function __construct(
        /** @var core_course_list_element[] The courses to show, in order. */
        protected array $courses,
        /** @var url|null Link to the full course list, or null when every course is shown. */
        protected ?url $moreurl = null,
    ) {
    }

    #[\Override]
    public function export_for_template(renderer_base $output): array {
        $cards = [];
        foreach ($this->courses as $course) {
            $cards[] = $this->export_course($course, $output);
        }
        return [
            'courses' => $cards,
            'hasmore' => $this->moreurl !== null,
            'moreurl' => $this->moreurl?->out(false),
        ];
    }

    /**
     * Exports the data of one card.
     *
     * @param core_course_list_element $course The course.
     * @param renderer_base $output The renderer.
     * @return array
     */
    protected function export_course(core_course_list_element $course, renderer_base $output): array {
        $image = course_summary_exporter::get_course_image($course);

        // Plain text: the whole card is a link, so links inside the summary could not be followed.
        $summary = '';
        if ($course->has_summary()) {
            $summary = shorten_text(content_to_text($course->summary, $course->summaryformat), 180);
        }

        return [
            'id' => $course->id,
            'fullname' => $course->get_formatted_name(),
            'viewurl' => (new url('/course/view.php', ['id' => $course->id]))->out(false),
            'image' => $image ?: $output->get_generated_image_for_id($course->id),
            'hasimage' => $image !== false,
            'summary' => $summary,
            'topics' => $this->count_topics($course),
        ];
    }

    /**
     * Counts the topics of a course: the visible sections after the general one.
     *
     * @param core_course_list_element $course The course.
     * @return int
     */
    protected function count_topics(core_course_list_element $course): int {
        $topics = 0;
        foreach (get_fast_modinfo($course->id)->get_section_info_all() as $section) {
            if ($section->section > 0 && $section->visible && !$section->is_delegated()) {
                $topics++;
            }
        }
        return $topics;
    }
}
