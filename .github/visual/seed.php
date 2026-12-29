<?php
define('CLI_SCRIPT', true);
$root = getcwd();
require $root . '/site/config.php';
require_once $CFG->dirroot . '/course/lib.php';
if ($CFG->wwwroot !== 'http://127.0.0.1:8181' || $CFG->dbhost !== '127.0.0.1'
        || $CFG->dbname !== 'visual' || $DB->count_records('course') !== 1
        || get_config('theme_moove', 'version') != 2026101208) {
    throw new Exception('Expected a new local visual fixture');
}
$admin = get_admin();
\core\session\manager::set_user($admin);
set_config('theme', 'moove');
set_config('enablecolourmodes', 1, 'theme_moove');
set_config('defaultcolourmode', 'dark', 'theme_moove');
$course = create_course((object)[
    'category' => core_course_category::get_default()->id,
    'shortname' => 'Topics',
    'fullname' => 'Theme check topics',
    'format' => 'topics',
    'numsections' => 3,
]);
$pages = [];
foreach ([1, 2, 3] as $i) {
    $activity = create_module((object)[
        'course' => $course->id, 'section' => 0, 'visible' => 1,
        'name' => "Sample page $i", 'modulename' => 'page',
        'introeditor' => ['text' => '', 'format' => FORMAT_HTML, 'itemid' => 0],
        'content' => '<p>Sample content</p>', 'contentformat' => FORMAT_HTML,
        'display' => 0, 'printintro' => 0, 'printlastmodified' => 0,
    ]);
    $pages[] = $activity->coursemodule;
}
$fixture = [
    'course' => $course->id, 'activity' => $pages[1],
    'theme' => get_config('theme_moove', 'version'), 'release' => $CFG->release,
    'defaultmode' => get_config('theme_moove', 'defaultcolourmode'),
    'choice' => get_user_preferences('theme_moove_colourmode', null, $admin->id),
];
file_put_contents($root . '/pictures/fixture.json', json_encode($fixture));
