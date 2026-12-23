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
 * Tests the styles of the content in the text editor.
 *
 * @package    theme_moove
 * @copyright  2026 Vidya Mantra EduSystems Pvt. Ltd.
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversNothing]
final class editor_styles_test extends \advanced_testcase {
    /**
     * Moove has no editor stylesheet of its own, so the editor has to get Boost's.
     */
    public function test_editor_gets_the_styles_of_boost(): void {
        $css = \core\output\theme_config::load('moove')->get_css_content_editor();

        $this->assertStringContainsString('.blockquote', $css);
        $this->assertStringContainsString('.alert-warning', $css);
    }
}
