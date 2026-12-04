<?php
require_once '../google-lib/vendor/autoload.php';
require_once '../includes/load.php';   // Load Database connection

// --- CONFIGURATION ---
$clientID = '964695675896-6a712s6u9pi1o1if3unuijij8mr7n3er.apps.googleusercontent.com';
$clientSecret = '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';        
$redirectUri = 'http://localhost/studymate/auth/google_auth.php'; // Ensure this matches Google Console

// --- SETUP CLIENT ---
$client = new Google_Client();
$client->setClientId($clientID);
$client->setClientSecret($clientSecret);
$client->setRedirectUri($redirectUri);
$client->addScope("email");
$client->addScope("profile");

// --- STEP 2: HANDLE CALLBACK ---
if (isset($_GET['code'])) {
    
    // 1. Get Token
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    
    // Safety check: redirect to login if token is invalid (e.g. page refresh)
    if(isset($token['error'])){
        header("Location: auth.php?error=google_session_expired");
        exit();
    }

    $client->setAccessToken($token['access_token']);

    // 2. Get User Profile Info
    $google_oauth = new Google_Service_Oauth2($client);
    $google_account_info = $google_oauth->userinfo->get();
    
    $g_email = $google_account_info->email;
    $g_name  = $google_account_info->name;
    $g_id    = $google_account_info->id;
    
    // UPDATED: We define the default image here.
    // We ignore the Google picture URL ($google_account_info->picture) to ensure consistency.
    $default_image = 'default.png';

    // 3. CHECK DATABASE
    // Check if user exists with this Google ID
    $sql = "SELECT * FROM users WHERE google_id='$g_id'";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        // A. USER EXISTS -> LOGIN
        $user = $result->fetch_assoc();
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['username'];
        $_SESSION['profile_image'] = $user['profile_image']; // Load image from DB
        
        redirect('../index.php');
        
    } else {
        // B. USER DOES NOT EXIST -> CHECK EMAIL
        // Maybe they registered normally with email before?
        $sql_email = "SELECT * FROM users WHERE email='$g_email'";
        $res_email = $con->query($sql_email);

        if($res_email->num_rows > 0) {
            // User exists via email, LINK Google ID to them
            $user = $res_email->fetch_assoc();
            $uid = $user['id'];
            
            // UPDATE: Only link the ID. Do NOT overwrite their image with Google's image.
            $con->query("UPDATE users SET google_id='$g_id' WHERE id='$uid'");
            
            $_SESSION['user_id'] = $uid;
            $_SESSION['user_name'] = $user['username'];
            $_SESSION['profile_image'] = $user['profile_image']; // Keep existing image
            
            redirect('../index.php');
            
        } else {
            // C. BRAND NEW USER -> CREATE ACCOUNT
            
            // 1. Create a secure random password
            $random_pass = password_hash(uniqid(rand(), true), PASSWORD_DEFAULT);
            
            // 2. Prepare SQL
            // We insert $default_image ('default.png')
            $stmt = $con->prepare("INSERT INTO users (google_id, username, email, password, profile_image, created_at) VALUES (?, ?, ?, ?, ?, NOW())");  
            
            if ($stmt) {
                // 3. Bind Parameters
                // Note: We use $default_image here, NOT $g_pic
                $stmt->bind_param("sssss", $g_id, $g_name, $g_email, $random_pass, $default_image);
                
                if($stmt->execute()) {
                    $_SESSION['user_id'] = $stmt->insert_id;
                    $_SESSION['user_name'] = $g_name;
                    $_SESSION['profile_image'] = $default_image; // Set session to default.png
                    
                    redirect('../index.php');
                } else {
                    die("Error creating account: " . $stmt->error);
                }
                $stmt->close();
            } else {
                die("Database Prepare Error: " . $con->error);
            }
        }
    }

} else {
    // --- STEP 1: REDIRECT TO GOOGLE ---
    // If no code, user clicked the button. Send them to Google.
    header("Location: " . $client->createAuthUrl());
    exit();
}
?>