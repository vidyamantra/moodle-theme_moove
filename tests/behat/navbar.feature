@theme @theme_moove @javascript
Feature: Access primary navigation at tablet widths
  In order to navigate the site when the desktop menu is hidden
  As a signed-in user
  I need the navigation toggle to remain visible below the large breakpoint

  Scenario: Navigation switches between the drawer and desktop menu at 992 pixels
    Given the following config values are set as admin:
      | theme | moove |
    And I log in as "admin"
    And "nav.navbar > .navbar-toggler" "css_element" should exist
    When I change the viewport size to "991x800" without runtime scaling
    Then ".navbar-toggler" "css_element" should be visible
    And ".primary-navigation" "css_element" should not be visible
    When I change the viewport size to "992x800" without runtime scaling
    Then ".navbar-toggler" "css_element" should not be visible
    And ".primary-navigation" "css_element" should be visible
