<?php
// --- 1. ADMIN DATA FETCHING ---
$admin_id = $_SESSION['user_id'];
$admin_q = $con->query("SELECT username AS name, email, profile_pic FROM users WHERE id='$admin_id'");
$admin_data = $admin_q->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyMate Admin</title>
    
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- OVERRIDES TO FIX PADDING --- */
        
        .main-header {
            /* Reduce padding: 5px Top/Bottom, 30px Left/Right */
            padding: 5px 25px !important; 
            
            /* Optional: Enforce a specific height to keep it consistent */
            height: 65px !important; 
        }

        /* Fix content spacing since header is fixed */
        .admin-content {
            padding-top: 90px; 
        }
    </style>
</head>
<body>

<header class="main-header" style="position: fixed; top: 0; left: 235px; width: calc(100% - 260px); z-index: 99;">
    
    <div class="time-date">
        <span class="time" id="current-time">00:00</span>
        <span class="date" id="current-date">Loading...</span>
    </div>

    <div class="header-right">
        
        <div class="user-profile-header" style="cursor: pointer;">

            <?php if(!empty($admin_data['profile_pic'])): ?>
                <img src="<?php echo htmlspecialchars($admin_data['profile_pic']); ?>" class="header-avatar" alt="Admin">
            <?php else: ?>
                <div class="header-avatar">
                    <span class="material-icons-outlined">person</span>
                </div>
            <?php endif; ?>

            <span class="header-username">
                <?php echo htmlspecialchars($admin_data['name']); ?>
            </span>
            
        </div>
    </div>
</header>

<script>
    function updateDateTime() {
        const now = new Date();
        
        // Time settings
        const timeOptions = { hour: '2-digit', minute: '2-digit', hour12: true };
        document.getElementById('current-time').textContent = now.toLocaleTimeString([], timeOptions);
        
        // Date settings
        const dateOptions = { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' };
        document.getElementById('current-date').textContent = now.toLocaleDateString('en-GB', dateOptions);
    }
    updateDateTime();
    setInterval(updateDateTime, 1000);
</script>

</body>
</html>