<?php
$page_title = 'Admin Dashboard';
require_once '../includes/load.php';
require_admin(); 

// --- 1. FETCH BASIC COUNTS ---
$total_users = $con->query("SELECT COUNT(*) as total FROM users WHERE role='user'")->fetch_assoc()['total'];
$total_tasks = $con->query("SELECT COUNT(*) as total FROM tasks")->fetch_assoc()['total'];
$total_completed = $con->query("SELECT COUNT(*) as total FROM tasks WHERE status='completed'")->fetch_assoc()['total'];

// --- 2. NEW USERS TODAY ---
$new_users_today = 0;
try {
    $res = $con->query("SELECT COUNT(*) as total FROM users WHERE DATE(created_at) = CURDATE()");
    if($res) $new_users_today = $res->fetch_assoc()['total'];
} catch (Exception $e) {
    $new_users_today = 0;
}

// --- 3. COMPLETION RATE ---
$completion_rate = $total_tasks > 0 ? round(($total_completed / $total_tasks) * 100, 1) : 0;

// --- 4. FETCH WIDGET DATA ---
try {
    $recent_users = $con->query("SELECT id, username AS name, email, created_at, profile_image FROM users WHERE role='user' ORDER BY created_at DESC LIMIT 5");
    $recent_tickets = $con->query("SELECT id, subject, status, created_at FROM support_tickets ORDER BY created_at DESC LIMIT 3");
    $recent_blogs = $con->query("SELECT id, title, created_at, image FROM blog_posts ORDER BY created_at DESC LIMIT 3");
} catch (Exception $e) {
    // Fallback if date column is missing
    $recent_users = $con->query("SELECT id, username AS name, email, profile_image FROM users WHERE role='user' ORDER BY id DESC LIMIT 5");
    $recent_tickets = $con->query("SELECT id, subject, status FROM support_tickets ORDER BY id DESC LIMIT 3");
    $recent_blogs = $con->query("SELECT id, title, image FROM blog_posts ORDER BY id DESC LIMIT 3");
}

// --- 5. FETCH COUNTS FOR CHART ---
$count_exams      = $con->query("SELECT COUNT(*) as total FROM exams")->fetch_assoc()['total'];
$count_classes    = $con->query("SELECT COUNT(*) as total FROM classes")->fetch_assoc()['total'];
$count_activities = $con->query("SELECT COUNT(*) as total FROM extra_activities")->fetch_assoc()['total'];

include_once 'layouts/sidebar.php'; 
include_once 'layouts/header.php';
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

