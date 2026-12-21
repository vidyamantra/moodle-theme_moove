@theme @theme_moove @javascript
Feature: Close the drawers on small screens
  In order to return to the page on a small screen
  As a signed-in user
  I need the fixed navbar not to cover the close button of a drawer

  Background:
    Given the following config values are set as admin:
      | theme | moove |
    And the following "courses" exist:
      | fullname | shortname | format |
      | Course 1 | C1        | topics |
    And the following "activities" exist:
      | activity | course | idnumber | name       |
      | forum    | C1     | forum1   | Test forum |
    And I log in as "admin"

  Scenario Outline: The course index and the main menu can be closed at <viewport>
    Given I change the viewport size to "<viewport>" without runtime scaling
    And I am on "Course 1" course homepage
    When I click on ".drawer-left-toggle button" "css_element"
    And I wait "1" seconds
    Then "#theme_boost-drawers-courseindex" "css_element" should be visible
    # The click fails if the navbar covers the button.
    When I click on "#theme_boost-drawers-courseindex [data-action='closedrawer']" "css_element"
    And I wait "1" seconds
    Then "#theme_boost-drawers-courseindex" "css_element" should not be visible
    When I click on ".navbar-toggler" "css_element"
    And I wait "1" seconds
    Then "#theme_boost-drawers-primary" "css_element" should be visible
    When I click on "#theme_boost-drawers-primary [data-action='closedrawer']" "css_element"
    And I wait "1" seconds
    Then "#theme_boost-drawers-primary" "css_element" should not be visible

    Examples:
      | viewport |
      | 390x800  |
      | 767x800  |
      | 768x800  |
