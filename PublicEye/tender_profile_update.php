<?php
session_start();
include("includes/header3.php");
if (!isset($_SESSION['tender_user_id'])) {
    header("Location: tender_login.php");
    exit;
}

$tender_user_id = $_SESSION['tender_user_id'];
$message = "";

// Fetch current data
$stmt = $conn->prepare("SELECT project_name, username FROM tender_users WHERE id = ?");
$stmt->bind_param("i", $tender_user_id);
$stmt->execute();
$stmt->bind_result($project_name, $username);
$stmt->fetch();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_project_name = trim($_POST['project_name']);
    $new_username = trim($_POST['username']);
    $new_password = $_POST['password'];

    if(empty($new_project_name) || empty($new_username)) {
        $message = "Project Name and Username are required.";
    } else {
        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE tender_users SET project_name=?, username=?, password=? WHERE id=?");
            $update_stmt->bind_param("sssi", $new_project_name, $new_username, $hashed_password, $tender_user_id);
        } else {
            $update_stmt = $conn->prepare("UPDATE tender_users SET project_name=?, username=? WHERE id=?");
            $update_stmt->bind_param("ssi", $new_project_name, $new_username, $tender_user_id);
        }

        if ($update_stmt->execute()) {
             echo "<script>alert('Profile updated successfully!'); window.location.href='tender_profile.php';</script>";
        } else {
             $message = "Error updating profile: " . $conn->error;
        }
        $update_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Tender Profile</title>
    <link rel="stylesheet" href="signup_login.css">
</head>
<body>
<div class="form-container">
    <form method="POST" action="">
        <fieldset class="form-section">
            <legend>Update Tender Profile</legend>
            <?php if ($message): ?><p style="color:red; text-align:center;"><?php echo $message; ?></p><?php endif; ?>
            
            <label>Project Name</label>
            <input type="text" name="project_name" value="<?php echo htmlspecialchars($project_name); ?>" required>
            
            <label>Username</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
            
            <label>New Password (leave blank to keep current)</label>
            <input type="password" name="password">
            
            <button type="submit">Update details</button>
            <br><br>
            <a href="tender_profile.php" style="display:block; text-align:center; color:white;">Cancel</a>
        </fieldset>
    </form>
</div>
</body>
</html>
