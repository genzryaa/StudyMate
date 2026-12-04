<?php
require_once '../includes/load.php';

redirect_if_logged_in();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyMate | Login & Sign Up</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo URL_ROOT; ?>/assets/css/auth.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="auth-container">
    <div class="auth-card" id="auth-card">
        
        <div class="side-panel">
            <div class="side-content">
                <img src="<?php echo URL_ROOT; ?>/assets/img/logo_system.png" alt="Logo" class="auth-logo">
                <h1 id="side-title">Welcome Back, Mate!</h1>
                <p id="side-desc">Focus starts here.</p>
            </div>
        </div>

        <div class="form-panel">
            <div class="form-content">
                
                <div class="auth-tabs">
                    <button id="login-tab" class="auth-tab-btn active">Log In</button>
                    <button id="signup-tab" class="auth-tab-btn">Sign Up</button>
                </div>

                <form action="login.php" method="POST" id="login-form" class="auth-form-content active">
                    
                    <?php if (isset($_GET['error']) && $_GET['error'] == 'login_failed'): ?>
                        <div class="auth-error-msg">
                            <i class="fa fa-exclamation-circle"></i> Invalid email or password.
                        </div>
                    <?php endif; ?>

                    <div class="input-group">
                        <i class="fa fa-envelope"></i>
                        <input type="email" name="email" placeholder="Email" required>
                    </div>
                    
                    <div class="input-group">
                        <i class="fa fa-lock"></i>
                        <input type="password" name="password" id="login-pass" placeholder="Password" required>
                        <i class="fa fa-eye toggle-password" onclick="togglePassword('login-pass', this)"></i>
                    </div>

                    <div class="form-options">
                        <div class="form-options">
                            <a href="forgot_password.php" class="forgot-password">Forgot Password?</a>
                        </div>
                    </div>
                    
                    <button type="submit" name="login_btn" class="auth-submit-btn">Log In</button>
                    
                    <p class="separator"><span>OR</span></p>
                    <a href="google_auth.php">
                        <button type="button" class="social-login-btn google-btn">
                            <img src="<?php echo URL_ROOT; ?>/assets/img/google.png" alt="Google">Login with Google</button>
                    </a>
                    
                </form>

                <form action="signup.php" method="POST" id="signup-form" class="auth-form-content">
                    
                    <?php if (isset($_GET['error'])): ?>
                        <?php if ($_GET['error'] == 'p_mismatch'): ?>
                            <div class="auth-error-msg"><i class="fa fa-times-circle"></i> Passwords do not match!</div>
                        <?php elseif ($_GET['error'] == 'pass_short'): ?>
                            <div class="auth-error-msg"><i class="fa fa-times-circle"></i> Password must be at least 8 characters!</div>
                        <?php elseif ($_GET['error'] == 'email_taken'): ?>
                            <div class="auth-error-msg"><i class="fa fa-times-circle"></i> This email is already registered!</div>
                        <?php elseif ($_GET['error'] == 'system_error'): ?>
                            <div class="auth-error-msg"><i class="fa fa-times-circle"></i> System error. Try again.</div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <div class="input-group">
                        <i class="fa fa-user"></i>
                        <input type="text" name="username" placeholder="Username" required>
                    </div>
                    <div class="input-group">
                        <i class="fa fa-envelope"></i>
                        <input type="email" name="email" placeholder="Email" required>
                    </div>
                    
                    <div class="input-group">
                        <i class="fa fa-lock"></i>
                        <input type="password" name="password" id="reg-pass" placeholder="Password" required minlength="8">
                        <i class="fa fa-eye toggle-password" onclick="togglePassword('reg-pass', this)"></i>
                    </div>
                    <small class="auth-helper-text">Must be at least 8 characters long.</small>

                    <div class="input-group">
                        <i class="fa fa-lock"></i>
                        <input type="password" name="confirm_password" id="reg-confirm" placeholder="Confirm Password" required minlength="8">
                        <i class="fa fa-eye toggle-password" onclick="togglePassword('reg-confirm', this)"></i>
                    </div>
                    
                    <button type="submit" name="signup_btn" class="auth-submit-btn">Create Account</button>
                    
                    <p class="separator"><span>OR</span></p>
                    <a href="google_auth.php">
                        <button type="button" class="social-login-btn google-btn">
                            <img src="<?php echo URL_ROOT; ?>/assets/img/google.png" alt="Google">Login with Google</button>
                    </a>
                    <p class="privacy-note">
                        By signing up, you agree to our 
                        <a href="#">Terms and Conditions</a>.
                    </p>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="<?php echo URL_ROOT; ?>/assets/js/auth.js"></script>

<?php
// If the URL has an error related to signup, trigger the signup tab click
if (isset($_GET['action']) && $_GET['action'] == 'signup') {
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('signup-tab').click();
        });
    </script>";
}
?>



</body>
</html>