<?php
session_start();
include("includes/connect.php");

// Ensure admin is logged in (basic check, can be enhanced)
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    die("Unauthorized access.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $post_text = trim($_POST['post_text']);
    $post_image = null;
    $post_video = null;

    if (empty($post_text)) {
        echo "<script>alert('Announcement text is required.'); window.history.back();</script>";
        exit;
    }

    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    // Image Upload
    if (isset($_FILES['post_image']) && $_FILES['post_image']['error'] === UPLOAD_ERR_OK) {
        $imgName = uniqid('announce_img_') . '.' . pathinfo($_FILES['post_image']['name'], PATHINFO_EXTENSION);
        if (move_uploaded_file($_FILES['post_image']['tmp_name'], $uploadDir . $imgName)) {
            $post_image = $imgName;
        }
    }

    // Video Upload
    if (isset($_FILES['post_video']) && $_FILES['post_video']['error'] === UPLOAD_ERR_OK) {
        $vidName = uniqid('announce_vid_') . '.' . pathinfo($_FILES['post_video']['name'], PATHINFO_EXTENSION);
        if (move_uploaded_file($_FILES['post_video']['tmp_name'], $uploadDir . $vidName)) {
            $post_video = $vidName;
        }
    }

    // Insert with flag = 1 and tender_user_id = NULL
    $stmt = $conn->prepare("INSERT INTO tender_project_posts (tender_user_id, post_text, post_image, post_video, flag) VALUES (NULL, ?, ?, ?, 1)");
    $stmt->bind_param("sss", $post_text, $post_image, $post_video);

    if ($stmt->execute()) {
        echo "<script>alert('Announcement posted successfully!'); window.location.href='admin_announcement.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
} else {
    header("Location: admin_announcement.php");
}
?>
