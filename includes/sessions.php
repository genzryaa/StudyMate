<?php
session_start();

/*
|--------------------------------------------------------------------------
| Session Function
|--------------------------------------------------------------------------
| This function sets messages to display to the user (e.g., "Login Failed")
*/
function msg($title, $text, $type = "success") {
    $_SESSION['msg_title'] = $title;
    $_SESSION['msg_text'] = $text;
    $_SESSION['msg_type'] = $type; // Types: success, warning, error, info
}

/*
|--------------------------------------------------------------------------
| Display Message Function
|--------------------------------------------------------------------------
| Call this function in your HTML to show the alert if it exists
*/
function display_msg() {
    if (isset($_SESSION['msg_title'])) {
        // You can style this div in your CSS later
        echo '<div class="alert ' . $_SESSION['msg_type'] . '">';
        echo '<strong>' . $_SESSION['msg_title'] . '</strong> ' . $_SESSION['msg_text'];
        echo '</div>';

        // Clear message after showing it
        unset($_SESSION['msg_title']);
        unset($_SESSION['msg_text']);
        unset($_SESSION['msg_type']);
    }
}
?>