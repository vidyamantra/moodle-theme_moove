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
set_config('theme', 'moove');
set_config('enablemyhome', 1);
set_config('forcelogin', 0);
set_config('defaulthomepage', HOMEPAGE_SITE);
set_config('defaultcolourmode', 'auto', 'theme_moove');
set_config('enablecolourmodes', 0, 'theme_moove');
$fixture = [
    'theme' => get_config('theme_moove', 'version'), 'release' => $CFG->release,
    'defaultmode' => get_config('theme_moove', 'defaultcolourmode'),
    'enabled' => get_config('theme_moove', 'enablecolourmodes'),
];
file_put_contents($root . '/pictures/fixture.json', json_encode($fixture));
