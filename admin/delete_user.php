<?php
require_once '../includes/load.php';
require_admin(); // Security Check

if(isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // Prevent deleting yourself (Current logged in Admin)
    if($user_id == $_SESSION['user_id']) {
        die("<script>alert('You cannot delete your own admin account.'); window.location='admin_index.php';</script>");
    }

    // 1. Delete user's associated data first (to avoid foreign key errors)
    // We check if tables exist before deleting to be safe, but direct queries are fine if tables exist.
    $con->query("DELETE FROM tasks WHERE user_id='$user_id'");
    $con->query("DELETE FROM classes WHERE user_id='$user_id'");
    $con->query("DELETE FROM exams WHERE user_id='$user_id'");
    $con->query("DELETE FROM extra_activities WHERE user_id='$user_id'");
    
    // 2. Delete the user record
    $sql = "DELETE FROM users WHERE id='$user_id'";
    
    if($con->query($sql)) {
        // Success: Redirect back to dashboard
        header("Location: admin_index.php?msg=deleted");
    } else {
        echo "Error deleting user: " . $con->error;
    }
} else {
    // If someone tries to visit this page without an ID
    header("Location: admin_index.php");
}
?>