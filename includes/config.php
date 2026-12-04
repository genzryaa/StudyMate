<?php
/*
|--------------------------------------------------------------------------
| Database Configuration
|--------------------------------------------------------------------------
*/
define('DB_HOST', 'localhost');          // Database Host (usually localhost)
define('DB_USER', 'root');               // Database Username (default XAMPP is root)
define('DB_PASS', '');                   // Database Password (default XAMPP is empty)
define('DB_NAME', 'studymate_v1');       // Your Database Name

// Create connection
$con = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Set charset to handle special characters
$con->set_charset("utf8");
?>