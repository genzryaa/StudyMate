<?php
// 1. Define Global Paths
// This helps fix the "broken links" issue when moving between folders
define("URL_ROOT", "http://localhost/StudyMate"); // Change if your folder name is different
define("DS", DIRECTORY_SEPARATOR);
define("SITE_ROOT", realpath(dirname(__FILE__) . DS . ".." . DS));

// 2. Load Core Files
require_once(SITE_ROOT . DS . 'includes' . DS . 'config.php');
require_once(SITE_ROOT . DS . 'includes' . DS . 'sessions.php');
require_once(SITE_ROOT . DS . 'includes' . DS . 'functions.php');

?>