<?php

session_start();

// Admin session check
if (!isset($_SESSION['admin']) && !isset($_SESSION['username'])) { // diligent check based on login_process.php
   header("Location: login.php");
   exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $tender_user_id = intval($_GET['id']);
} else {
    // Fallback or error if no ID provided
     header("Location: admin_project.php");
     exit;
}

include("includes/header2.php");
include("includes/connect.php");

// Fetch project info and contractor name from tender_users table
$stmt = $conn->prepare("SELECT project_name, picture FROM tender_users WHERE id = ?");
$stmt->bind_param("i", $tender_user_id);
$stmt->execute();
$stmt->bind_result($project_name, $picture);
$stmt->fetch();
$stmt->close();

// Fetch contractor name from tender_form_data table
$contractor_name = '';
$stmt2 = $conn->prepare("SELECT field_value FROM tender_form_data WHERE tender_user_id = ? AND field_label = 'Contractor Name' LIMIT 1");
$stmt2->bind_param("i", $tender_user_id);
$stmt2->execute();
$stmt2->bind_result($contractor_name);
$stmt2->fetch();
$stmt2->close();

// Fetch all posts
$postStmt = $conn->prepare("SELECT id, post_text, post_image, post_video, created_at FROM tender_project_posts WHERE tender_user_id = ? ORDER BY created_at DESC");
$postStmt->bind_param("i", $tender_user_id);
$postStmt->execute();
$postResult = $postStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Project Posts - Admin View</title>
  <link rel="stylesheet" href="signup_login.css">
  <!-- Import Outfit Font -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #2563eb;
      --accent: #0ea5e9;
      --dark-bg: #0f172a;
      --card-bg: rgba(255, 255, 255, 0.05);
      --light-text: #f8fafc;
    }

    body {
        margin: 0;
        padding-top: 0;
        background-color: var(--dark-bg);
        color: var(--light-text);
        font-family: 'Outfit', sans-serif;
    }

    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 30px;
    }
    
    h1 a {
      color: var(--light-text);
      text-decoration: none;
      font-family: 'Outfit', sans-serif;
      text-shadow: 0 2px 10px rgba(0,0,0,0.5); 
    }
    
    h1 {
      text-align: center;
      margin-bottom: 40px;
    }

    .post {
      background: var(--card-bg, rgba(255,255,255,0.05));
      backdrop-filter: blur(10px);
      padding: 30px;
      margin-bottom: 30px;
      border-radius: 20px;
      border: 1px solid rgba(255,255,255,0.1);
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .post-header {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
      position: relative;
    }

    .profile-pic {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 15px;
      border: 2px solid var(--accent);
    }

    .project-info {
      display: flex;
      flex-direction: column;
    }

    .project-name a {
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--light-text);
      text-decoration: none;
    }

    .contractor-name {
      font-size: 1rem;
      color: #94a3b8;
      font-weight: 500;
    }
    
    .contractor-name a {
        color: #94a3b8;
        text-decoration: none;
    }

    .post-text {
      font-size: 1.1rem;
      color: var(--light-text); 
      margin-bottom: 20px;
      white-space: pre-wrap;
      line-height: 1.6;
    }

    .post-media {
      margin-bottom: 20px;
    }

    .post-media img,
    .post-media video {
      max-width: 100%;
      max-height: 500px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      border: 1px solid rgba(255,255,255,0.1);
    }

    .post-footer {
      display: flex;
      justify-content: flex-start;
      align-items: center;
      border-top: 1px solid rgba(255,255,255,0.1);
      padding-top: 20px;
      font-size: 0.95rem;
    }

    .counts {
      display: flex;
      gap: 20px;
      color: #94a3b8;
      font-weight: 500;
    }
    
    .back-btn-container {
        margin-bottom: 20px;
    }
    
    .button-back {
        display: inline-block;
        padding: 10px 20px;
        background: rgba(255,255,255,0.1);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        transition: background 0.3s;
    }
    .button-back:hover {
        background: rgba(255,255,255,0.2);
    }

  </style>
