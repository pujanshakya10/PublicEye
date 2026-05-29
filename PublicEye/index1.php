<?php
session_start();
include("includes/header1.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in first.'); window.location.href = 'login.php';</script>";
    exit;
}

if (!isset($_SESSION['user_type'])) {
    $_SESSION['user_type'] = 'user';
}

$user_id = $_SESSION['user_id'];
$full_name = "User";

// Fetch full name
$sql = "SELECT first_name, last_name FROM users WHERE id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($first_name, $last_name);
if ($stmt->fetch()) {
    $full_name = $first_name . ' ' . $last_name;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>User Dashboard</title>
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
      box-shadow: 0 20px 50px rgba(0,0,0,0.3);
      padding: 60px 40px;
      margin: 80px auto;
      text-align: center;
      animation: slideIn 0.8s ease;
      border: 1px solid rgba(255,255,255,0.1);
      color: var(--light-text);
    }

    @keyframes slideIn {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      color: white;
      font-size: 3rem;
      margin-bottom: 20px;
      font-weight: 700;
    }

    p {
      color: #94a3b8;
      font-size: 1.2rem;
      margin-top: 15px;
      line-height: 1.6;
    }

    .cta-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 30px;
        margin-top: 50px;
    }

    .action-card {
        background: rgba(255,255,255,0.05);
        padding: 30px;
        border-radius: 15px;
        text-decoration: none;
        color: white;
        transition: 0.3s;
        border: 1px solid rgba(255,255,255,0.05);
    }

    .action-card:hover {
        transform: translateY(-5px);
        background: rgba(255,255,255,0.1);
        border-color: var(--primary);
    }

    .action-card h3 {
        margin-bottom: 10px;
        font-size: 1.4rem;
    }
    
    .action-card p {
        font-size: 0.9rem;
        margin-top: 5px;
    }
  </style>
</head>
<body>
  <div class="dashboard-container page-hero-bg">
    <h2>Welcome, <?php echo htmlspecialchars($full_name); ?></h2>
    <p>Empowering you to oversee public projects in your community. Your oversight ensures transparency and proper utilization of resources.</p>

    <div class="cta-container">
        <a href="project.php" class="action-card">
            <h3>📂 View Projects</h3>
            <p>Explore ongoing infrastructure, updates, and verify progress.</p>
        </a>
        <a href="report.php" class="action-card">
            <h3>🚩 Report Issue</h3>
            <p>Found something wrong? Submit a report anomalously or openly.</p>
        </a>
    </div>
  </div>

  <?php include("includes/footer.php"); ?>
</body>
</html>
