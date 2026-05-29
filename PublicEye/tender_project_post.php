<?php
session_start();
include("includes/header3.php");

if (!isset($_SESSION['tender_user_id'])) {
    header("Location: tender_login.php");
    exit;
}

$tender_user_id = $_SESSION['tender_user_id'];

// Fetch project name, profile picture, and contractor name from tender_users table
$stmt = $conn->prepare("SELECT project_name, picture, username FROM tender_users WHERE id = ?");
$stmt->bind_param("i", $tender_user_id);
$stmt->execute();
$stmt->bind_result($project_name, $picture, $contractor_name);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Project Post</title>
  <link rel="stylesheet" href="signup_login.css">
  <style>
     /* Overrides for specific elements if needed */
    .header {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
    }
    .profile-pic {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 20px;
      border: 2px solid rgba(255,255,255,0.2);
    }
    input[type="file"] {
        background: transparent;
        border: none;
        padding-left: 0;
    }
  </style>
</head>
<body>
<body>
  <div class="form-container">
    <form action="tender_project_post_process.php" method="post" enctype="multipart/form-data">
    <div class="header">
      <?php if (!empty($picture)): ?>
        <img src="uploads/<?php echo htmlspecialchars($picture); ?>" alt="Profile Picture" class="profile-pic" loading="lazy" />
      <?php else: ?>
        <div class="profile-pic" style="background-color:#ccc;"></div>
      <?php endif; ?>
    <div>
      <div style="font-size: 1.8rem; font-weight: 700; color: var(--light-text); margin-bottom: 8px;">Project Name: <?php echo htmlspecialchars($project_name); ?></div>
      <div style="font-size: 1.3rem; font-weight: 600; color: #94a3b8;">Contractor Name: <?php echo htmlspecialchars($contractor_name); ?></div>
    </div>
    </div>

    <fieldset class="form-section">
      <label for="post_text">Post Text</label>
      <textarea id="post_text" name="post_text" rows="4" placeholder="Write your post here..." required></textarea>

      <label for="post_image">Post Image</label>
      <input type="file" id="post_image" name="post_image" accept="image/*" />

      <label for="post_video">Post Video</label>
      <input type="file" id="post_video" name="post_video" accept="video/*" />
    </fieldset>

      <button type="submit">Submit Post</button>
    </form>
  </div>
</body>
</html>
