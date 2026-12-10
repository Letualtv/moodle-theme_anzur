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
use core_course_list_element;

/**
 * Tests for the course cards of the site home.
 *
 * @package    theme_anzur
 * @copyright  2026 Antonio Pulido
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(course_cards::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(core\course_renderer::class)]
final class course_cards_test extends \advanced_testcase {
    /**
     * Each card has the course name, link, plain text summary and number of visible topics.
     */
    public function test_export_for_template(): void {
        global $PAGE;
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course([
            'fullname' => 'Auxiliar Administrativo del Estado',
            'summary' => '<p>Bloque I: <a href="https://example.com">Constitución</a>.</p>',
            'summaryformat' => FORMAT_HTML,
            'numsections' => 4,
        ]);
        \core_courseformat\formatactions::section($course)->set_visibility(
            get_fast_modinfo($course)->get_section_info(4),
            false,
        );

        $cards = new course_cards([new core_course_list_element($course)]);
        $data = $cards->export_for_template($PAGE->get_renderer('core'));

        $this->assertFalse($data['hasmore']);
        $this->assertCount(1, $data['courses']);
        $card = $data['courses'][0];
        $this->assertSame('Auxiliar Administrativo del Estado', $card['fullname']);
        $this->assertSame((new url('/course/view.php', ['id' => $course->id]))->out(false), $card['viewurl']);
        $this->assertSame('Bloque I: Constitución.', $card['summary']);
        $this->assertSame(3, $card['topics']);
    }

    /**
     * A course without an image gets Moodle's generated pattern; one with an image uses it.
     */
    public function test_course_image(): void {
        global $PAGE;
        $this->resetAfterTest();
        $plain = $this->getDataGenerator()->create_course();
        $withimage = $this->getDataGenerator()->create_course();
        get_file_storage()->create_file_from_string([
            'contextid' => \core\context\course::instance($withimage->id)->id,
            'component' => 'course',
            'filearea' => 'overviewfiles',
            'itemid' => 0,
            'filepath' => '/',
            'filename' => 'portada.jpg',
        ], file_get_contents(__DIR__ . '/../../pix/screenshot.jpg'));

        $cards = new course_cards([new core_course_list_element($plain), new core_course_list_element($withimage)]);
        [$first, $second] = $cards->export_for_template($PAGE->get_renderer('core'))['courses'];

        $this->assertFalse($first['hasimage']);
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $first['image']);
        $this->assertTrue($second['hasimage']);
        $this->assertStringContainsString('/course/overviewfiles/', $second['image']);
    }

    /**
     * The link to the full list only appears when not every course fits.
     */
    public function test_more_link(): void {
        global $PAGE;
        $this->resetAfterTest();
        $moreurl = new url('/course/index.php');

        $data = (new course_cards([], $moreurl))->export_for_template($PAGE->get_renderer('core'));

        $this->assertTrue($data['hasmore']);
        $this->assertSame($moreurl->out(false), $data['moreurl']);
    }

    /**
     * The site home course list is rendered as cards, limited to the site setting.
     */
    public function test_frontpage_available_courses(): void {
        global $CFG;
        $this->resetAfterTest();
        $this->getDataGenerator()->create_course(['fullname' => 'Policía Local de Andalucía']);
        $this->getDataGenerator()->create_course(['fullname' => 'Administrativo de la Junta']);
        $CFG->frontpagecourselimit = 1;
        $this->setUser($this->getDataGenerator()->create_user());

        $page = new \moodle_page();
        $page->set_context(\core\context\system::instance());
        $page->set_url('/');
        $page->force_theme('anzur');
        $renderer = $page->get_renderer('core', 'course', RENDERER_TARGET_GENERAL);
        $this->assertInstanceOf(core\course_renderer::class, $renderer);

        $html = $renderer->frontpage_available_courses();

        $this->assertStringContainsString('anzur-course-cards', $html);
        $this->assertSame(1, substr_count($html, 'anzur-course-card"'));
        $this->assertStringContainsString('/course/index.php', $html);
    }
}
