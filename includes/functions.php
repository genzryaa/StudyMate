<?php
/*
|--------------------------------------------------------------------------
| Redirect Helper
|--------------------------------------------------------------------------
*/
function redirect($url, $permanent = false) {
    header('Location: ' . $url, true, $permanent ? 301 : 302);
    exit();
}

/*
|--------------------------------------------------------------------------
| Input Sanitization (Security)
|--------------------------------------------------------------------------
| Prevents SQL Injection and XSS attacks
*/
function clean_input($data) {
    global $con; // Use the connection from config.php
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($con, $data);
}

/*
|--------------------------------------------------------------------------
| Check if User is Logged In
|--------------------------------------------------------------------------
*/
// 1. Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// 2. Function to get current user role
function get_role() {
    global $con;
    if(!is_logged_in()) return false;
    
    $id = $_SESSION['user_id'];
    $res = $con->query("SELECT role FROM users WHERE id='$id'");
    if($res && $res->num_rows > 0) {
        return $res->fetch_assoc()['role'];
    }
    return false;
}

// 3. STRICT ADMIN CHECK (Put this on Admin pages)
// If a Student tries to visit, kick them to Student Dashboard
function require_admin() {
    if (!is_logged_in()) {
        redirect("../auth/auth.php");
    }
    
    $role = get_role();
    if ($role !== 'admin') {
        // User trying to access Admin page -> Send to User Dashboard
        redirect("../index.php"); 
    }
}

// 4. STRICT USER CHECK (Put this on Student pages)
// If an Admin tries to visit, kick them to Admin Dashboard
function require_user() {
    if (!is_logged_in()) {
        redirect("auth/auth.php");
    }
    
    $role = get_role();
    if ($role === 'admin') {
        // Admin trying to access User page -> Send to Admin Dashboard
        redirect("admin/index.php"); 
    }
}

// 5. GUEST CHECK (Put this on auth.php / login pages)
// If a user is ALREADY logged in, send them to the correct dashboard immediately.
function redirect_if_logged_in() {
    if (is_logged_in()) {
        $role = get_role();
        if ($role === 'admin') {
            redirect("../admin/index.php");
        } else {
            redirect("../index.php");
        }
    }
}
?>