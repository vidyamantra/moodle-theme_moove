@theme @theme_moove @accessibility
Feature: The bar at the bottom of the page follows the colour mode in Moove
  In order to read the text and use the buttons in the bar
  As a teacher
  I need the bar to have enough contrast in light and dark mode

  Background:
    Given the following config values are set as admin:
      | theme             | moove |             |
      | enablecolourmodes | 1     | theme_boost |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher1 | Teacher   | 1        | teacher1@example.com |
    And the following "courses" exist:
      | fullname | shortname | format |
      | Course 1 | C1        | topics |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |

  @javascript
  Scenario Outline: The bar with the bulk actions is readable in <mode> mode
    Given the following "user preferences" exist:
      | user     | preference             | value  |
      | teacher1 | theme_boost_colourmode | <mode> |
    And I log in as "teacher1"
    And I am on "Course 1" course homepage with editing mode on
    When I click on "Bulk actions" "button"
    Then the "data-bs-theme" attribute of "html" "css_element" should contain "<mode>"
    And the "#sticky-footer" "css_element" should meet accessibility standards

    Examples:
      | mode  |
      | light |
      | dark  |
