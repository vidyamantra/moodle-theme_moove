@theme @theme_moove @javascript
Feature: Access primary navigation at tablet widths
  In order to navigate the site when the desktop menu is hidden
  As a signed-in user
  I need the navigation toggle to remain visible below the large breakpoint

  Scenario: The drawer is available at tablet widths and the menu at desktop widths
    Given the following config values are set as admin:
      | theme | moove |
    And I log in as "admin"
    And "nav.navbar > .navbar-toggler" "css_element" should exist
    When I change the viewport size to "900x800" without runtime scaling
    Then ".navbar-toggler" "css_element" should be visible
    And ".navbar-toggler .visually-hidden" "css_element" should exist
    And ".primary-navigation" "css_element" should not be visible
    When I change the viewport size to "1100x800" without runtime scaling
    Then ".navbar-toggler" "css_element" should not be visible
    And ".primary-navigation" "css_element" should be visible
