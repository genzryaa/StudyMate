<?php
// 1. Load Config (Go up one level)
require_once '../includes/load.php';

// 2. SECURITY CHECK: Ensure it is an Admin
// (This replaces your manual check and require_user)
require_admin(); 

// 3. Load Admin Layouts
include_once 'layouts/header.php';  // The specific Admin Header
include_once 'layouts/sidebar.php'; // The specific Admin Sidebar
?>

<link rel="stylesheet" href="../assets/css/style.css">

<style>
    /* Inline styles to make the form look professional */
    .create-post-container {
        background: white;
        padding: 40px;
        border-radius: 12px;
        max-width: 800px;
        margin: 0 auto; /* Centers the form */
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    
    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        border-bottom: 1px solid #eee;
        padding-bottom: 20px;
    }
    
    .form-header h1 { margin: 0; color: #0d3b66; }
    
    .back-link {
        text-decoration: none;
        color: #666;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .back-link:hover { color: #0d3b66; }

    .form-group { margin-bottom: 20px; }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }
    
    .form-group input[type="text"],
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 15px;
        font-family: inherit;
        transition: border-color 0.2s;
    }
    
    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #0d3b66;
        outline: none;
    }

    .publish-btn {
        background: #0d3b66;
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.2s;
    }
    .publish-btn:hover { background: #082d4f; }
</style>

<div class="admin-content">
    
    <div class="create-post-container">
        
        <div class="form-header">
            <h1>Write a New Post</h1>
            <a href="blog.php" class="back-link">
                <span class="material-icons-outlined">arrow_back</span>
                Back to List
            </a>
        </div>

        <form action="save_post.php" method="POST" enctype="multipart/form-data" class="blog-form">
            
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" placeholder="e.g., Exam Schedule Update" required>
            </div>

            <div class="form-group">
                <label>Cover Image (Optional)</label>
                <input type="file" name="post_image" accept="image/*" style="padding:10px;">
            </div>

            <div class="form-group">
                <label>Content</label>
                <textarea name="content" rows="15" placeholder="Type your update here..." required></textarea>
            </div>

            <div style="text-align: right;">
                <button type="submit" name="publish_btn" class="publish-btn">Publish Post</button>
            </div>

        </form>
    </div>

</div>

</body>
</html>