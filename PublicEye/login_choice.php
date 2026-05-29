<?php
include("includes/header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login Choice</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="signup_login.css">
  <style>
    .choice-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 80vh;
      text-align: center;
    }
    
    h1 {
      color: var(--light-text);
      margin-bottom: 50px;
      font-size: 3rem;
      font-family: 'Outfit', sans-serif;
      text-shadow: 0 4px 20px rgba(0,0,0,0.5); /* Boost visibility */
    }

    .button-group {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
      justify-content: center;
    }

    /* Override button styles for card-like buttons */
    a.choice-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      width: 280px;
      height: 200px;
      padding: 30px;
      background: var(--card-bg, rgba(255, 255, 255, 0.05));
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      color: white;
      text-decoration: none;
      font-weight: 700;
      font-size: 1.5rem;
      transition: all 0.4s ease;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    a.choice-card:hover {
      transform: translateY(-10px);
      background: rgba(255, 255, 255, 0.1);
      border-color: var(--accent);
      box-shadow: 0 20px 40px rgba(14, 165, 233, 0.3);
    }
    
    .icon {
        font-size: 3rem;
        margin-bottom: 20px;
    }

  </style>
</head>
<body>
  <div class="choice-container">
    <h1>Select Login Type</h1>
    <div class="button-group">
      <a href="login.php?role=user" class="choice-card">
        <span class="icon">👤</span>
        Public User
      </a>
      <a href="tender_login.php" class="choice-card">
         <span class="icon">🏗️</span>
         Tender Holder
      </a>
    </div>
  </div>
</body>
</html>
