<?php
$current_page = 'admin_user.php';
require_once '../includes/load.php';
require_admin(); // Security Check

// --- 1. HANDLE ACTIONS ---
if(isset($_GET['del'])) {
    $id = intval($_GET['del']);
    // Avoid deleting yourself
    if($id != $_SESSION['user_id']) {
        $con->query("DELETE FROM users WHERE id='$id'");
        header("Location: admin_user.php?msg=deleted"); exit();
    }
}

// --- 2. FETCH DATA --- 
$recent_users = $con->query("SELECT id, username AS name, email, last_login, created_at, profile_image FROM users WHERE role='user' ORDER BY created_at DESC");

include_once 'layouts/sidebar.php'; 
include_once 'layouts/header.php';
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

<style>
    /* UI styles inherited */
    .admin-content { padding: 90px 30px 30px 30px; background-color: #e5f1ff; min-height: 100vh; font-family: 'Poppins', sans-serif; font-size: 14px; color: #1f2937; }
    .main-white-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); }
    .page-title h1 { margin: 0 0 25px 0; color: #333; font-size: 24px; font-weight: 700; letter-spacing: -0.5px; }
    
    /* Table Styling */
    .table-responsive { overflow-x: auto; min-height: 300px; }
    .custom-table { width: 100%; border-collapse: separate; border-spacing: 0; min-width: 900px; }
    .custom-table th { background-color: #f9fafb; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px 24px; border-bottom: 1px solid #e5e7eb; text-align: left; }
    .custom-table td { padding: 16px 24px; border-bottom: 1px solid #f3f4f6; color: #374151; vertical-align: middle; }
    .custom-table tr:hover td { background-color: #f9fafb; }

    /* Profile Display */
    .user-profile { display: flex; align-items: center; gap: 12px; }
    .avatar-circle { width: 40px; height: 40px; border-radius: 50%; background: #0D3B66; color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; overflow: hidden; flex-shrink: 0; }
    .avatar-circle img { width: 100%; height: 100%; object-fit: cover; }
    .user-info h4 { margin: 0; font-size: 14px; font-weight: 600; color: #111; }
    .user-info span { font-size: 12px; color: #6b7280; }

    /* Status Badge */
    .badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 99px; font-size: 12px; }
    .badge-success { background-color: #dcfce7; color: #166534; }
    .badge-neutral { background-color: #f3f4f6; color: #6b7280; }

    /* Controls */
    .table-controls { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 15px; }
    .control-input { padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; height: 38px; }
    
    /* Action Menu */
    .action-menu { position: relative; display: inline-block; }
    .menu-btn { background: none; border: none; cursor: pointer; color: #9ca3af; padding: 6px; border-radius: 50%; display: flex; align-items: center; }
    .menu-content { display: none; position: absolute; right: 0; top: 100%; background-color: white; min-width: 140px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border-radius: 6px; border: 1px solid #f3f4f6; z-index: 50; }
    .menu-content.show { display: block; }
    .menu-content a { color: #4b5563; padding: 10px 16px; text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 14px; }
    .menu-content .text-delete:hover { background-color: #fef2f2; color: #dc2626; }
    
    /* Pagination - IMPORTED FROM HELP CODE */
    .table-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 20px; border-top: 1px solid #f3f4f6; margin-top: 15px; }
    .pagination-container { display: flex; gap: 5px; align-items: center; }
    .page-btn { background: white; border: 1px solid #e5e7eb; color: #374151; min-width: 32px; height: 32px; padding: 0 8px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 500; cursor: pointer; }
    .page-btn:hover:not(:disabled):not(.active) { background-color: #f9fafb; border-color: #d1d5db; }
    .page-btn.active { background-color: #0D3B66; color: white; border-color: #0D3B66; }
    .page-btn:disabled { color: #d1d5db; cursor: not-allowed; background-color: #f9fafb; }
</style>

<div class="admin-content">
    <div class="main-white-card">
        
        <div class="page-title">
            <h1>User Management</h1>
        </div>

        <div class="table-controls">
            <div class="left-controls-group">
                <div style="color: #555;">
                    Show 
                    <select id="entriesSelect" class="control-input" onchange="changeEntries()">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="-1">All</option>
                    </select> 
                    entries
                </div>
            </div>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div style="padding: 12px; background: #dcfce7; color: #166534; border-radius: 6px; margin-bottom: 20px; font-size:14px; border: 1px solid #bbf7d0;">
                User deleted successfully.
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th width="35%">Student</th>
                        <th>Joined Date</th>
                         <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if($recent_users && $recent_users->num_rows > 0): ?>
                        <?php while($u = $recent_users->fetch_assoc()): ?>
                        <tr class="user-row">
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
                            <td style="color: #6b7280;">
                                <?php echo isset($u['created_at']) ? date('d M Y', strtotime($u['created_at'])) : 'N/A'; ?>
                            </td>
                            <td><span class="badge badge-success">Active</span></td>
                            <td style="text-align: right;">
                                <div class="action-menu">
                                    <button type="button" class="menu-btn" onclick="toggleMenu('<?php echo $u['id']; ?>')">
                                        <span class="material-icons-outlined">more_vert</span>
                                    </button>
                                    <div id="menu-<?php echo $u['id']; ?>" class="menu-content">
                                        <a href="admin_user.php?del=<?php echo $u['id']; ?>" class="text-delete" onclick="return confirm('Are you sure you want to delete this user?');">
                                            <span class="material-icons-outlined" style="font-size:16px;">delete</span> Delete User
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr class="no-data"><td colspan="5" style="text-align:center; padding: 50px; color:#9ca3af;">No users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div class="footer-info" id="tableInfo">Showing 0 to 0 of 0 entries</div>
            <div class="pagination-container" id="paginationControls"></div>
        </div>

    </div> 
</div>

<script>
    function toggleMenu(id) {
        var dropdown = document.getElementById("menu-" + id);
        var dropdowns = document.getElementsByClassName("menu-content");
        for (var i = 0; i < dropdowns.length; i++) {
            if (dropdowns[i].id !== "menu-" + id) { dropdowns[i].classList.remove('show'); }
        }
        dropdown.classList.toggle("show");
    }

    window.onclick = function(event) {
        if (!event.target.matches('.material-icons-outlined') && !event.target.matches('.menu-btn')) {
            var dropdowns = document.getElementsByClassName("menu-content");
            for (var i = 0; i < dropdowns.length; i++) {
                if (dropdowns[i].classList.contains('show')) { dropdowns[i].classList.remove('show'); }
            }
        }
    }

    let currentPage = 1;
    let rowsPerPage = 10;
    const tableBody = document.getElementById('tableBody');
    const originalRows = Array.from(tableBody.getElementsByClassName('user-row'));

    function renderTable() {
        const totalRows = originalRows.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage);
        if (currentPage > totalPages) currentPage = totalPages || 1; 

        const startIndex = (currentPage - 1) * rowsPerPage;
        const endIndex = (rowsPerPage === -1) ? totalRows : Math.min(startIndex + rowsPerPage, totalRows);

        originalRows.forEach((row, index) => {
            row.style.display = (rowsPerPage === -1 || (index >= startIndex && index < endIndex)) ? 'table-row' : 'none';
        });

        document.getElementById('tableInfo').innerText = `Showing ${totalRows ? startIndex + 1 : 0} to ${endIndex} of ${totalRows} entries`;
        renderPagination(totalPages);
    }

    // --- PAGINATION LOGIC IMPORTED FROM HELP CODE ---
    function renderPagination(totalPages) {
        const container = document.getElementById('paginationControls');
        container.innerHTML = '';
        if(rowsPerPage === -1) return;

        // Previous Button
        let prevBtn = document.createElement('button');
        prevBtn.className = 'page-btn';
        prevBtn.innerHTML = '<span class="material-icons-outlined" style="font-size:14px;">chevron_left</span>';
        prevBtn.disabled = currentPage === 1;
        prevBtn.onclick = () => { if(currentPage > 1) { currentPage--; renderTable(); }};
        container.appendChild(prevBtn);

        // Page Numbers
        let displayPages = totalPages > 0 ? totalPages : 1;
        for(let i = 1; i <= displayPages; i++) {
            let pageBtn = document.createElement('button');
            pageBtn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
            pageBtn.innerText = i;
            pageBtn.onclick = () => { currentPage = i; renderTable(); };
            container.appendChild(pageBtn);
        }

        // Next Button
        let nextBtn = document.createElement('button');
        nextBtn.className = 'page-btn';
        nextBtn.innerHTML = '<span class="material-icons-outlined" style="font-size:14px;">chevron_right</span>';
        nextBtn.disabled = (currentPage === totalPages) || (totalPages === 0);
        nextBtn.onclick = () => { if(currentPage < totalPages) { currentPage++; renderTable(); }};
        container.appendChild(nextBtn);
    }

    function changeEntries() {
        rowsPerPage = parseInt(document.getElementById('entriesSelect').value);
        currentPage = 1;
        renderTable();
    }

    window.onload = renderTable;
</script>