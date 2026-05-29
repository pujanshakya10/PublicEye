<?php
session_start();
include("includes/header1.php");


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Anonymous Reporting</title>
  <link rel="stylesheet" href="signup_login.css">
  <style>
    /* Specific overrides */
    h2 {
        color: var(--light-text);
        text-align: center;
        margin-bottom: 20px;
        font-family: 'Outfit', sans-serif;
    }
    input[type="file"] {
        background: transparent;
        border: none;
        padding-left: 0;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <form action="report_anonymous_process.php" method="post" enctype="multipart/form-data">
    <h2>Anonymous Report</h2>
      <fieldset class="form-section">
      <label for="report_text">Report Text</label>
      <textarea id="report_text" name="report_text" rows="4" placeholder="Write your report here..." required></textarea>

      <label for="report_image">Report Image</label>
      <input type="file" id="report_image" name="report_image" accept="image/*" />

      <label for="report_video">Report Video</label>
      <input type="file" id="report_video" name="report_video" accept="video/*" />
      </fieldset>

      <button type="submit">Submit Report</button>
    </form>
  </div>
</body>
</html>
