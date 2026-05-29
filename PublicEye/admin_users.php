<?php
include("includes/header2.php");

// Handle Deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $id = intval($_POST['user_id']);
    $type = $_POST['user_type'];

    if ($type === 'normal') {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    } else {
        $stmt = $conn->prepare("DELETE FROM tender_users WHERE id = ?");
    }

    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "<script>alert('User deleted successfully.'); window.location.href='admin_users.php';</script>";
        } else {
            echo "<script>alert('Error deleting user.');</script>";
        }
        $stmt->close();
    }
}

$normal_users = $conn->query("SELECT * FROM users WHERE flag = 1 ORDER BY created_at DESC");
$tender_users = $conn->query("SELECT * FROM tender_users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Management</title>
  <link rel="stylesheet" href="signup_login.css">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
        background-color: var(--dark-bg);
        color: var(--light-text);
        font-family: 'Outfit', sans-serif;
    }
    .wrapper {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
    }
    
    .tabs {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .tab-btn {
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 1.2rem;
        font-weight: 600;
        padding: 10px 20px;
        cursor: pointer;
        transition: all 0.3s;
        border-bottom: 3px solid transparent;
    }
    .tab-btn:hover { color: white; }
    .tab-btn.active { color: var(--accent); border-bottom-color: var(--accent); }

    .tab-content { display: none; animation: fadeIn 0.5s ease; }
    .tab-content.active { display: grid; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    .user-grid {
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }
    .user-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 20px;
        transition: transform 0.3s, box-shadow 0.3s;
        cursor: pointer; /* Clickable */
    }
    .user-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        border-color: rgba(255,255,255,0.2);
    }
    .user-header {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }
    .avatar-circle {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2rem;
        margin-right: 15px;
        color: white;
    }
    .user-info h3 { margin: 0; font-size: 1.1rem; color: white; }
    .user-info span { font-size: 0.9rem; color: #94a3b8; }
    .detail-row {
        display: flex;
        justify-content: space-between;
        font-size: 0.9rem;
        margin-bottom: 8px;
        color: #cbd5e1;
    }
    .detail-label { color: #64748b; }
    .btn-delete {
        background: transparent;
        color: #ef4444;
        border: 1px solid #ef4444;
        padding: 5px 15px;
        border-radius: 50px;
        cursor: pointer;
        font-size: 0.85rem;
        transition: all 0.2s;
        width: 100%;
        margin-top: 15px;
    }
    .btn-delete:hover { background: #ef4444; color: white; }
    .badge { font-size: 0.8rem; padding: 2px 8px; border-radius: 5px; background: var(--accent); color: white; }
    .empty-state { text-align: center; color: #64748b; padding: 40px; grid-column: 1 / -1; }
  </style>
</head>
<body>

<div class="wrapper page-hero-bg">
    <div class="tabs">
        <button class="tab-btn active" onclick="openTab(event, 'publicUsers')">Public Users</button>
        <button class="tab-btn" onclick="openTab(event, 'tenderAccounts')">Tender Accounts</button>
    </div>

    <!-- Public Users Section -->
    <div id="publicUsers" class="tab-content active user-grid">
        <?php if ($normal_users && $normal_users->num_rows > 0): ?>
            <?php while($row = $normal_users->fetch_assoc()): ?>
                <div class="user-card" onclick="window.location.href='admin_user_details.php?id=<?php echo $row['id']; ?>'">
                    <div class="user-header">
                        <?php $initial = strtoupper(substr($row['username'], 0, 1)); ?>
                        <div class="avatar-circle"><?php echo $initial; ?></div>
                        <div class="user-info">
                            <h3><?php echo htmlspecialchars($row['username']); ?></h3>
                            <span>Public User</span>
                        </div>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email:</span>
                        <span><?php echo htmlspecialchars($row['email']); ?></span>
                    </div>
                    <form method="POST" onsubmit="event.stopPropagation(); return confirm('Delete this user?');">
                        <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="user_type" value="normal">
                        <button type="button" onclick="event.stopPropagation(); if(confirm('Delete user?')) { this.form.submit(); }" class="btn-delete">Delete User</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">No public users found.</div>
        <?php endif; ?>
    </div>


    <!-- Tender Accounts Section -->
    <div id="tenderAccounts" class="tab-content user-grid">
        <?php if ($tender_users && $tender_users->num_rows > 0): ?>
            <?php while($row = $tender_users->fetch_assoc()): ?>
                <div class="user-card" onclick="window.location.href='admin_project_details.php?id=<?php echo $row['id']; ?>'">
                    <div class="user-header">
                        <div class="avatar-circle" style="background: linear-gradient(135deg, #10b981, #059669);">T</div>
                        <div class="user-info">
                            <h3><?php echo htmlspecialchars($row['project_name']); ?></h3>
                            <span>Tender Account</span>
                        </div>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Username:</span>
                        <span><?php echo htmlspecialchars($row['username']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="badge"><?php echo htmlspecialchars($row['status']); ?></span>
                    </div>
                    <form method="POST" onsubmit="event.stopPropagation(); return confirm('Delete this tender user?');">
                        <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="user_type" value="tender">
                        <button type="button" onclick="event.stopPropagation(); if(confirm('Delete account?')) { this.form.submit(); }" class="btn-delete">Delete Account</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">No tender users found.</div>
        <?php endif; ?>
    </div>

</div>

<script>
    function openTab(evt, tabName) {
        var i, tabContent, tabBtn;
        tabContent = document.getElementsByClassName("tab-content");
        for (i = 0; i < tabContent.length; i++) { tabContent[i].classList.remove("active"); }
        tabBtn = document.getElementsByClassName("tab-btn");
        for (i = 0; i < tabBtn.length; i++) { tabBtn[i].classList.remove("active"); }
        document.getElementById(tabName).classList.add("active");
        evt.currentTarget.classList.add("active");
    }
</script>

<?php include("includes/footer.php"); ?>
</body>
</html>
