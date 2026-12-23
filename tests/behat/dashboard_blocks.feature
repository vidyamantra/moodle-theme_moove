@theme @theme_moove @javascript
Feature: Dashboard blocks are not duplicated
  In order to avoid rendering the core content region twice on the Dashboard
  As an admin
  I need the standard timeline block to appear exactly once

  Scenario: The timeline block appears exactly once on the Dashboard
    Given the following config values are set as admin:
      | theme | moove |
    And I log in as "admin"
    When I follow "Dashboard"
    Then "//section[@data-block='timeline'][count(//section[@data-block='timeline'])=1]" "xpath_element" should exist
