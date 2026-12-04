<?php
$current_page = 'admin_blog.php';
require_once '../includes/load.php';
require_admin(); // Security Check

// --- HANDLE ACTIONS ---
if(isset($_POST['apply_bulk_action'])) {
    if(isset($_POST['bulk_action']) && $_POST['bulk_action'] == 'delete' && isset($_POST['selected_ids'])) {
        $selected_ids = $_POST['selected_ids'];
        $ids_to_delete = array_map('intval', $selected_ids);
        $ids_string = implode(',', $ids_to_delete);
        
        if(!empty($ids_string)) {
            $con->query("DELETE FROM blog_posts WHERE id IN ($ids_string)");
            header("Location: admin_blog.php?msg=deleted_bulk");
            exit();
        }
    }
}



if(isset($_POST['add_post']) || isset($_POST['update_post'])) {
    $title    = $con->real_escape_string($_POST['title']);
    $category = isset($_POST['category']) ? $con->real_escape_string($_POST['category']) : 'General';
    $status   = isset($_POST['status']) ? $con->real_escape_string($_POST['status']) : 'Published';
    $content  = $con->real_escape_string($_POST['content']);
    $author   = $_SESSION['user_id'];
    $image_name = null;

    if(!empty($_POST['cropped_image'])) {
        $data = $_POST['cropped_image'];
        list($type, $data) = explode(';', $data);
        list(, $data)      = explode(',', $data);
        $data = base64_decode($data);
        
        $image_name = time() . "_blog.png";
        if (!file_exists('uploads/')) { mkdir('uploads/', 0777, true); }
        file_put_contents('uploads/' . $image_name, $data);
    }

    if(isset($_POST['add_post'])) {
        $img_sql = $image_name ? "'$image_name'" : "NULL";
        $sql = "INSERT INTO blog_posts (title, category, status, content, author_id, image) VALUES ('$title', '$category', '$status', '$content', '$author', $img_sql)";
    } else {
        $id = intval($_POST['post_id']);
        $image_part = $image_name ? ", image='$image_name'" : "";
        $sql = "UPDATE blog_posts SET title='$title', category='$category', status='$status', content='$content' $image_part WHERE id='$id'";
    }

    if($con->query($sql)) { 
        header("Location: admin_blog.php?msg=success"); 
        exit(); 
    }
}

if(isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $con->query("DELETE FROM blog_posts WHERE id='$id'");
    header("Location: admin_blog.php?msg=deleted"); 
    exit();
}

$edit_row = null;
if(isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $res = $con->query("SELECT * FROM blog_posts WHERE id='$edit_id'");
    if($res->num_rows > 0) { $edit_row = $res->fetch_assoc(); }
}

$existing_categories = ['General', 'Academic', 'Events', 'News'];


$where_clauses = [];
$filter_cat = isset($_GET['category']) ? $_GET['category'] : '';
$filter_stat = isset($_GET['status']) ? $_GET['status'] : '';
if($filter_cat != '') { $safe_cat = $con->real_escape_string($filter_cat); $where_clauses[] = "category = '$safe_cat'"; }
if($filter_stat != '') { $safe_stat = $con->real_escape_string($filter_stat); $where_clauses[] = "status = '$safe_stat'"; }

$sql_base = "SELECT * FROM blog_posts";
if(count($where_clauses) > 0) { $sql_base .= " WHERE " . implode(' AND ', $where_clauses); }
$sql_base .= " ORDER BY created_at DESC";
$posts = $con->query($sql_base);

include_once 'layouts/sidebar.php'; 
include_once 'layouts/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

