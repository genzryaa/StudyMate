<?php
$current_page = 'admin_help.php';
require_once '../includes/load.php';
require_admin(); // Security Check

// --- 1. HANDLE ACTIONS ---

// Update Ticket / Admin Reply
if(isset($_POST['update_ticket'])) {
    $id      = intval($_POST['ticket_id']);
    $subject = $con->real_escape_string($_POST['subject']);
    $status  = isset($_POST['status']) ? $con->real_escape_string($_POST['status']) : 'pending';
    $message = $con->real_escape_string($_POST['message']);
    $admin_reply = $con->real_escape_string($_POST['admin_reply']);
    
    $con->query("UPDATE support_tickets SET subject='$subject', status='$status', message='$message', admin_reply='$admin_reply' WHERE id='$id'");
    header("Location: admin_help.php?msg=updated"); exit();
}

// Delete Single Ticket
if(isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $con->query("DELETE FROM support_tickets WHERE id='$id'");
    header("Location: admin_help.php?msg=deleted"); exit();
}

// --- 2. PREPARE EDIT DATA ---
$edit_row = null;
$show_modal = false; // Flag to auto-open modal
if(isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $res = $con->query("SELECT * FROM support_tickets WHERE id='$edit_id'");
    if($res->num_rows > 0) { 
        $edit_row = $res->fetch_assoc(); 
        $show_modal = true; // Open modal if editing
    }
}

// --- 3. FILTER LOGIC ---
$where_clauses = [];
$filter_stat = isset($_GET['status']) ? $_GET['status'] : '';

if($filter_stat != '') { $safe_stat = $con->real_escape_string($filter_stat); $where_clauses[] = "status = '$safe_stat'"; }

// FETCH TICKETS WITH USER EMAIL
$sql_base = "SELECT t.*, u.email FROM support_tickets t LEFT JOIN users u ON t.user_id = u.id";

if(count($where_clauses) > 0) { $sql_base .= " WHERE " . implode(' AND ', $where_clauses); }
$sql_base .= " ORDER BY created_at DESC";
$tickets = $con->query($sql_base);

include_once 'layouts/sidebar.php'; 
include_once 'layouts/header.php';
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

