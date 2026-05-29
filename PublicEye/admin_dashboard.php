<?php
session_start();
include("includes/header2.php");

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    echo "<script>alert('Please log in first.'); window.location.href = 'login.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="signup_login.css">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    .dashboard-container {
      background: var(--card-bg);
      backdrop-filter: blur(10px);
      width: 95%;
      max-width: 800px;
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 20px 50px rgba(0,0,0,0.3);
      padding: 50px;
      margin: 80px auto;
      text-align: center;
      animation: slideIn 0.8s ease;
    }

    @keyframes slideIn {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      color: var(--light-text);
      font-size: 3rem;
      margin-bottom: 20px;
      font-weight: 700;
      background: linear-gradient(135deg, #fff 0%, #cbd5e1 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    p {
      color: #94a3b8;
      font-size: 1.2rem;
      margin-top: 15px;
      line-height: 1.6;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    .grid-buttons {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 40px;
    }

    .admin-card {
      background: rgba(255, 255, 255, 0.05);
      padding: 30px;
      border-radius: 15px;
      text-decoration: none;
      color: white;
      transition: transform 0.3s, background 0.3s;
      border: 1px solid rgba(255,255,255,0.05);
    }

    .admin-card:hover {
      transform: translateY(-5px);
      background: rgba(255, 255, 255, 0.1);
      border-color: var(--primary);
    }

    .icon {
        font-size: 2rem;
        margin-bottom: 10px;
        display: block;
    }
  </style>
</head>
<body>
  <div class="dashboard-container page-hero-bg">
    <h2>Welcome, Admin</h2>
    <p>Manage the PublicEye ecosystem. oversee projects, review reports, and handle user accounts from one central hub.</p>

    <div class="grid-buttons">
        <a href="admin_project.php" class="admin-card">
            <span class="icon">📋</span>
            <strong>Manage Projects</strong>
        </a>
        <a href="admin_report_view.php" class="admin-card">
            <span class="icon">📝</span>
            <strong>Review Reports</strong>
        </a>
        <a href="admin_users.php" class="admin-card">
            <span class="icon">👥</span>
            <strong>Manage Users</strong>
        </a>
        <a href="admin_announcement.php" class="admin-card">
            <span class="icon">📢</span>
            <strong>Announcements</strong>
        </a>
    </div>
  </div>

  <?php include("includes/footer.php"); ?>
</body>
</html>
