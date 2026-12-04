<?php
require_once '../includes/load.php';

// 1. Check if the button was clicked
if (isset($_POST['login_btn'])) {
    
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];

    // 2. Check database for email
    $sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = $con->query($sql);

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // 3. Verify Password
        if (password_verify($password, $user['password'])) {

            // Success: Create Session Variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['username'];
            $_SESSION['profile_image'] = $user['profile_image'];
            $_SESSION['user_level'] = $user['user_level']; 

            // --- NEW CODE START: Admin Redirect Logic ---
            
            // Check if the user's role is 'admin'. 
            // Note: Ensure your database column is named 'role' and the value is 'admin'. 
            // If you use numbers (like 1 for admin), change to: if ($user['user_level'] == 1)
            if ($user['role'] === 'admin') {
                
                // IMPORTANT: You must set this because admin_auth.php checks for it!
                $_SESSION['admin_login'] = true; 
                
                // Redirect to the Admin Dashboard
                redirect('../admin/admin_index.php');
                
            } else {
                // Redirect standard users to the main page
                redirect('../index.php');
            }
            // --- NEW CODE END ---

        } else {
            // Fail: Wrong Password
            redirect('auth.php?error=login_failed');
        }
    } else {
        // Fail: User not found
        redirect('auth.php?error=login_failed');
    }
} else {
    // If user accesses this page directly without submitting form
    redirect('auth.php');
}
?>