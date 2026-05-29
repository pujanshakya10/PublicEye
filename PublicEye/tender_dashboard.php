<?php
include("includes/header3.php");
session_start();

if (!isset($_SESSION['tender_user_id'])) {
    echo "<script>alert('Please log in first.'); window.location.href = 'tender_login.php';</script>";
    exit;
}

$tender_user_id = $_SESSION['tender_user_id'];
$contractor_name = "Contractor";

// Fetch contractor name
$sql = "SELECT field_value FROM tender_form_data 
        WHERE tender_user_id = ? AND field_label = 'Contractor Name' LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $tender_user_id);
$stmt->execute();
$stmt->bind_result($contractor_name);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tender Dashboard</title>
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
      padding: 60px 40px;
      margin: 60px auto;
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

    .cta-area {
        margin-top: 50px;
        padding: 40px;
        background: rgba(255,255,255,0.03);
        border-radius: 15px;
        border: 1px solid rgba(255,255,255,0.05);
    }

    .post-button {
      display: inline-block;
      background: linear-gradient(135deg, var(--primary), var(--accent));
      color: white;
      padding: 18px 50px;
      border: none;
      border-radius: 50px;
      text-decoration: none;
      font-size: 1.2rem;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
    }

    .post-button:hover {
      transform: translateY(-5px) scale(1.02);
      box-shadow: 0 15px 35px rgba(37, 99, 235, 0.5);
    }
  </style>
</head>
<body>
  <div class="dashboard-container page-hero-bg">
    <h2>Welcome, <?php echo htmlspecialchars($contractor_name); ?></h2>
    <p>Manage your project transparency. Keeping the public informed builds trust and ensures project success.</p>

    <div class="cta-area">
        <p style="margin-bottom: 30px; font-size: 1.1rem; color: #cbd5e1;">Have a new milestone or update to share?</p>
        <a href="tender_post.php" class="post-button">📢 Post Project Update</a>
    </div>
  </div>

  <?php include("includes/footer.php"); ?>
</body>
</html>
