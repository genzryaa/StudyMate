<?php
// Get current page name to set 'active' class
$current_page = basename($_SERVER['PHP_SELF']); 
?>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo URL_ROOT; ?>/assets/css/style.css">
        <link rel="stylesheet" href="<?php echo URL_ROOT; ?>/assets/css/chatbot.css">

<aside class="sidebar">
    <div class="sidebar-header">
        <img src="<?php echo URL_ROOT; ?>/assets/img/logo_system.png" alt="StudyMate Logo" class="sidebar-logo">
        <span>StudyMate</span>
    </div>

    <nav class="main-nav">
        <ul>
            <li class="nav-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                <a href="<?php echo URL_ROOT; ?>/index.php">
                    <span class="material-icons-outlined">dashboard</span>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item <?php echo ($current_page == 'calendar.php') ? 'active' : ''; ?>">
                <a href="<?php echo URL_ROOT; ?>/calendar.php">
                    <span class="material-icons-outlined">calendar_today</span>
                    <span>Calendar</span>
                </a>
            </li>

            <?php 
            // Check if we are on any activities page to keep the menu open/active
            $is_activities_active = ($current_page == 'activities.php' || $current_page == 'add_item.php');
            ?>
            <li class="nav-item has-submenu <?php echo $is_activities_active ? 'active open' : ''; ?>" onclick="toggleSubmenu(this)">
                <div class="nav-link-content">
                    <span class="material-icons-outlined">list_alt</span>
                    <span>Activities</span>
                    <span class="material-icons-outlined dropdown-icon">chevron_right</span>
                </div>

                <ul class="submenu">
                    <li class="submenu-item">
                        <a href="<?php echo URL_ROOT; ?>/activities.php?view=tasks">Tasks</a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo URL_ROOT; ?>/activities.php?view=classes">Classes</a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo URL_ROOT; ?>/activities.php?view=exams">Exams</a>
                    </li>
                    <li class="submenu-item">
                        <a href="<?php echo URL_ROOT; ?>/activities.php?view=extra">Extra</a>
                    </li>
                </ul>
            </li>

            <li class="nav-item <?php echo ($current_page == 'timer.php') ? 'active' : ''; ?>">
                <a href="<?php echo URL_ROOT; ?>/timer.php">
                    <span class="material-icons-outlined">timer</span>
                    <span>Focus Timer</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        
        <div class="dark-mode-toggle">
            <span>Dark Mode</span>
            <div class="toggle-switch" onclick="toggleDarkMode()"></div>
        </div>

        <nav class="main-nav">
        <ul>
            <li class="nav-item <?php echo ($current_page == 'blog.php') ? 'active' : ''; ?>">
                <a href="<?php echo URL_ROOT; ?>/blog.php">
                    <span class="material-icons-outlined">article</span>
                    <span>Blogs</span>
                </a>
            </li>

            <li class="nav-item <?php echo ($current_page == 'help.php') ? 'active' : ''; ?>">
                <a href="<?php echo URL_ROOT; ?>/help.php">
                    <span class="material-icons-outlined">help_outline</span>
                    <span>Help Center</span>
                </a>
            </li>

            <li class="nav-item logout-item">
                <a href="<?php echo URL_ROOT; ?>/auth/logout.php">
                    <span class="material-icons-outlined">logout</span>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
        
        <hr class = "divider">
    </div>
</aside>