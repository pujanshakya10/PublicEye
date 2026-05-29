<?php
include("includes/header2.php");

// Handle Delete Action
if(isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $stmt = $conn->prepare("DELETE FROM tender_project_posts WHERE id = ? AND flag = 1");
    $stmt->bind_param("i", $delete_id);
    if($stmt->execute()) {
        echo "<script>alert('Announcement deleted successfully.'); window.location.href='admin_announcement.php';</script>";
    } else {
        echo "<script>alert('Error deleting announcement.');</script>";
    }
    $stmt->close();
}

// Fetch Announcements
$result = $conn->query("SELECT * FROM tender_project_posts WHERE flag = 1 ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Announcements</title>
  <link rel="stylesheet" href="signup_login.css">
  <style>
    .announcement-container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 20px;
    }
    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding-bottom: 20px;
    }
    .btn-announce {
        background: linear-gradient(135deg, var(--primary), var(--accent));
        color: white;
        padding: 10px 25px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: transform 0.2s;
    }
    .btn-announce:hover {
        transform: scale(1.05);
    }
    
    .card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        position: relative;
    }
    .post-text {
        font-size: 1.1rem;
        color: var(--light-text);
        margin-bottom: 15px;
        white-space: pre-wrap;
    }
    .media-container img, .media-container video {
        max-width: 100%;
        max-height: 400px;
        border-radius: 10px;
        margin-top: 10px;
    }
    .meta {
        font-size: 0.85rem;
        color: #94a3b8;
        margin-top: 15px;
    }


    /* Kebab Menu Styles */
    .menu-container {
        position: absolute;
        top: 20px;
        right: 20px;
    }
    .menu-dot {
        background: transparent;
        border: none;
        color: #ddd;
        font-size: 24px;
        cursor: pointer;
        padding: 0 10px;
        line-height: 1;
    }
    .menu-dot:hover {
        color: white;
    }
    .dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: 30px;
        background: #1e293b;
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 8px;
        padding: 5px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        z-index: 100;
        min-width: 120px;
    }
    .dropdown-menu.show {
        display: block;
    }
    .dropdown-menu button {
        background: transparent;
        border: none;
        color: #ef4444; /* Red color for delete action */
        width: 100%;
        text-align: left;
        padding: 8px 12px;
        cursor: pointer;
        font-size: 0.9rem;
        border-radius: 4px;
    }
    .dropdown-menu button:hover {
        background: rgba(255, 255, 255, 0.1);
    }
  </style>
</head>
<body>

<div class="announcement-container page-hero-bg">
    <div class="top-bar">
        <h2>Announcements</h2>
        <a href="admin_announcement_post.php" class="btn-announce">+ Announce</a>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="card">
                <!-- Kebab Menu -->
                <div class="menu-container">
                    <button class="menu-dot" onclick="toggleDropdown(this)" title="Options">&#8942;</button>
                    <div class="dropdown-menu">
                        <form method="POST" onsubmit="return confirm('Delete this announcement?');" style="margin:0;">
                            <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </div>
                </div>
                
                <div class="post-text"><?php echo htmlspecialchars($row['post_text']); ?></div>
                
                <?php if (!empty($row['post_image'])): ?>
                    <div class="media-container">
                        <img src="uploads/<?php echo htmlspecialchars($row['post_image']); ?>" alt="Announcement Image">
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($row['post_video'])): ?>
                    <div class="media-container">
                        <video controls>
                            <source src="uploads/<?php echo htmlspecialchars($row['post_video']); ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                <?php endif; ?>

                <div class="meta">Posted on: <?php echo date("F j, Y, g:i a", strtotime($row['created_at'])); ?></div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; color: #94a3b8;">No announcements yet.</p>
    <?php endif; ?>
</div>

<script>
    function toggleDropdown(btn) {
        // Close all other dropdowns
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            if (menu !== btn.nextElementSibling) {
                menu.classList.remove('show');
            }
        });
        
        // Toggle the clicked one
        btn.nextElementSibling.classList.toggle('show');
        
        // Stop bubbling
        event.stopPropagation();
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function() {
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    });

    // Prevent closing when clicking inside the menu
    document.querySelectorAll('.dropdown-menu').forEach(menu => {
        menu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
</script>

</body>
</html>
<?php $conn->close(); ?>
