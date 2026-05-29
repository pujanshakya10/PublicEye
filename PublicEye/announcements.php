<?php
session_start();

// Determine which header to load
if (isset($_SESSION['username']) && $_SESSION['username'] === 'admin') {
    include("includes/header2.php");
} elseif (isset($_SESSION['tender_user_id'])) {
    include("includes/header3.php");
} else {
    // Normal user or not logged in
    include("includes/header1.php");
}

include_once("includes/connect.php");

// Fetch Announcements
$result = $conn->query("SELECT * FROM tender_project_posts WHERE flag = 1 ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Public Announcements</title>
  <link rel="stylesheet" href="signup_login.css">
  <style>
    .announcement-list {
        max-width: 800px;
        margin: 50px auto;
        padding: 20px;
    }
    .announcement-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        animation: fadeIn 0.6s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .badge {
        display: inline-block;
        background: var(--accent);
        color: white;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .content-text {
        font-size: 1.2rem;
        line-height: 1.6;
        color: var(--light-text);
        margin-bottom: 20px;
        white-space: pre-wrap;
    }
    .media-wrapper {
        margin-top: 20px;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .media-wrapper img, .media-wrapper video {
        width: 100%;
        display: block;
    }
    .timestamp {
        margin-top: 20px;
        font-size: 0.9rem;
        color: #94a3b8;
        text-align: right;
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 10px;
    }
    h1 {
        text-align: center;
        color: white;
        margin-bottom: 40px;
        font-family: 'Outfit', sans-serif;
    }
  </style>
</head>
<body>

<div class="announcement-list page-hero-bg">
    <h1>📢 Important Announcements</h1>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="announcement-card">
                <span class="badge">Official Announcement</span>
                <div class="content-text"><?php echo htmlspecialchars($row['post_text']); ?></div>

                <?php if (!empty($row['post_image'])): ?>
                    <div class="media-wrapper">
                        <img src="uploads/<?php echo htmlspecialchars($row['post_image']); ?>" alt="Image">
                    </div>
                <?php endif; ?>

                <?php if (!empty($row['post_video'])): ?>
                    <div class="media-wrapper">
                        <video controls>
                            <source src="uploads/<?php echo htmlspecialchars($row['post_video']); ?>" type="video/mp4">
                        </video>
                    </div>
                <?php endif; ?>

                <div class="timestamp">
                    Posted on <?php echo date("F j, Y, g:i a", strtotime($row['created_at'])); ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; color:#94a3b8; font-size:1.2rem;">No announcements at this time.</p>
    <?php endif; ?>
</div>

</body>
</html>
<?php $conn->close(); ?>
