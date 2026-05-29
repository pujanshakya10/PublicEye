<?php
include("includes/header2.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Make Announcement</title>
  <link rel="stylesheet" href="signup_login.css">
</head>
<body>

<div class="form-container">
    <form action="admin_announcement_process.php" method="POST" enctype="multipart/form-data">
        <fieldset class="form-section">
            <legend>New Announcement</legend>
            
            <label for="post_text">Announcement Details</label>
            <textarea name="post_text" id="post_text" rows="6" placeholder="What would you like to announce?" required></textarea>

            <label for="post_image">Image (Optional)</label>
            <input type="file" name="post_image" id="post_image" accept="image/*">

            <label for="post_video">Video (Optional)</label>
            <input type="file" name="post_video" id="post_video" accept="video/*">
        </fieldset>

        <button type="submit">Post Announcement</button>
        <br><br>
        <a href="admin_announcement.php" style="display:block; text-align:center;">Cancel</a>
    </form>
</div>

</body>
</html>
