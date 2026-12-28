@theme @theme_moove @javascript
Feature: Read the course title on small screens
  In order to see which course I am in
  As a signed-in user on a small screen
  I need the course index button not to cover the course title

  Scenario Outline: The course index button doesn't cover the course title at <viewport>
    Given the following config values are set as admin:
      | theme | moove |
    And the following "courses" exist:
      | fullname | shortname | format |
      | C        | C1        | topics |
    And I log in as "admin"
    And I change the viewport size to "<viewport>" without runtime scaling
    And I am on "C1" course homepage
    Then ".drawer-left-toggle button" "css_element" should be visible
    # This title is narrower than the button, so the click fails if the button covers it.
    And I click on ".page-header-headings h1" "css_element"

    # Moodle may add the width of a scrollbar, so these sizes stay clear of the breakpoint at 768px.
    Examples:
      | viewport |
      | 390x800  |
      | 740x800  |
      | 800x800  |
