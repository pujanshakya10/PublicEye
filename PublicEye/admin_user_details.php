<?php
session_start();
include("includes/connect.php");
include("includes/header2.php"); // Admin Header

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    echo "<script>alert('Access Denied'); window.location.href='login.php';</script>";
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid User ID";
    exit;
}

$user_id = intval($_GET['id']);

// Fetch User Details
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "User not found.";
    exit;
}

$user = $result->fetch_assoc();

// Check if this is an admin (should not be viewable here or minimal view)
if ($user['flag'] === NULL) {
    echo "<script>alert('Cannot view admin profiles here.'); window.location.href='admin_users.php';</script>";
    exit;
}

// Handle User Deletion from this page
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $del_stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $del_stmt->bind_param("i", $user_id);
    if ($del_stmt->execute()) {
        echo "<script>alert('User deleted successfully.'); window.location.href='admin_users.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error deleting user.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Details - PublicEye Admin</title>
    <link rel="stylesheet" href="signup_login.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: var(--dark-bg);
            color: var(--light-text);
            font-family: 'Outfit', sans-serif;
        }
        .details-container {
            max-width: 800px;
            margin: 60px auto;
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: slideUp 0.6s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .header-section {
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .profile-pic {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--accent);
            margin-right: 20px;
        }
        .placeholder-pic {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #64748b, #475569);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            margin-right: 20px;
            border: 3px solid rgba(255,255,255,0.2);
        }
        .user-title h2 {
            margin: 0;
            font-size: 2rem;
            color: white;
        }
        .user-title span {
            color: #94a3b8;
            font-size: 1.1rem;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .info-item {
            background: rgba(255,255,255,0.03);
            padding: 15px;
            border-radius: 10px;
        }
        .label {
            display: block;
            color: var(--accent);
            font-size: 0.9rem;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .value {
            font-size: 1.1rem;
            color: #e2e8f0;
        }
        
        .actions {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn-back {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50px;
            transition: 0.3s;
        }
        .btn-back:hover {
            background: rgba(255,255,255,0.1);
        }
        .btn-delete {
            background: #ef4444;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .btn-delete:hover {
            background: #dc2626;
            box-shadow: 0 4px 10px rgba(239,68,68,0.3);
        }
    </style>
</head>
<body>

<div class="details-container page-hero-bg">
    <div class="header-section">
        <?php if (!empty($user['profile_picture'])): ?>
            <img src="uploads/<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Profile" class="profile-pic">
        <?php else: ?>
            <div class="placeholder-pic">
                <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
            </div>
        <?php endif; ?>
        
        <div class="user-title">
            <h2><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h2>
            <span>@<?php echo htmlspecialchars($user['username']); ?></span>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <span class="label">Email Address</span>
            <span class="value"><?php echo htmlspecialchars($user['email']); ?></span>
        </div>
        <div class="info-item">
            <span class="label">Phone Number</span>
            <span class="value"><?php echo htmlspecialchars($user['phone']); ?></span>
        </div>
        <div class="info-item" style="grid-column: 1 / -1;">
            <span class="label">Address</span>
            <span class="value"><?php echo nl2br(htmlspecialchars($user['address'])); ?></span>
        </div>
        <div class="info-item">
            <span class="label">Account Created</span>
            <span class="value"><?php echo date('F j, Y, g:i a', strtotime($user['created_at'])); ?></span>
        </div>
        <div class="info-item">
            <span class="label">User ID</span>
            <span class="value">#<?php echo $user['id']; ?></span>
        </div>
    </div>

    <div class="actions">
        <a href="admin_users.php" class="btn-back">← Back to Users</a>
        
        <form method="POST" onsubmit="return confirm('WARNING: Are you sure you want to delete this user? This action CANNOT be undone.');">
            <input type="hidden" name="delete_user" value="1">
            <button type="submit" class="btn-delete">Delete User Account</button>
        </form>
    </div>
</div>

<?php include("includes/footer.php"); ?>

</body>
</html>
