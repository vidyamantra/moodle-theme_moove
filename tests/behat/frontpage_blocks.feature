@theme @theme_moove @javascript
Feature: Site home displays the blocks of the content region
  In order to see the blocks added above the site home content
  As a signed-in user
  I need each block of the content region to appear exactly once

  Scenario: A content region block appears exactly once on the site home
    Given the following config values are set as admin:
      | theme        | moove |
      | enablemyhome | 1     |
    And the following "blocks" exist:
      | blockname    | contextlevel | reference | pagetypepattern | defaultregion |
      | online_users | System       | 1         | site-index      | content       |
    And I log in as "admin"
    When I am on site homepage
    Then "body#page-site-index" "css_element" should exist
    And "//section[@data-block='online_users'][count(//section[@data-block='online_users'])=1]" "xpath_element" should exist
