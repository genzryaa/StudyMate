<?php
require_once '../includes/load.php';

// 1. Check if Link is Valid
if (isset($_GET['token']) && isset($_GET['email'])) {
    $token = clean_input($_GET['token']);
    $email = clean_input($_GET['email']);
    
    // Check database: Does User exist? Is Token correct? Is Token NOT expired?
    $check_sql = "SELECT id FROM users WHERE email='$email' AND reset_token='$token' AND reset_expires > NOW()";
    $result = $con->query($check_sql);

    if ($result->num_rows === 0) {
        die("Invalid or expired link. <a href='forgot_password.php'>Try again</a>");
    }
} else {
    redirect('auth.php');
}

// 2. Handle Form Submission
if (isset($_POST['reset_password_btn'])) {
    $new_pass = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $email_post = clean_input($_POST['email']); // Hidden input

    if ($new_pass === $confirm) {
        // Hash new password
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        
        // Update DB: Set new password AND clear the token so it can't be used again
        $sql = "UPDATE users SET password='$hashed', reset_token=NULL, reset_expires=NULL WHERE email='$email_post'";
        
        if ($con->query($sql)) {
            // Success!
            redirect('auth.php?msg=password_reset');
        } else {
            $error = "Database error.";
        }
    } else {
        $error = "Passwords do not match.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Password - StudyMate</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo URL_ROOT; ?>/assets/css/auth.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        
        <div class="side-panel">
            <div class="side-content">
                <h1>Almost There!</h1>
                <p>Create a new strong password that you won't forget this time.</p>
            </div>
        </div>

        <div class="form-panel">
            <div class="form-content">
                
                <h2 style="margin-bottom: 20px; color: var(--primary-blue);">New Password</h2>

                <?php if(isset($error)): ?>
                    <div class="auth-error-msg"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="reset_password.php?token=<?php echo $token; ?>&email=<?php echo $email; ?>" method="POST">
                    
                    <input type="hidden" name="email" value="<?php echo $email; ?>">

                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="new-pass" placeholder="New Password" required>
                        <i class="fa fa-eye toggle-password" onclick="togglePassword('new-pass', this)"></i>
                    </div>

                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="confirm_password" id="conf-pass" placeholder="Confirm Password" required minlength="8">
                        <i class="fa fa-eye toggle-password" onclick="togglePassword('conf-pass', this)"></i>
                    </div>

                    <button type="submit" name="reset_password_btn" class="auth-submit-btn">Reset Password</button>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="<?php echo URL_ROOT; ?>/assets/js/auth.js"></script>
</body>
</html>