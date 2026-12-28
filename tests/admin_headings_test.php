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
 * Tests the layout of the lists on the Site administration page.
 *
 * @package    theme_moove
 * @copyright  2026 Vidya Mantra EduSystems Pvt. Ltd.
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversNothing]
final class admin_headings_test extends \advanced_testcase {
    /**
     * Long headings need room next to their links, and the links must be able to move below them.
     */
    public function test_headings_have_room_next_to_their_links(): void {
        $css = preg_replace('/\s+/', '', \core\output\theme_config::load('moove')->get_css_content());
        $row = '#page-admin-search.tab-pane.row>';

        $this->assertStringContainsString($row . '.col-sm-3{min-width:11.5rem;overflow-wrap:break-word', $css);
        $this->assertStringContainsString($row . '.col-sm-9{flex:11', $css);
        $this->assertStringContainsString('width:auto;min-width:min(18rem,100%)', $css);
    }
}
