<?php
require_once '../includes/load.php';

// If already logged in, go back
if (is_logged_in()) { redirect('../index.php'); }

$message = "";
$showForm = true; // Default: Show the form

if (isset($_POST['reset_request_btn'])) {
    $email = clean_input($_POST['email']);

    // Check if email exists
    $check = $con->query("SELECT id FROM users WHERE email = '$email'");
    
    if ($check->num_rows > 0) {
        // 1. Generate Token
        $token = bin2hex(random_bytes(50));
        
        // 2. Set expiration (1 hour)
        $sql = "UPDATE users SET reset_token='$token', reset_expires=DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE email='$email'";
        
        if ($con->query($sql)) {
            // SUCCESS: Generate Link
            $resetLink = URL_ROOT . "/auth/reset_password.php?token=" . $token . "&email=" . $email;
            
            // 3. Create Success Message
            $message = "<div class='simulation-box'>
                            <div class='sim-header'>
                                <i class='fas fa-check-circle'></i> Email Sent (Simulation)
                            </div>
                            <p>We have sent a password reset link to <strong>$email</strong>.</p>
                            <div class='sim-link-wrapper'>
                                <span>Click here to reset:</span>
                                <a href='$resetLink' class='sim-btn'>Reset Password</a>
                            </div>
                            <a href='forgot_password.php' class='sim-retry'>Try a different email</a>
                        </div>";
            
            // 4. IMPORTANT: Hide the form!
            $showForm = false; 
            
        } else {
            $message = "<div class='auth-error-msg'>System error. Try again.</div>";
        }
    } else {
        $message = "<div class='auth-error-msg'>We can't find that email address.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password - StudyMate</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo URL_ROOT; ?>/assets/css/auth.css">
    
    <style>
        .simulation-box {
            background: #e8f5e9;
            border: 1px solid #c8e6c9;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            color: #2e7d32;
            animation: fadeIn 0.5s ease;
        }
        .sim-header {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .sim-link-wrapper {
            margin: 20px 0;
            background: white;
            padding: 15px;
            border-radius: 8px;
            border: 1px dashed #a5d6a7;
        }
        .sim-btn {
            display: inline-block;
            background: #2e7d32;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
            font-weight: bold;
            transition: background 0.2s;
        }
        .sim-btn:hover { background: #1b5e20; }
        .sim-retry {
            font-size: 13px;
            color: #666;
            text-decoration: none;
            display: block;
            margin-top: 15px;
        }
        .sim-retry:hover { text-decoration: underline; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        
        <div class="side-panel">
            <div class="side-content">
                <h1>Don't Worry!</h1>
                <p>It happens to the best of us. Enter your email and we'll help you get back in.</p>
                <a href="auth.php">
                    <button class="ghost-btn">Back to Login</button>
                </a>
            </div>
        </div>

        <div class="form-panel">
            <div class="form-content">
                
                <h2 style="margin-bottom: 20px; color: var(--primary-blue);">Reset Password</h2>

                <?php echo $message; ?>

                <?php if ($showForm): ?>
                    <form action="forgot_password.php" method="POST">
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" placeholder="Enter your email" required>
                        </div>

                        <button type="submit" name="reset_request_btn" class="auth-submit-btn">Send Link</button>
                    </form>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

</body>
</html>