<link rel="stylesheet" href="../assets/css/style.css">

<div class="sidebar">
    <div class="sidebar-header">
        <img src="<?php echo URL_ROOT; ?>/assets/img/logo_system.png" alt="StudyMate Logo" class="sidebar-logo">
        <span>StudyMate</span>
    </div>

    <ul class="nav-links">
        <li class="nav-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
            <a href="admin_index.php" class="nav-link">
                <span class="material-icons-outlined">dashboard</span>
                <span class="text">Dashboard</span>
            </a>
        </li>

        <li class="nav-item <?php echo ($current_page == 'user.php') ? 'active' : ''; ?>">
            <a href="admin_user.php" class="nav-link">
                <span class="material-icons-outlined">manage_accounts</span>
                <span class="text">User Management</span>
            </a>
        </li>

        <li class="nav-item <?php echo ($current_page == 'blog.php') ? 'active' : ''; ?>">
            <a href="admin_blog.php" class="nav-link">
                <span class="material-icons-outlined">article</span>
                <span class="text">Blog Management</span>
            </a>
        </li>

        <li class="nav-item <?php echo ($current_page == 'help.php') ? 'active' : ''; ?>">
            <a href="admin_help.php" class="nav-link">
                <span class="material-icons-outlined">support_agent</span>
                <span class="text"> Support Tickets</span>
    </ul>

    <div class="sidebar-footer" style="margin-top: auto;">
        <nav class="main-nav">
            <ul>
                <li class="nav-item logout-item">
                    <a href="../auth/logout.php" onclick="return confirm('Logout of Admin?')">
                        <span class="material-icons-outlined">logout</span>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
        <hr class="divider">
    </div>
</div>