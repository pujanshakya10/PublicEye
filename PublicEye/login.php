<?php include("includes/header.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Form</title>
  <link rel="stylesheet" href="signup_login.css">
</head>
<body>
  <div class="form-container page-hero-bg">
    <form action="login_process.php" method="POST">
      <fieldset class="form-section">
        <legend>Login</legend>
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
      </fieldset>
      <button type="submit" id="loginBtn">Login</button>
      
      <!-- Tender login link -->
     <div style="margin-top: 15px; text-align: center;">
  <a href="tender_login.php">Login as Tender Account</a>
  <span>/</span>
  <a href="signup.php">Sign up</a>
</div>

    </form>
  </div>
</body>
</html>