</head>
<body>
  <div class="container">
    <div class="back-btn-container">
        <a href="admin_project_details.php?id=<?php echo $tender_user_id; ?>" class="button-back">&larr; Back to Project Details</a>
    </div>

    <h1><a href="admin_project_details.php?id=<?php echo $tender_user_id; ?>" style="color: inherit; text-decoration: none;">Posts of Project: <?php echo htmlspecialchars($project_name); ?></a></h1>

    <?php if ($postResult->num_rows === 0): ?>
        <p style="text-align:center; color:#94a3b8;">No posts found for this project.</p>
    <?php endif; ?>

    <?php while ($post = $postResult->fetch_assoc()): ?>
      <?php
        $post_id = $post['id'];

        $likeCount = 0;
        $commentCount = 0;

        $likeStmt = $conn->prepare("SELECT COUNT(*) FROM post_likes WHERE post_id = ?");
        $likeStmt->bind_param("i", $post_id);
        $likeStmt->execute();
        $likeStmt->bind_result($likeCount);
        $likeStmt->fetch();
        $likeStmt->close();

        $commentStmt = $conn->prepare("SELECT COUNT(*) FROM post_comments WHERE post_id = ?");
        $commentStmt->bind_param("i", $post_id);
        $commentStmt->execute();
        $commentStmt->bind_result($commentCount);
        $commentStmt->fetch();
        $commentStmt->close();
      ?>

      <div class="post">
        <div class="post-header">
          <?php if (!empty($picture)): ?>
            <a href="admin_project_details.php?id=<?php echo $tender_user_id; ?>" style="display:inline-block;">
              <img src="uploads/<?php echo htmlspecialchars($picture); ?>" class="profile-pic" alt="Profile">
            </a>
          <?php else: ?>
            <a href="admin_project_details.php?id=<?php echo $tender_user_id; ?>" style="display:inline-block;">
              <div class="profile-pic" style="background-color: #333;"></div>
            </a>
          <?php endif; ?>

          <div class="project-info">
            <div class="project-name"><a href="admin_project_details.php?id=<?php echo $tender_user_id; ?>"><?php echo htmlspecialchars($project_name); ?></a></div>
            <div class="contractor-name">Contractor Name: <a href="admin_project_details.php?id=<?php echo $tender_user_id; ?>"><?php echo htmlspecialchars($contractor_name); ?></a></div>
          </div>

          <div class="post-date" style="margin-left:auto; color:#94a3b8; font-size:0.9rem;">
            <?php
              $date = new DateTime($post['created_at'], new DateTimeZone('Asia/Kathmandu'));
              $now = new DateTime('now', new DateTimeZone('Asia/Kathmandu'));
              $diff = $now->diff($date);

              if ($diff->y > 0) {
                  echo $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
              } elseif ($diff->m > 0) {
                  echo $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
              } elseif ($diff->d > 0) {
                  echo $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
              } elseif ($diff->h > 0) {
                  echo $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
              } elseif ($diff->i > 0) {
                  echo $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
              } else {
                  echo 'Just now';
              }
            ?>
          </div>

        </div>

        <div class="post-text"><?php echo nl2br(htmlspecialchars($post['post_text'])); ?></div>

        <div class="post-media">
          <?php if (!empty($post['post_image'])): ?>
            <img src="uploads/<?php echo htmlspecialchars($post['post_image']); ?>" alt="Post Image">
          <?php endif; ?>
          <?php if (!empty($post['post_video'])): ?>
            <video controls>
              <source src="uploads/<?php echo htmlspecialchars($post['post_video']); ?>" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          <?php endif; ?>
        </div>

        <div class="post-footer">
          <div class="counts">
            <span class="like-count">👍 <?php echo $likeCount; ?> Likes</span>
            <span class="comment-count">💬 <?php echo $commentCount; ?> Comments</span>
          </div>
          <!-- Admin View - No interaction buttons -->
        </div>
      </div>
    <?php endwhile; ?>

  </div>
</body>
</html>

<?php
$conn->close();
?>
