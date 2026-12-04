// Function to toggle password visibility
function togglePassword(inputId, icon) {
    const input = document.getElementById(inputId);
    
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const loginTab = document.getElementById('login-tab');
    const signupTab = document.getElementById('signup-tab');
    const loginForm = document.getElementById('login-form');
    const signupForm = document.getElementById('signup-form');
    const sideTitle = document.getElementById('side-title');
    const sideDesc = document.getElementById('side-desc');

    // Switch to Sign Up
    signupTab.addEventListener('click', function() {
        loginTab.classList.remove('active');
        signupTab.classList.add('active');
        
        loginForm.classList.remove('active');
        signupForm.classList.add('active');

        sideTitle.textContent = "Welcome to StudyMate!";
        sideDesc.textContent = "one login closer to getting things done";
    });

    // Switch to Log In
    loginTab.addEventListener('click', function() {
        signupTab.classList.remove('active');
        loginTab.classList.add('active');
        
        signupForm.classList.remove('active');
        loginForm.classList.add('active');

        sideTitle.textContent = "Welcome Back, Mate!";
        sideDesc.textContent = "Focus starts here.";
    });
});