<style>
    .admin-content { padding: 90px 30px 30px 30px; background-color: #e5f1ff; min-height: 100vh; font-family: 'Poppins', sans-serif; font-size: 14px; color: #1f2937; }
    .main-white-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); }
    .page-title h1 { margin: 0 0 25px 0; color: #333; font-size: 24px; font-weight: 700; letter-spacing: -0.5px; }
    .table-controls { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
    .left-controls-group { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
    .entries-control { display: flex; align-items: center; color: #555; font-size: 14px; }
    .control-input { padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; margin: 0 8px; font-size: 14px; color: #333; outline: none; height: 38px; box-sizing: border-box; }
    .btn-action { height: 38px; padding: 0 16px; border-radius: 6px; font-size: 14px; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; border: 1px solid transparent; }
    .btn-new, .save-btn { background: #0D3B66; color: white; border: none; font-weight: 500; }
    .btn-new:hover, .save-btn:hover { background: #092a4a; }
   
    /* Only the Save Post button turns green on hover */
.save-btn:hover {
    background-color: #28a745 !important; /* Professional Green */
    color: white !important;
    transition: background-color 0.3s ease;
    cursor: pointer;
}

    .btn-filter { background: #fff; border-color: #e0e0e0; color: #555; }
    .btn-filter:hover { background: #f8f9fa; border-color: #d0d0d0; }

.page-btn {
    background: white;
    border: 1px solid #e5e7eb;
    color: #374151;
    min-width: 32px;
    height: 32px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s;
}

.table-footer { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    padding-top: 20px; 
    border-top: 1px solid #f3f4f6; 
    margin-top: 15px; 
}

.pagination-container { 
    display: flex !important; 
    flex-direction: row; 
    gap: 5px; 
    align-items: center; 
}

/* This creates the navy blue box for the current page */
.page-btn.active {
    background-color: #0D3B66 !important;
    color: white !important;
    border-color: #0D3B66 !important;
}

.page-btn:disabled {
    color: #d1d5db;
    cursor: not-allowed;
    background-color: #f9fafb;
}

    .cancel-btn { background: #f3f4f6; color: #4b5563; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 500; }
    
    /* ===== FILTER PANEL ===== */
.filter-panel {
    background: #f8f9fa;
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 25px;
}

.filter-form {
    display: flex;
    gap: 15px;
    align-items: flex-end; /* key for same level */
}

/* Dropdown group */
.filter-group {
    flex: 1;
}

/* Labels */
.filter-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 500;
    color: #374151;
}

/* Inputs */
.filter-group .form-control {
    height: 38px;
    margin-bottom: 0;
}

/* Buttons wrapper */
.filter-actions {
    display: flex;
    gap: 10px;
    align-items: center;
    height: 38px;
}

/* Ensure buttons match dropdown height */
.filter-actions .btn-action {
    height: 38px;
    padding: 0 16px;
}

    
    /* MODAL STYLES FROM TASKS */
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
    .custom-modal { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; z-index: 1001; width: 90%; max-width: 600px; border-radius: 12px; padding: 25px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
    .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px; }

    .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; margin-bottom: 10px; }
    .custom-table { width: 100%; border-collapse: separate; border-spacing: 0; min-width: 800px; }
    .custom-table th { background-color: #f9fafb; color: #6b7280; font-size: 14px; font-weight: 400; text-transform: uppercase; padding: 16px 24px; border-bottom: 1px solid #e5e7eb; text-align: left; }
    .custom-table td { padding: 16px 24px; border-bottom: 1px solid #f3f4f6; color: #374151; font-size: 14px; vertical-align: middle; }
    .badge { display: inline-flex; padding: 4px 12px; border-radius: 99px; font-size: 12px; }
    .badge-published { background-color: #dcfce7; color: #166534; }
    
    .action-menu { position: relative; display: inline-block; }
    .menu-btn { background: none; border: none; cursor: pointer; color: #9ca3af; padding: 6px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
    .menu-btn:hover { background-color: #f3f4f6; color: #374151; }
    .menu-content { display: none; position: absolute; right: 0; top: 100%; background-color: white; min-width: 140px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); border-radius: 6px; border: 1px solid #f3f4f6; z-index: 50; margin-top: 5px; }
    .menu-content.show { display: block; }
    .menu-content a { color: #4b5563; padding: 10px 16px; text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 14px; }
    .menu-content a:hover { background-color: #f9fafb; }
    .menu-content .text-delete:hover { background-color: #fef2f2; color: #dc2626; }

    #cropModal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.85); z-index:9999; justify-content:center; align-items:center; }
    .modal-box { background:white; padding:25px; border-radius:12px; width:90%; max-width:700px; }
    .crop-container { height: 400px; background: #eee; overflow: hidden; border-radius: 8px; }
</style>

<div class="admin-content">
    <div class="main-white-card">
        <div class="page-title"><h1>Blog Management </h1> </div>

        <div class="table-controls">
            <div class="left-controls-group">
                <div class="entries-control">Show 
                    <select id="entriesSelect" class="control-input" onchange="changeEntries()">
                        <option value="10">10</option><option value="25">25</option><option value="-1">All</option>
                    </select> entries
                </div>
                <div class="bulk-control">
                    <select name="bulk_action" class="control-input" style="width: 140px;" form="bulkForm">
                        <option value="">Bulk Action</option><option value="delete">Delete Selection</option>
                    </select>
                    <button type="submit" name="apply_bulk_action" class="btn-action btn-new" form="bulkForm">Apply</button>
                </div>
            </div>
            <div class="right-controls">
                <button class="btn-action btn-filter" onclick="toggleFilter()"><span class="material-icons-outlined">filter_list</span> Filter</button>
                <button class="btn-action btn-new" onclick="openModal()"><span class="material-icons-outlined">add</span> Add New</button>
            </div>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div style="padding: 12px; background: #dcfce7; color: #166534; border-radius: 6px; margin-bottom: 20px;">Action completed successfully!</div>
        <?php endif; ?>

        
<div id="filterPanel" class="filter-panel">
    <form action="" method="GET" class="filter-form">

        <!-- Category Dropdown -->
        <div class="filter-group">
            <label>Category</label>
            <select name="category" class="form-control">
                <option value="">All Categories</option>
                <?php foreach($existing_categories as $cat): ?>
                    <option value="<?php echo $cat; ?>" <?php echo ($filter_cat == $cat) ? 'selected' : ''; ?>>
                        <?php echo $cat; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Buttons -->
        <div class="filter-actions">
            <button type="submit" class="btn-action btn-new">
                Apply
            </button>
            <a href="admin_blog.php" class="btn-action btn-filter">
                Reset
            </a>
        </div>

    </form>
</div>

        <form id="bulkForm" method="POST">
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="width:40px;"><input type="checkbox" onclick="toggleSelectAll(this)"></th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <?php while($row = $posts->fetch_assoc()): ?>
                        <tr class="blog-row">
                            <td><input type="checkbox" name="selected_ids[]" value="<?php echo $row['id']; ?>" class="row-checkbox"></td>
                            <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                            <td><span class="badge" style="background:#e0e7ff; color:#4338ca;"><?php echo htmlspecialchars($row['category']); ?></span></td>
                            <td><span class="badge badge-published"><?php echo $row['status']; ?></span></td>
                            <td style="text-align:right;">
                                <div class="action-menu">
                                    <button type="button" class="menu-btn" onclick="toggleMenu('<?php echo $row['id']; ?>')"><span class="material-icons-outlined">more_vert</span></button>
                                    <div id="menu-<?php echo $row['id']; ?>" class="menu-content">
                                        <a href="admin_blog.php?edit=<?php echo $row['id']; ?>"><span class="material-icons-outlined" style="font-size:16px; color: green">edit</span> Edit</a>
                                        <a href="admin_blog.php?del=<?php echo $row['id']; ?>" style="color:red" onclick="return confirm('Delete?')"><span class="material-icons-outlined" style="font-size:16px;">delete</span> Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </form>

        <div class="table-footer">
            <div id="tableInfo">Showing entries...</div>
            <div class="pagination-container" id="paginationControls"></div>
        </div>
    </div> 
</div>

<div id="modalOverlay" class="modal-overlay" onclick="closeModal()"></div>
<div id="activityModal" class="custom-modal">
    <div class="modal-header">
        <h2><?php echo $edit_row ? 'Edit Blog Post' : 'Add New Blog Post'; ?></h2>
        <span class="close-icon" onclick="closeModal()" style="cursor:pointer; font-size:24px;">&times;</span>
    </div>
    
    <form action="" method="POST" id="mainPostForm">
        <?php if($edit_row): ?> <input type="hidden" name="post_id" value="<?php echo $edit_row['id']; ?>"> <?php endif; ?>
        
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="<?php echo $edit_row['title'] ?? ''; ?>" required>

        <div style="display:flex; gap:20px;">
           <div style="flex:1">
    <label>Category</label>
    <select name="category" class="form-control" required>
        <option value="">-- Select Category --</option>
        <?php foreach($existing_categories as $cat): ?>
            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo (isset($edit_row['category']) && $edit_row['category'] == $cat) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($cat); ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
        </div>
        
        <label>Image</label>
        <input type="file" id="imageInput" class="form-control" accept="image/*">
        <input type="hidden" name="cropped_image" id="croppedImageData">
        <div id="previewContainer" style="margin-bottom:10px; display:<?php echo ($edit_row && $edit_row['image']) ? 'block' : 'none'; ?>;">
            <img id="croppedPreview" src="<?php echo ($edit_row && $edit_row['image']) ? 'uploads/'.$edit_row['image'] : ''; ?>" style="max-width:150px; border-radius:6px;">
        </div>
        
        <label>Content</label>
        <textarea name="content" class="form-control" rows="6" required><?php echo $edit_row['content'] ?? ''; ?></textarea>
        
        <div class="modal-footer">
            <button type="button" class="cancel-btn" onclick="closeModal()">Cancel</button>
            <button type="submit" name="<?php echo $edit_row ? 'update_post' : 'add_post'; ?>" class="save-btn">Save</button>
        </div>
    </form>
</div>

<div id="cropModal">
    <div class="modal-box">
        <h3>Crop Blog Image (16:9)</h3>
        <div class="crop-container"><img id="imageToCrop" style="max-width:100%;"></div>
        <div class="modal-footer">
            <button type="button" id="cropButton" class="btn-new btn-action" style="height:auto; padding:10px 20px;">Crop & Save</button>
        </div>
    </div>
</div>

<script>
    // MODAL LOGIC
    function openModal() {
        document.getElementById('activityModal').style.display = 'block';
        document.getElementById('modalOverlay').style.display = 'block';
    }
    function closeModal() {
        document.getElementById('activityModal').style.display = 'none';
        document.getElementById('modalOverlay').style.display = 'none';
    }

    // Auto-open if editing
    <?php if($edit_row): ?> window.onload = () => { openModal(); renderTable(); }; 
    <?php else: ?> window.onload = renderTable; <?php endif; ?>

    // UI & PAGINATION
    function toggleFilter() {
        const p = document.getElementById('filterPanel');
        p.style.display = (p.style.display === 'none' || p.style.display === '') ? 'block' : 'none';
    }
    function toggleMenu(id) {
        document.querySelectorAll('.menu-content').forEach(m => { if(m.id !== 'menu-'+id) m.classList.remove('show'); });
        document.getElementById('menu-'+id).classList.toggle('show');
    }
    window.onclick = e => { if(!e.target.closest('.action-menu')) document.querySelectorAll('.menu-content').forEach(m => m.classList.remove('show')); };

    let currentPage = 1, rowsPerPage = 10;
    const originalRows = Array.from(document.getElementsByClassName('blog-row'));

    function renderTable() {
        const startIndex = (currentPage - 1) * rowsPerPage;
        const endIndex = (rowsPerPage === -1) ? originalRows.length : Math.min(startIndex + rowsPerPage, originalRows.length);
        originalRows.forEach((row, i) => { row.style.display = (i >= startIndex && i < endIndex) ? 'table-row' : 'none'; });
        document.getElementById('tableInfo').innerText = `Showing ${startIndex + 1} to ${endIndex} of ${originalRows.length} entries`;
        renderPagination(Math.ceil(originalRows.length / rowsPerPage));
    }

   function renderPagination(totalPages) {
    const container = document.getElementById('paginationControls');
    container.innerHTML = '';

    
    
    // Hide pagination if "Show All" is selected
    if(rowsPerPage === -1) return;

    // 1. Previous Button (Chevron Left)
    let prevBtn = document.createElement('button');
    prevBtn.className = 'page-btn';
    prevBtn.innerHTML = '<span class="material-icons-outlined" style="font-size:14px;">chevron_left</span>';
    prevBtn.disabled = currentPage === 1;
    prevBtn.onclick = () => { 
        if(currentPage > 1) { 
            currentPage--; 
            renderTable(); 
        }
    };
    container.appendChild(prevBtn);

    // 2. Page Numbers
    // If no entries exist, still show page 1 as disabled or active
    let displayPages = totalPages > 0 ? totalPages : 1;
    for(let i = 1; i <= displayPages; i++) {
        let pageBtn = document.createElement('button');
        // This 'active' class creates the navy blue box background
        pageBtn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
        pageBtn.innerText = i;
        pageBtn.onclick = () => { 
            currentPage = i; 
            renderTable(); 
        };
        container.appendChild(pageBtn);
    }

    // 3. Next Button (Chevron Right)
    let nextBtn = document.createElement('button');
    nextBtn.className = 'page-btn';
    nextBtn.innerHTML = '<span class="material-icons-outlined" style="font-size:14px;">chevron_right</span>';
    // Disable if on last page or if there are no pages at all
    nextBtn.disabled = (currentPage === totalPages) || (totalPages === 0);
    nextBtn.onclick = () => { 
        if(currentPage < totalPages) { 
            currentPage++; 
            renderTable(); 
        }
    };
    container.appendChild(nextBtn);
}

    function changeEntries() { rowsPerPage = parseInt(document.getElementById('entriesSelect').value); currentPage = 1; renderTable(); }
    function toggleSelectAll(s) { document.querySelectorAll('.row-checkbox').forEach(c => c.checked = s.checked); }

    // CROPPER
    let cropper;
    const imageInput = document.getElementById('imageInput'), imageToCrop = document.getElementById('imageToCrop'), cropModal = document.getElementById('cropModal');
    imageInput.addEventListener('change', e => {
        if (e.target.files && e.target.files.length > 0) {
            const reader = new FileReader();
            reader.onload = ev => {
                imageToCrop.src = ev.target.result;
                cropModal.style.display = 'flex';
                if (cropper) cropper.destroy();
                cropper = new Cropper(imageToCrop, { aspectRatio: 16/9, viewMode: 1 });
            };
            reader.readAsDataURL(e.target.files[0]);
        }
    });
    document.getElementById('cropButton').onclick = () => {
        const canvas = cropper.getCroppedCanvas({ width: 1200, height: 675 });
        const base64 = canvas.toDataURL('image/png');
        document.getElementById('croppedImageData').value = base64;
        document.getElementById('croppedPreview').src = base64;
        document.getElementById('previewContainer').style.display = 'block';
        cropModal.style.display = 'none';
    };
    function closeCropModal() { cropModal.style.display = 'none'; if(cropper) cropper.destroy(); }
</script>