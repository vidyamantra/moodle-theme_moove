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
 * Tests which colour mode a page is shown in.
 *
 * @package    theme_moove
 * @copyright  2026 Vidya Mantra EduSystems Pvt. Ltd.
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(colour_mode::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(hook_listener::class)]
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_moove_user_preferences')]
final class colour_mode_test extends \advanced_testcase {
    /**
     * The user's choice wins over the default of the site, and both count only while colour modes are on.
     *
     * @param int $enabled Whether colour modes are on in Moove.
     * @param string $default The default of the site.
     * @param string|null $choice What the user chose, if anything.
     * @param string $expected The mode of the page.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('current_mode_provider')]
    public function test_current_mode(int $enabled, string $default, ?string $choice, string $expected): void {
        $this->resetAfterTest();
        $this->setUser($this->getDataGenerator()->create_user());
        set_config('enablecolourmodes', $enabled, 'theme_moove');
        set_config('defaultcolourmode', $default, 'theme_moove');
        set_user_preference('theme_moove_colourmode', $choice);

        $this->assertSame($expected, colour_mode::get_current_mode());
    }

    /**
     * People may save only their own choice, and only a mode that exists. That includes administrators.
     */
    public function test_choice_can_be_saved(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        $this->assertTrue(\core_user::can_edit_preference('theme_moove_colourmode', $user));
        $this->assertFalse(\core_user::can_edit_preference('theme_moove_colourmode', get_admin()));
        $this->assertSame('dark', \core_user::clean_preference('dark', 'theme_moove_colourmode'));
        $this->assertSame('light', \core_user::clean_preference('purple', 'theme_moove_colourmode'));

        $this->setAdminUser();
        $this->assertFalse(\core_user::can_edit_preference('theme_moove_colourmode', $user));
    }

    /**
     * Guests get the mode of this browser or the site default. They have no menu and can't save anything.
     */
    public function test_guest(): void {
        global $PAGE, $USER;
        $this->resetAfterTest();
        $this->setGuestUser();
        set_config('enablecolourmodes', 1, 'theme_moove');
        set_config('defaultcolourmode', 'light', 'theme_moove');

        $this->assertSame('light', colour_mode::get_current_mode());
        $_COOKIE['theme_moove_colourmode'] = 'dark';
        $this->assertSame('dark', colour_mode::get_current_mode());
        $_COOKIE['theme_moove_colourmode'] = ['dark'];
        $this->assertSame('light', colour_mode::get_current_mode());
        unset($_COOKIE['theme_moove_colourmode']);

        $this->assertSame('', colour_mode::render_menu($PAGE->get_renderer('core')));
        $this->assertFalse(\core_user::can_edit_preference('theme_moove_colourmode', $USER));
    }

    /**
     * With colour modes off, nothing is added to the page.
     */
    public function test_nothing_changes_when_off(): void {
        global $PAGE;
        $this->resetAfterTest();
        $PAGE->force_theme('moove');
        set_config('defaultcolourmode', 'dark', 'theme_moove');
        $this->setUser($this->getDataGenerator()->create_user());
        set_user_preference('theme_moove_colourmode', 'dark');
        $hook = new \core\hook\output\before_html_attributes($PAGE->get_renderer('core'));

        hook_listener::before_html_attributes_listener($hook);
        $this->assertSame([], $hook->get_attributes());

        set_config('enablecolourmodes', 1, 'theme_moove');
        hook_listener::before_html_attributes_listener($hook);
        $this->assertSame(['data-bs-theme' => 'dark', 'data-colourmode' => 'dark'], $hook->get_attributes());
    }

    /**
     * Moove's mode wins when colour modes are on in Boost too.
     */
    public function test_moove_wins_over_boost(): void {
        global $PAGE;
        $this->resetAfterTest();
        $PAGE->force_theme('moove');
        foreach (['theme_boost' => 'light', 'theme_moove' => 'dark'] as $theme => $mode) {
            set_config('enablecolourmodes', 1, $theme);
            set_config('defaultcolourmode', $mode, $theme);
        }
        $hook = new \core\hook\output\before_html_attributes($PAGE->get_renderer('core'));

        \core\di::get(\core\hook\manager::class)->dispatch($hook);
        $this->assertSame('dark', $hook->get_attributes()['data-bs-theme']);
    }

    /**
     * Cases for test_current_mode().
     *
     * @return array[]
     */
    public static function current_mode_provider(): array {
        return [
            'No choice: the default of the site' => [1, 'dark', null, 'dark'],
            'No choice, and the default is light' => [1, 'light', null, 'light'],
            'The choice wins' => [1, 'dark', 'light', 'light'],
            'A choice that is not a mode is ignored' => [1, 'light', 'purple', 'light'],
            'Colour modes are off' => [0, 'dark', 'dark', 'light'],
        ];
    }
}
