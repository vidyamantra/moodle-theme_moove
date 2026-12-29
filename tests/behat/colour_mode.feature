@theme @theme_moove @accessibility
Feature: Light and dark colour modes in Moove
  In order to read the site comfortably
  As a user
  I need my colour mode to stay, and the text to be readable in it

  Background:
    Given the following config values are set as admin:
      | theme             | moove |             |
      | enablecolourmodes | 1     | theme_moove |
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
  Scenario: The chosen mode stays on the next page and after logging out
    Given I log in as "teacher1"
    And the "data-bs-theme" attribute of "html" "css_element" should contain "light"
    When I click on "Colour mode: Light" "button"
    And I click on "Dark" "button" in the "#colourmode-action-menu" "css_element"
    And I am on "Course 1" course homepage
    Then the "data-bs-theme" attribute of "html" "css_element" should contain "dark"
    And "Colour mode: Dark" "button" should exist
    And I log out
    And the "data-bs-theme" attribute of "html" "css_element" should contain "dark"

  @javascript
  Scenario Outline: The bar with the bulk actions is readable in <mode> mode
    Given the following "user preferences" exist:
      | user     | preference             | value  |
      | teacher1 | theme_moove_colourmode | <mode> |
    And I log in as "teacher1"
    And I am on "Course 1" course homepage with editing mode on
    When I click on "Bulk actions" "button"
    Then the "data-bs-theme" attribute of "html" "css_element" should contain "<mode>"
    And the "#sticky-footer" "css_element" should meet accessibility standards

    Examples:
      | mode  |
      | light |
      | dark  |

  @javascript
  Scenario Outline: The question mark opens a readable footer in <mode> mode
    Given the following "user preferences" exist:
      | user     | preference             | value  |
      | teacher1 | theme_moove_colourmode | <mode> |
    And I log in as "teacher1"
    And I am on "Course 1" course homepage
    When I click on ".btn-footer-popover" "css_element"
    Then the "data-bs-theme" attribute of "html" "css_element" should contain "<mode>"
    And ".popover.footer .footer-section" "css_element" should be visible
    And the ".popover.footer" "css_element" should meet accessibility standards

    Examples:
      | mode  |
      | light |
      | dark  |
