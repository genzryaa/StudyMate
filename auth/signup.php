<?php
require_once '../includes/load.php';

if (isset($_POST['signup_btn'])) {
    $username = clean_input($_POST['username']);
    $email    = clean_input($_POST['email']);
    
    // Do not clean password (we need special characters)
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // 1. Check Password Length (NEW)
    if (strlen($password) < 8) {
        // Redirect if password is too short
        redirect('auth.php?error=pass_short&action=signup');
    }

    // 2. Check Password Match
    if ($password !== $confirm) {
        redirect('auth.php?error=p_mismatch&action=signup');
    }

    // 3. Check Duplicate Email
    $check = $con->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        redirect('auth.php?error=email_taken&action=signup');
    }

    // 4. Create Account
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    // Added user_level and status defaults if your DB requires them
    $sql = "INSERT INTO users (username, email, password, created_at) VALUES ('$username', '$email', '$hashed', NOW())";

    if ($con->query($sql)) {
        // Success! Log in automatically and go to index
        $_SESSION['user_id'] = $con->insert_id;
        $_SESSION['user_name'] = $username;
        redirect('../index.php');
    } else {
        redirect('auth.php?error=system_error&action=signup');
    }
}
?>