<style>
    /* --- DASHBOARD RESET & TYPOGRAPHY --- */
    body { 
        background-color: #e5f1ff; 
        font-family: 'Poppins', sans-serif; 
        color: #1f2937; 
        font-size: 14px; /* Body Text */
        font-weight: 400; /* Regular */
    }

    .admin-content { padding: 90px 30px 30px 30px; }

    /* HEADER */
    .dashboard-header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 25px; 
        position: relative; 
        z-index: 5; 
    }
    
    /* Heading 1 (H1) - Bold 24px */
    .welcome-text h1 { 
        font-family: 'Poppins', sans-serif;
        font-size: 24px; 
        font-weight: 700; 
        margin: 0; 
        color: #111; 
    }
    
    /* Body Text - Regular 14px */
    .welcome-text p { 
        font-family: 'Poppins', sans-serif;
        font-size: 14px; 
        font-weight: 400;
        color: #6b7280; 
        margin: 5px 0 0; 
    }
    
    /* Button Text - Medium 14px */
    .header-actions .btn-dark { 
        background: #0D3B66; 
        color: white; 
        padding: 10px 20px; 
        border-radius: 8px; 
        text-decoration: none; 
        font-family: 'Poppins', sans-serif;
        font-size: 14px; 
        font-weight: 500; /* Medium */
        display: inline-flex; 
        align-items: center; 
        gap: 8px; 
        transition: background 0.2s;
        cursor: pointer;
        position: relative;
        z-index: 10; 
    }
    .header-actions .btn-dark:hover { background: #374151; }

    /* --- COMPACT CARD STYLES --- */
    .stats-grid { 
        display: grid; 
        grid-template-columns: repeat(4, 1fr); 
        gap: 20px; 
    }
    
    .stat-card { 
        padding: 20px 24px;
        border-radius: 16px; 
        display: flex; 
        flex-direction: column; 
        justify-content: center; 
        min-height: 100px;
    }
    
    /* Pastel Colors */
    .card-orange { background-color: #FFF4DE; } 
    .card-green  { background-color: #DCFCE7; } 
    .card-blue   { background-color: #F3E8FF; } 
    .card-pink   { background-color: #FFE2E5; } 

    /* Caption / Labels - Regular 14px */
    .stat-title { 
        font-family: 'Poppins', sans-serif;
        font-size: 14px;      
        font-weight: 400; 
        color: #4b5563; 
        margin-bottom: 8px; 
    }

    /* Stat Value - Larger */
    .stat-value { 
        font-family: 'Poppins', sans-serif;
        font-size: 28px;      
        font-weight: 700; /* Bold */
        color: #111; 
        line-height: 1; 
    }
    
    /* LAYOUT GRID & CONTAINERS */
    .content-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 24px; }
    
    /* THE WHITE CONTAINER STYLE */
    .white-card { 
        background: white; 
        border-radius: 16px; 
        padding: 24px; 
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); 
        position: relative; 
    }
    
    .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    
    /* Heading 2 (H2) - Semibold 18px */
    .card-header h3 { 
        font-family: 'Poppins', sans-serif;
        margin: 0; 
        font-size: 18px; 
        font-weight: 600; /* Semibold */
        color: #111; 
    }
    
    /* Button Text Style for Links */
    .card-header a {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        font-weight: 500; /* Medium */
        text-decoration: none;
        color: #0d3b66;
    }

    /* TABLE STYLES */
    .custom-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    
    /* Caption / Labels - Regular 14px (Table Headers) */
    .custom-table th { 
        text-align: left; 
        font-family: 'Poppins', sans-serif;
        font-size: 14px; 
        font-weight: 400; 
        color: #9ca3af; 
        padding: 12px 0; 
        border-bottom: 1px solid #f3f4f6; 
    }
    
    /* Body Text - Regular 14px (Table Cells) */
    .custom-table td { 
        font-family: 'Poppins', sans-serif;
        font-size: 14px; 
        font-weight: 400;
        padding: 16px 0; 
        border-bottom: 1px solid #f9fafb; 
        vertical-align: middle; 
        color: #374151;
    }
    
    .user-profile { display: flex; align-items: center; gap: 12px; }
    .avatar-circle { width: 40px; height: 40px; border-radius: 50%; background: #e5e7eb; display: flex; align-items: center; justify-content: center; font-weight: 600; color: #6b7280; font-size: 14px; overflow: hidden; }
    .avatar-circle img { width: 100%; height: 100%; object-fit: cover; }
    
    /* User Name in Table - Slightly emphasized Body Text */
    .user-info h4 { 
        margin: 0; 
        font-size: 14px; 
        color: #111; 
        font-weight: 500; /* Medium for names */
    }
    .user-info span { font-size: 12px; color: #6b7280; display: block; font-weight: 400; } 

    /* Labels - Regular 14px */
    .badge { 
        padding: 4px 12px; 
        border-radius: 20px; 
        font-family: 'Poppins', sans-serif;
        font-size: 12px; /* Small Label */
        font-weight: 400; 
        display: inline-block; 
    }
    .badge-success { background: #dcfce7; color: #166534; }

    /* SIDE LIST ITEMS */
    .side-item { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #f3f4f6; }
    .side-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .side-icon { width: 48px; height: 48px; background: #f3f4f6; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #4b5563; }
    .side-img { width: 48px; height: 48px; border-radius: 8px; object-fit: cover; background: #eee; }

    .side-content { flex: 1; min-width: 0; }
    
    /* Body Text - Regular 14px */
    .side-content h4 { 
        margin: 0 0 4px 0; 
        font-size: 14px; 
        font-weight: 500; /* Medium for titles */
        white-space: nowrap; 
        overflow: hidden; 
        text-overflow: ellipsis; 
        color: #1f2937;
    }
    
    /* Caption - Regular 14px */
    .side-content p { 
        margin: 0; 
        font-size: 12px; 
        color: #9ca3af; 
        font-weight: 400;
    }
    
    .side-meta { 
        font-size: 12px; 
        font-weight: 500; 
        color: #111; 
        text-align: right; 
    }
    
    /* View All Link */
    .view-all-link {
        margin-top: 15px; 
        text-align: center;
    }
    .view-all-link a {
        color: #0d3b66; 
        font-size: 14px; 
        font-weight: 500; /* Button Text style */
        text-decoration: none;
    }

    @media (max-width: 1024px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .content-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="admin-content">

    <div class="white-card" style="margin-bottom: 30px;">
        
        <div class="dashboard-header">
            <div class="welcome-text">
                <h1>Welcome Back, Admin!</h1>
                <p>Here's what happening with your system today.</p>
            </div>
            <div class="header-actions">
                <a href="?" class="btn-dark">
                    <span class="material-icons-outlined" style="font-size: 18px;">refresh</span>
                    Refresh Data
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card card-orange">
                <div class="stat-title">Total Students</div>
                <div class="stat-value"><?php echo number_format($total_users); ?></div>
            </div>

            <div class="stat-card card-green">
                <div class="stat-title">Tasks Created</div>
                <div class="stat-value"><?php echo number_format($total_tasks); ?></div>
            </div>

            <div class="stat-card card-blue">
                <div class="stat-title">Completion Rate</div>
                <div class="stat-value"><?php echo $completion_rate; ?>%</div>
            </div>

            <div class="stat-card card-pink">
                <div class="stat-title">New Users Today</div>
                <div class="stat-value"><?php echo $new_users_today; ?></div>
            </div>
        </div>
    </div>

    <div class="content-grid">
        <div class="white-card">
            <div class="card-header">
                <h3>Current Trend Overview</h3>
            </div>
            <div style="display: flex; align-items: center; justify-content: center; height: 250px; position: relative;">
                <canvas id="systemChart"></canvas>
            </div>
        </div>

        <div class="white-card">
            <div class="card-header">
                <h3>Recent Tickets</h3>
            </div>
            
            <?php if ($recent_tickets && $recent_tickets->num_rows > 0): ?>
                <?php while($t = $recent_tickets->fetch_assoc()): 
                    $bg = '#e0f2fe'; $color = '#0284c7'; $icon = 'confirmation_number';
                    if($t['status'] == 'resolved') { $bg = '#dcfce7'; $color = '#166534'; $icon = 'check_circle'; }
                    if($t['status'] == 'pending') { $bg = '#fef3c7'; $color = '#d97706'; $icon = 'schedule'; }
                ?>
                <div class="side-item">
                    <div class="side-icon" style="background: <?php echo $bg; ?>; color: <?php echo $color; ?>;">
                        <span class="material-icons-outlined"><?php echo $icon; ?></span>
                    </div>
                    <div class="side-content">
                        <h4><?php echo htmlspecialchars($t['subject']); ?></h4>
                        <p>ID: #<?php echo $t['id']; ?></p>
                    </div>
                    <div class="side-meta" style="color: <?php echo $color; ?>;">
                        <?php echo ucfirst($t['status']); ?>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align:center; color:#999; padding:20px; font-weight:400;">No recent tickets.</div>
            <?php endif; ?>

            <div class="view-all-link">
                <a href="admin_help.php">View All Tickets</a>
            </div>
        </div>
    </div>

  <div class="content-grid">
                 <td>
                        
<div class="white-card">
        <div class="card-header">
            <h3>Recent Registrations</h3>
            <a href="admin_user.php">View All</a>
        </div>
            <table class="custom-table">
                <thead>
                    <tr><th width="40%">Student</th><th>Joined Date</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php if($recent_users && $recent_users->num_rows > 0): ?>
                        <?php while($u = $recent_users->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="user-profile">
                                    <div class="avatar-circle">
                                    <?php if(!empty($u['profile_image'])): ?>
                                        
                                        <img src="../uploads/users/<?php echo htmlspecialchars($u['profile_image']); ?>" alt="User">
                                        
                                        <?php else: ?>
                                            <?php echo strtoupper(substr($u['name'], 0, 1)); ?>
                                        <?php endif; ?>


                                </div>
                                    <div class="user-info">
                                        <h4><?php echo htmlspecialchars($u['name']); ?></h4>
                                        <span><?php echo htmlspecialchars($u['email']); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php 
                                echo isset($u['created_at']) ? date('d M Y', strtotime($u['created_at'])) : 'N/A'; 
                                ?>
                            </td>
                            <td><span class="badge badge-success">Active</span></td>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center; padding: 20px;">No users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="white-card">
            <div class="card-header">
                <h3>Latest Blogs</h3>
        </div>
            
            <?php if ($recent_blogs && $recent_blogs->num_rows > 0): ?>
                <?php while($b = $recent_blogs->fetch_assoc()): ?>
                <div class="side-item">
                    <?php if(!empty($b['image'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($b['image']); ?>" class="side-img">
                    <?php else: ?>
                        <div class="side-icon"><span class="material-icons-outlined">article</span></div>
                    <?php endif; ?>
                    
                    <div class="side-content" style="margin-left: 0;">
                        <h4><?php echo htmlspecialchars($b['title']); ?></h4>
                        <p>
                            <?php 
                                echo isset($b['created_at']) ? date('M d, Y', strtotime($b['created_at'])) : 'N/A'; 
                            ?>
                        </p>
                    </div>

                            <div class="side-meta">
                        <a href="admin_blog.php?edit=<?php echo $b['id']; ?>" style="color: #3b82f6; text-decoration: none;">Edit</a>
                    </div>
                </div>
                <?php endwhile; ?>

            <?php else: ?>
                <div style="text-align:center; color:#999; padding:20px;">No blog posts found.</div>
            <?php endif; ?>

            <div class="view-all-link">
                <a href="admin_blog.php">Manage Blogs</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('systemChart').getContext('2d');
    
    // Pass PHP variables to JavaScript
    const taskCount = <?php echo $total_tasks; ?>;
    const examCount = <?php echo $count_exams; ?>;
    const classCount = <?php echo $count_classes; ?>;
    const activityCount = <?php echo $count_activities; ?>;

    new Chart(ctx, {
        type: 'bar', 
        data: {
            labels: ['Tasks', 'Exams', 'Classes', 'Extra'], // <--- CHANGED "Activities" to "Extra"
            datasets: [{
                label: 'Total Items',
                data: [taskCount, examCount, classCount, activityCount],
                backgroundColor: [
                    '#0D3B66',  // Navy Blue
                    '#dc2626',  // Red
                    '#166534',  // Green
                    '#d97706'   // Orange
                ],
                borderRadius: 6, 
                barThickness: 40,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false 
                },
                tooltip: {
                    backgroundColor: '#1f2937',
                    padding: 12,
                    // Caption / Labels Font - Regular 14px
                    titleFont: { family: "'Poppins', sans-serif", size: 14, weight: '400' },
                    bodyFont: { family: "'Poppins', sans-serif", size: 14, weight: '400' }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f3f4f6', 
                        borderDash: [5, 5]
                    },
                    ticks: {
                        stepSize: 1, 
                        font: { family: "'Poppins', sans-serif", size: 12, weight: '400' }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        // Caption / Labels - Regular 14px
                        font: { family: "'Poppins', sans-serif", size: 14, weight: '400' }
                    }
                }
            }
        }
    });
});
</script>

</body>
</html>