<style>
    /* MAIN WRAPPER & TYPOGRAPHY RESET */
    .admin-content {
        padding: 90px 30px 30px 30px; 
        background-color: #e5f1ff;
        min-height: 100vh;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        font-weight: 400;
        color: #1f2937;
    }

    .main-white-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }

    .page-title h1 {
        margin: 0 0 25px 0;
        color: #333;
        font-size: 24px;
        font-weight: 700;
        font-family: 'Poppins', sans-serif;
    }

    /* CONTROL BAR */
    .table-controls {
        display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;
    }
    .left-controls-group { display: flex; align-items: center; gap: 15px; }
    .entries-control { display: flex; align-items: center; color: #555; font-size: 14px; }
    .right-controls { display: flex; align-items: center; gap: 12px; }

    .control-input {
        padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; margin: 0 8px; font-size: 14px;
        font-family: 'Poppins', sans-serif; color: #333; outline: none; height: 38px;
    }
    .control-input:focus { border-color: #0D3B66; } 

    /* BUTTONS */
    .btn-action {
        height: 38px; padding: 0 16px; border-radius: 6px; font-size: 14px; font-weight: 500;
        font-family: 'Poppins', sans-serif; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
        text-decoration: none; border: 1px solid transparent; transition: all 0.2s ease;
    }
    .btn-filter { background: #fff; border-color: #e0e0e0; color: #555; }
    .btn-filter:hover { background: #f8f9fa; border-color: #d0d0d0; }
    .btn-new { background: #0D3B66; color: white; border: none; }
    .btn-new:hover { background: #092a4a; transform: translateY(-1px); }

    /* FORM BUTTONS (IMPORTED FROM BLOG) */
    .save-btn { background: #0D3B66; color: white; border: none; font-weight: 500; padding: 8px 20px; border-radius: 6px; cursor: pointer; font-size: 14px; font-family: 'Poppins', sans-serif;}
    .save-btn:hover {
        background-color: #28a745 !important; /* Professional Green */
        color: white !important;
        transition: background-color 0.3s ease;
    }
    
    .cancel-btn { 
        background: #f3f4f6; color: #4b5563; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 500; 
        text-decoration: none; font-size: 14px; font-family: 'Poppins', sans-serif; display: inline-block;
    }
    .cancel-btn:hover { background: #e5e7eb; color: #374151; }

    .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px; }


    /* FILTER PANEL */
    .filter-panel {
        background: #f8f9fa; border: 1px solid #eee; border-radius: 8px; padding: 20px; margin-bottom: 25px;
        display: <?php echo ($filter_stat) ? 'block' : 'none'; ?>;
    }
    .filter-form { display: flex; gap: 15px; align-items: flex-end; }
    .filter-group { flex: 1; }
    .filter-group label { display: block; font-size: 14px; color: #777; margin-bottom: 5px; }
    .filter-select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; background: white; font-family: 'Poppins', sans-serif; font-size: 14px; }

    /* --- MODAL (POPUP) STYLES --- */
    .modal-overlay {
        display: none; /* Hidden by default */
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.5); /* Dimmed background */
        backdrop-filter: blur(2px);
        align-items: center;
        justify-content: center;
    }
    
    /* Show modal when active */
    .modal-overlay.show {
        display: flex; 
    }

    .modal-content {
        background-color: #fff;
        padding: 30px;
        border-radius: 12px;
        width: 100%;
        max-width: 600px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        position: relative;
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    
    .modal-header h3 {
        margin: 0 0 20px 0;
        font-size: 18px;
        font-weight: 600;
        color: #111;
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
    }

    /* FORM STYLES */
    .form-group { margin-bottom: 15px; }
    .form-group label { font-weight: 400; font-size: 14px; color: #555; margin-bottom: 6px; display: block; }
    .form-control { 
        width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; 
        font-family: 'Poppins', sans-serif; font-size: 14px;
    }
    .form-row { display: flex; gap: 20px; }
    .col-half { flex: 1; }
    
    /* TABLE STYLES */
    .table-responsive { overflow-x: auto; min-height: 300px; }
    .custom-table { width: 100%; border-collapse: separate; border-spacing: 0; min-width: 800px; }
    .custom-table th { background-color: #f9fafb; color: #6b7280; font-size: 14px; font-weight: 400; text-transform: uppercase; padding: 16px 24px; border-bottom: 1px solid #e5e7eb; text-align: left; }
    .custom-table td { padding: 16px 24px; border-bottom: 1px solid #f3f4f6; color: #374151; font-size: 14px; vertical-align: middle; }
    .custom-table strong { font-weight: 500; color: #111; }
    
    /* BADGES */
    .badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 99px; font-size: 12px; font-weight: 400; }
    .badge-resolved { background-color: #dcfce7; color: #166534; }
    .badge-pending { background-color: #fef9c3; color: #854d0e; }
    .badge-user { background-color: #f3f4f6; color: #374151; font-size: 11px; font-weight: 500; }

    /* MENU */
    .action-menu { position: relative; display: inline-block; }
    .menu-btn { background: none; border: none; cursor: pointer; color: #9ca3af; padding: 6px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
    .menu-btn:hover { background-color: #f3f4f6; color: #374151; }
    .menu-content { display: none; position: absolute; right: 0; top: 100%; background-color: white; min-width: 140px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); border-radius: 6px; border: 1px solid #f3f4f6; z-index: 50; margin-top: 5px; }
    .menu-content.show { display: block; }
    .menu-content a { color: #4b5563; padding: 10px 16px; text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 14px; }
    .menu-content a:hover { background-color: #f9fafb; }
    .menu-content .text-delete:hover { background-color: #fef2f2; color: #dc2626; }

    /* FOOTER */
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
            <h1>Support Tickets</h1>
        </div>

        <div class="table-controls">
            <div class="left-controls-group">
                <div class="entries-control">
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

            <div class="right-controls">
                <button class="btn-action btn-filter" onclick="toggleFilter()">
                    <span class="material-icons-outlined" style="font-size: 18px;">filter_list</span> Filter
                </button>
            </div>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div style="padding: 12px; background: #dcfce7; color: #166534; border-radius: 6px; margin-bottom: 20px; font-size:14px; border: 1px solid #bbf7d0;">
                <?php 
                    if($_GET['msg'] == 'deleted_bulk') echo "Selected tickets deleted successfully.";
                    else echo "Action completed successfully!";
                ?>
            </div>
        <?php endif; ?>

        <div id="filterPanel" class="filter-panel">
            <form action="" method="GET" class="filter-form">
                <div class="filter-group">
                    <label>Status</label>
                    <select name="status" class="filter-select">
                        <option value="">All Statuses</option>
                        <option value="pending" <?php if($filter_stat == 'pending') echo 'selected'; ?>>Pending</option>
                        <option value="resolved" <?php if($filter_stat == 'resolved') echo 'selected'; ?>>Resolved</option>
                    </select>
                </div>
                <div style="padding-bottom: 2px;">
                    <button type="submit" class="btn-action btn-new" style="height: 38px;">Apply</button>
                    <a href="admin_help.php" class="btn-action btn-filter" style="height: 38px; justify-content:center;">Reset</a>
                </div>
            </form>
        </div>
        
        <div id="postModal" class="modal-overlay <?php if($show_modal) echo 'show'; ?>">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Support Ticket Form</h3>
                </div>
            
                <form action="" method="POST">
                    <?php if($edit_row): ?>
                        <input type="hidden" name="ticket_id" value="<?php echo $edit_row['id']; ?>">
                    <?php endif; ?>

                    <div class="form-row">
                        <div class="col-half form-group">
                            <label>Subject</label>
                            <input type="text" name="subject" class="form-control" value="<?php echo $edit_row ? htmlspecialchars($edit_row['subject']) : ''; ?>" required>
                        </div>
                        <div class="col-half form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="pending" <?php if($edit_row && isset($edit_row['status']) && $edit_row['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                                <option value="resolved" <?php if($edit_row && isset($edit_row['status']) && $edit_row['status'] == 'resolved') echo 'selected'; ?>>Resolved</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>User Message</label>
                        <textarea name="message" class="form-control" rows="5" required><?php echo $edit_row ? htmlspecialchars($edit_row['message']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Admin Reply</label>
                        <textarea name="admin_reply" class="form-control" rows="5" placeholder="Type your reply here..."><?php echo $edit_row ? htmlspecialchars($edit_row['admin_reply']) : ''; ?></textarea>
                    </div>
                    
                    <div class="modal-footer">
                        <a href="admin_help.php" class="cancel-btn">Cancel</a>
                        <button type="submit" name="update_ticket" class="save-btn">Save Changes</button>
                    </div>

                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="custom-table" id="ticketTable">
                <thead>
                    <tr>
                        <th style="width: 35%; padding-left: 24px;">Subject</th>
                        <th>User Email</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th style="text-align: right; padding-right: 30px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if($tickets && $tickets->num_rows > 0): ?>
                        <?php while($row = $tickets->fetch_assoc()): 
                            $stat = isset($row['status']) ? $row['status'] : 'pending';
                            $badgeClass = ($stat == 'resolved') ? 'badge-resolved' : 'badge-pending';
                            $user_display = !empty($row['email']) ? $row['email'] : 'User ID: ' . $row['user_id'];
                        ?>
                        <tr class="ticket-row">
                            <td style="padding-left: 24px;">
                                <strong style="color:#111; font-weight:600; font-size:15px; display:block;"><?php echo htmlspecialchars($row['subject']); ?></strong>
                                <span style="font-size:12px; color:#9ca3af;"><?php echo substr(htmlspecialchars($row['message']), 0, 50) . '...'; ?></span>
                            </td>
                            <td><span class="badge badge-user"><?php echo htmlspecialchars($user_display); ?></span></td>
                            <td><span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst(htmlspecialchars($stat)); ?></span></td>
                            <td style="color: #6b7280; font-size:13px;"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            <td style="text-align: right;">
                                <div class="action-menu">
                                    <button type="button" class="menu-btn" onclick="toggleMenu('<?php echo $row['id']; ?>')"><span class="material-icons-outlined">more_vert</span></button>
                                    <div id="menu-<?php echo $row['id']; ?>" class="menu-content">
                                        <a href="admin_help.php?edit=<?php echo $row['id']; ?>"><span class="material-icons-outlined" style="font-size:16px; color: green">edit</span> Edit & Reply</a>
                                        <a href="admin_help.php?del=<?php echo $row['id']; ?>" style="color:red" class="text-delete" onclick="return confirm('Delete Ticket?');"><span class="material-icons-outlined" style="font-size:16px;">delete</span> Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr class="no-data"><td colspan="5" style="text-align:center; padding:50px; color:#9ca3af;">No support tickets found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div class="footer-info" id="tableInfo">Showing 0 to 0 of 0 entries</div>
            <div class="pagination-container" id="paginationControls">
            </div>
        </div>

    </div> 
</div>

<script>
    // --- UI TOGGLE FUNCTIONS ---

    // Toggle the Filter Panel only
    function toggleFilter() {
        var filter = document.getElementById('filterPanel');
        if (filter.style.display === 'none' || filter.style.display === '') {
            filter.style.display = 'block';
        } else {
            filter.style.display = 'none';
        }
    }

    // Toggle 3-dot Menu
    function toggleMenu(id) {
        var dropdown = document.getElementById("menu-" + id);
        var dropdowns = document.getElementsByClassName("menu-content");
        for (var i = 0; i < dropdowns.length; i++) {
            if (dropdowns[i].id !== "menu-" + id) { dropdowns[i].classList.remove('show'); }
        }
        dropdown.classList.toggle("show");
    }

    // Close menus when clicking outside
    window.onclick = function(event) {
        if (!event.target.matches('.material-icons-outlined') && !event.target.matches('.menu-btn')) {
            var dropdowns = document.getElementsByClassName("menu-content");
            for (var i = 0; i < dropdowns.length; i++) {
                if (dropdowns[i].classList.contains('show')) { dropdowns[i].classList.remove('show'); }
            }
        }
        // Optional: Close modal if clicking on the dark background
        var modal = document.getElementById("postModal");
        if (event.target == modal) {
           // To enable click-outside-to-close, you would need to redirect to admin_help.php here
           window.location.href = 'admin_help.php';
        }
    }

    // --- PAGINATION LOGIC ---
    let currentPage = 1;
    let rowsPerPage = 10;
    
    const tableBody = document.getElementById('tableBody');
    const originalRows = Array.from(tableBody.getElementsByClassName('ticket-row'));
    const noDataRow = tableBody.querySelector('.no-data');

    function renderTable() {
        let filteredRows = originalRows; 
        
        const totalRows = filteredRows.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage);
        
        if (currentPage > totalPages) currentPage = totalPages || 1; 

        const startIndex = (currentPage - 1) * rowsPerPage;
        const endIndex = (rowsPerPage === -1) ? totalRows : Math.min(startIndex + rowsPerPage, totalRows);

        originalRows.forEach(row => row.style.display = 'none');
        if(noDataRow) noDataRow.style.display = 'none';

        if (totalRows === 0) {
            if(noDataRow) noDataRow.style.display = 'table-row';
            document.getElementById('tableInfo').innerText = "Showing 0 to 0 of 0 entries";
            document.getElementById('paginationControls').innerHTML = '';
            return;
        }

        let visibleSlice = (rowsPerPage === -1) ? filteredRows : filteredRows.slice(startIndex, endIndex);
        visibleSlice.forEach(row => row.style.display = 'table-row');

        document.getElementById('tableInfo').innerText = `Showing ${startIndex + 1} to ${endIndex} of ${totalRows} entries`;
        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        const container = document.getElementById('paginationControls');
        container.innerHTML = '';
        if(rowsPerPage === -1) return;

        let prevBtn = document.createElement('button');
        prevBtn.className = 'page-btn';
        prevBtn.innerHTML = '<span class="material-icons-outlined" style="font-size:14px;">chevron_left</span>';
        prevBtn.disabled = currentPage === 1;
        prevBtn.onclick = () => { if(currentPage > 1) { currentPage--; renderTable(); }};
        container.appendChild(prevBtn);

        let displayPages = totalPages > 0 ? totalPages : 1;
        for(let i = 1; i <= displayPages; i++) {
            let pageBtn = document.createElement('button');
            pageBtn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
            pageBtn.innerText = i;
            pageBtn.onclick = () => { currentPage = i; renderTable(); };
            container.appendChild(pageBtn);
        }

        let nextBtn = document.createElement('button');
        nextBtn.className = 'page-btn';
        nextBtn.innerHTML = '<span class="material-icons-outlined" style="font-size:14px;">chevron_right</span>';
        nextBtn.disabled = (currentPage === totalPages) || (totalPages === 0);
        nextBtn.onclick = () => { if(currentPage < totalPages) { currentPage++; renderTable(); }};
        container.appendChild(nextBtn);
    }

    function changeEntries() {
        let val = document.getElementById('entriesSelect').value;
        rowsPerPage = parseInt(val);
        currentPage = 1;
        renderTable();
    }

    window.onload = function() {
        renderTable();
    };
</script>