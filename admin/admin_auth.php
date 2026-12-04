<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: admin_index.php");
    exit();
}
?>

