<?php
// 1. Load Config (Go up one level because we are in the admin folder)
require_once '../includes/load.php';

// 2. SECURITY: Use the Admin check we created
require_admin(); 

if (isset($_POST['publish_btn'])) {
    
    // Get current Admin ID
    $author_id = $_SESSION['user_id']; 
    
    $title   = clean_input($_POST['title']);
    // Allows HTML/Quotes safely
    $content = $con->real_escape_string($_POST['content']); 
    $image   = NULL;

    // --- 3. HANDLE IMAGE UPLOAD ---
    if (isset($_FILES['post_image']) && $_FILES['post_image']['error'] === 0) {
        $img_name = $_FILES['post_image']['name'];
        $img_tmp  = $_FILES['post_image']['tmp_name'];
        $img_ext  = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($img_ext, $allowed)) {
            $new_name = "blog_" . time() . "." . $img_ext;
            
            // IMPORTANT: Save to '../uploads' so it sits in the main folder, 
            // not inside the admin folder.
            $upload_dir = '../uploads/blog/';
            $destination = $upload_dir . $new_name;
            
            // Create folder if not exists
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            if (move_uploaded_file($img_tmp, $destination)) {
                $image = $new_name;
            }
        }
    }

    // --- 4. INSERT INTO DATABASE ---
    // Note: We use 'author_id' because that is what we named the column in Step 1
    $sql = "INSERT INTO blog_posts (author_id, title, category, content, image) VALUES ('$author_id', '$title', '$category','$content', '$image')";

    if ($con->query($sql)) {
        // Success: Redirect back to blog manager
        redirect('blog.php?msg=added');
    } else {
        die("Error: " . $con->error);
    }
}
?>