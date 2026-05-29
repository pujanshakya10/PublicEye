<?php
session_start();
include("includes/header1.php");
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch current data
$stmt = $conn->prepare("SELECT first_name, last_name, phone, email, username, address FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($first_name, $last_name, $phone, $email, $username, $address);
$stmt->fetch();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_first_name = trim($_POST['first_name']);
    $new_last_name = trim($_POST['last_name']);
    $new_phone = trim($_POST['phone']);
    $new_email = trim($_POST['email']);
    $new_username = trim($_POST['username']);
    $new_address = trim($_POST['address']);
    $new_password = $_POST['password'];

    // Basic Validation
    if(empty($new_first_name) || empty($new_last_name) || empty($new_username) || empty($new_email)) {
        $message = "Please fill in all required fields.";
    } else {
        if (!empty($new_password)) {
            // Update with password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE users SET first_name=?, last_name=?, phone=?, email=?, username=?, address=?, password=? WHERE id=?");
            $update_stmt->bind_param("sssssssi", $new_first_name, $new_last_name, $new_phone, $new_email, $new_username, $new_address, $hashed_password, $user_id);
        } else {
            // Update without password
            $update_stmt = $conn->prepare("UPDATE users SET first_name=?, last_name=?, phone=?, email=?, username=?, address=? WHERE id=?");
            $update_stmt->bind_param("ssssssi", $new_first_name, $new_last_name, $new_phone, $new_email, $new_username, $new_address, $user_id);
        }

        if ($update_stmt->execute()) {
             echo "<script>alert('Profile updated successfully!'); window.location.href='user_profile.php';</script>";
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
    <title>Update Profile</title>
    <link rel="stylesheet" href="signup_login.css">
</head>
<body>
<div class="form-container">
    <form method="POST" action="">
        <fieldset class="form-section">
            <legend>Update Profile</legend>
            <?php if ($message): ?><p style="color:red; text-align:center;"><?php echo $message; ?></p><?php endif; ?>
            
            <label>First Name</label>
            <input type="text" name="first_name" value="<?php echo htmlspecialchars($first_name); ?>" required>
            
            <label>Last Name</label>
            <input type="text" name="last_name" value="<?php echo htmlspecialchars($last_name); ?>" required>
            
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
            
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            
            <label>Address</label>
            <input type="text" name="address" value="<?php echo htmlspecialchars($address); ?>">
            
            <label>Username</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
            
            <label>New Password (leave blank to keep current)</label>
            <input type="password" name="password">
            
            <button type="submit">Update details</button>
            <br><br>
            <a href="user_profile.php" style="display:block; text-align:center; color:white;">Cancel</a>
        </fieldset>
    </form>
</div>
</body>
</html>
