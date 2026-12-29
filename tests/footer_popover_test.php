<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace theme_moove;

/**
 * Checks the compiled styles of the question mark popup.
 *
 * @package    theme_moove
 * @copyright  2026 Vidya Mantra EduSystems Pvt. Ltd.
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversNothing]
final class footer_popover_test extends \advanced_testcase {
    /**
     * The popup follows the page colours, while the surrounding footer is always dark.
     */
    public function test_text_and_links_follow_the_body_colour(): void {
        $css = preg_replace('/\s+/', '', \core\output\theme_config::load('moove')->get_css_content());
        $section = '#page-footer.popover.footer.popover-body.footer-section';

        $this->assertStringContainsString($section . '{color:var(--bs-body-color)', $css);
        $this->assertStringContainsString($section . 'a{color:inherit', $css);
    }
}
