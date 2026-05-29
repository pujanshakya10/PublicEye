<?php
session_start();
include("includes/header1.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Report Options</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="signup_login.css">
  <style>
    body {
       min-height: 100vh;
       display: flex;
       flex-direction: column;
       align-items: center;
       /* Background handled by include.css/signup_login.css defaults */
    }

    .dashboard-container {
       background: var(--card-bg, rgba(255, 255, 255, 0.05));
       backdrop-filter: blur(10px);
       width: 95%;
       max-width: 800px;
       border-radius: 20px;
       box-shadow: 0 10px 40px rgba(0,0,0,0.3);
       padding: 50px 30px;
       margin-top: 80px;
       text-align: center;
       animation: slideIn 0.8s ease;
       border: 1px solid rgba(255,255,255,0.1);
       color: var(--light-text, #f8fafc);
    }

    @keyframes slideIn {
       from { opacity: 0; transform: translateY(40px); }
       to { opacity: 1; transform: translateY(0); }
    }

    h1 {
       color: white; /* Explicitly white */
       font-family: 'Outfit', sans-serif;
       font-size: 2.2rem;
       margin-bottom: 40px;
       font-weight: 700;
    }

    .report-options {
       display: flex;
       justify-content: center;
       gap: 30px;
       flex-wrap: wrap;
    }

    a.option-card {
       flex: 1;
       min-width: 250px;
       padding: 30px;
       background: rgba(255,255,255,0.03);
       border: 1px solid rgba(255,255,255,0.1);
       border-radius: 15px;
       text-decoration: none;
       color: var(--light-text);
       transition: all 0.3s ease;
       display: flex;
       flex-direction: column;
       align-items: center;
       justify-content: center;
    }

    a.option-card:hover {
       background: rgba(255,255,255,0.08);
       transform: translateY(-5px);
       box-shadow: 0 10px 25px rgba(0,0,0,0.2);
       border-color: var(--accent, #0ea5e9);
    }

    .option-title {
       font-size: 1.5rem;
       font-weight: 600;
       margin-bottom: 10px;
       color: var(--accent, #0ea5e9);
    }

    .option-desc {
       font-size: 0.95rem;
       color: #94a3b8;
       line-height: 1.5;
    }
  </style>
</head>
<body>
  <div class="dashboard-container page-hero-bg">
    <h1>Select Report Type</h1>
    
    <div class="report-options">
      <a href="report_normal.php?type=normal" class="option-card">
        <span class="option-title">Normal Report</span>
        <span class="option-desc">File a report with your details. You may be contacted for more information.</span>
      </a>

      <a href="report_anonymous.php?type=anonymous" class="option-card">
        <span class="option-title">Anonymous Report</span>
        <span class="option-desc">File a report without revealing your identity. Safer but we cannot contact you back.</span>
      </a>
    </div>
  </div>
</body>
</html>
