<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : "Student Planner - Organize Your Academic Life"; ?></title>
    <meta name="description" content="<?php echo isset($meta_desc) ? htmlspecialchars($meta_desc) : "Manage your tasks, exams, classes, and activities in one place with our smart student planner."; ?>">
    
    <link rel="icon" type="image/x-icon" href="<?php echo URL_ROOT; ?>/assets/img/favicon.ico">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo URL_ROOT; ?>/assets/css/style.css">
</head>
<body>

<header class="main-header">
    <div class="time-date">
        <span class="time" id="current-time">00:00</span>
        <span class="date" id="current-date">Loading...</span>
    </div>

    <div class="header-right">
        <?php if(isset($_SESSION['user_id'])): ?>
            
            <div class="user-profile-header">

                <a href="<?php echo URL_ROOT; ?>/settings.php" class="settings-btn" title="settings">
                    <span class="material-icons-outlined">settings</span>
                </a>

                <a href="<?php echo URL_ROOT; ?>/profile.php">
                    <?php if(!empty($_SESSION['profile_image']) && $_SESSION['profile_image'] != 'default.png'): ?>
                        <img src="<?php echo URL_ROOT . '/uploads/users/' . $_SESSION['profile_image']; ?>" class="header-user" alt="Profile of <?php echo htmlspecialchars($_SESSION['user_name']); ?>">
                    <?php else: ?>
                        <div class="header-user">
                            <span class="material-icons-outlined">person</span>
                        </div>
                    <?php endif; ?>
                </a>

                <span class="header-username">
                    <?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Mate'; ?>
                </span>

            </div>

        <?php else: ?>
            <a href="<?php echo URL_ROOT; ?>/auth/auth.php" class="login-link">Login</a>
        <?php endif; ?>
    </div>
</header>