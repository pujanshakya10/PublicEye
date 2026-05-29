<?php
session_start();
include("includes/header2.php");

$message = "";

// --- SETUP MODE (Triggered by Backdoor) ---
if (isset($_SESSION['admin_setup_mode']) && $_SESSION['admin_setup_mode'] === true) {
    // ... (Keep existing setup mode logic) ...
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_admin'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        if (empty($username) || empty($password)) {
            $message = "Username and Password are required.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, flag) VALUES (?, ?, NULL)");
            $stmt->bind_param("ss", $username, $hashed);
            
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['username'] = $username;
                $_SESSION['user_type'] = 'admin';
                $_SESSION['admin'] = true;
                unset($_SESSION['admin_setup_mode']);
                echo "<script>alert('Admin account created! Logged in.'); window.location.href='admin_dashboard.php';</script>";
            } else {
                $message = "Error creating admin: " . $conn->error;
            }
        }
    }
?>
    <div class="form-container page-hero-bg">
        <form method="POST" action="">
            <fieldset class="form-section">
                <legend style="color:#ef4444;">⚠ INITIAL ADMIN SETUP</legend>
                <div style="background: rgba(239,68,68,0.2); padding: 10px; border-radius: 5px; margin-bottom: 20px; color: #fca5a5;">
                    System detected NO administrators. Use this form to create the first admin account.
                </div>
                <?php if ($message): ?><p style="color:red; text-align:center;"><?php echo $message; ?></p><?php endif; ?>
                <label>Set Admin Username</label>
                <input type="text" name="username" required>
                <label>Set Admin Password</label>
                <input type="text" name="password" required>
                <button type="submit" name="create_admin">Create Admin Account</button>
            </fieldset>
        </form>
    </div>
<?php
    exit;
}

// --- NORMAL ADMIN PROFILE MODE ---
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$admin_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$stmt->bind_result($current_username);
$stmt->fetch();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_admin'])) {
    $new_username = trim($_POST['username']);
    $new_password = $_POST['password'];

    if (empty($new_username)) {
        $message = "Username is required.";
    } else {
        if (!empty($new_password)) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username=?, password=? WHERE id=?");
            $stmt->bind_param("ssi", $new_username, $hashed, $admin_id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username=? WHERE id=?");
            $stmt->bind_param("si", $new_username, $admin_id);
        }

        if ($stmt->execute()) {
             $_SESSION['username'] = $new_username;
             echo "<script>alert('Profile updated successfully!'); window.location.href='admin_dashboard.php';</script>";
        } else {
             $message = "Error updating profile: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Profile</title>
    <link rel="stylesheet" href="signup_login.css">
</head>
<body>

<div class="form-container page-hero-bg">
    <div style="width: 90%; max-width: 700px;"> <!-- Wrapper to align separate forms -->
        
        <!-- Update Credentials Form -->
        <form method="POST" action="" style="width: 100%; box-shadow: none; padding-bottom: 20px;">
            <fieldset class="form-section">
                <legend>Admin Profile</legend>
                <p style="text-align:center; color:#94a3b8; margin-bottom:20px;">Use this form to update your administrator credentials.</p>
                
                <?php if ($message): ?><p style="color:red; text-align:center;"><?php echo $message; ?></p><?php endif; ?>
                
                <label>Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($current_username ?? ''); ?>" required>
                
                <label>New Password (leave blank to keep current)</label>
                <input type="password" name="password">
                
                <button type="submit" name="update_admin">Update Credentials</button>
            </fieldset>
        </form>

        <!-- Separate Logout Form -->
        <form action="logout.php" method="POST" style="width: 100%; box-shadow: none; background: transparent; border: none; padding: 0;">
            <button type="submit" style="background: linear-gradient(135deg, #ef4444, #b91c1c); margin-top: 10px;">Logout</button>
        </form>
    
    </div>
</div>

</body>
</html>
