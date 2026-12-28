@theme @theme_moove @javascript
Feature: The course index leaves the hosting link accessible
  As a course user
  I want to follow the hosting link below the footer without closing the course index

  Scenario Outline: Follow the hosting link with the course index open at <viewport>
    Given the following config values are set as admin:
      | theme                | moove                                                                             |
      | additionalhtmlfooter | <div><a title="Moodle Hosting" href="#page-footer">Moodle Hosting by MooDIY</a></div> |
    And the following "course" exists:
      | fullname     | Course 1 |
      | shortname    | C1       |
      | numsections  | 8        |
      | initsections | 1        |
    And I change the viewport size to "<viewport>" without runtime scaling
    And I am on the "C1" "Course" page logged in as "admin"
    And "#theme_boost-drawers-courseindex.show" "css_element" should be visible
    # A browser click fails if the fixed drawer intercepts the link.
    When I click on "Moodle Hosting by MooDIY" "link"
    Then "#theme_boost-drawers-courseindex.show" "css_element" should be visible
    And "#page-footer" "css_element" should be visible

    Examples:
      | viewport |
      | 1106x800 |
      | 1440x900 |
