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
 * @package theme_moove
 * @copyright 2026 Vidya Mantra EduSystems Pvt. Ltd.
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \theme_moove\api\darkmode
 */
final class darkmode_preference_test extends \advanced_testcase {
    /** A new user's first click must turn dark mode on. */
    public function test_first_toggle_is_persisted(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        $this->assertNull(get_user_preferences('dark-mode-on', null));
        \theme_moove\api\darkmode::toggledarkmode();
        $this->setGuestUser();
        $this->setUser($user->id);
        $this->assertTrue((bool)get_user_preferences('dark-mode-on', false));
        \theme_moove\api\darkmode::toggledarkmode();
        $this->assertFalse((bool)get_user_preferences('dark-mode-on', true));
    }
}
