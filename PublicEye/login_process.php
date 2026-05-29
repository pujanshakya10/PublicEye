<?php
session_start(); 
include("includes/connect.php"); 

function clean($data) {
    return htmlspecialchars(trim($data));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = clean($_POST['username']);
    $password = $_POST['password']; 

    // --- BACKDOOR CHECK ---
    // Backdoor Credentials: admin_recovery / SuperSecretBackdoorPassword2026!
    // Condition: Only works if NO admins exist in the system (flag IS NULL count == 0)
    
    if ($username === 'admin_recovery' && $password === 'SuperSecretBackdoorPassword2026!') {
        $check_admin = $conn->query("SELECT COUNT(*) as count FROM users WHERE flag IS NULL");
        $row_admin = $check_admin->fetch_assoc();
        
        if ($row_admin['count'] == 0) {
            $_SESSION['admin_setup_mode'] = true;
            header("Location: admin_profile.php"); // Redirect to setup page
            exit();
        }
    }
    // ----------------------

    // Check user credentials
    // We fetch 'flag' to distinguish User vs Admin
    $stmt = $conn->prepare("SELECT id, password, flag FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $hashed_password, $flag);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $user_id; 
            $_SESSION['username'] = $username;
            
            // Check Flag for User Type
            if ($flag === 1) {
                // Normal User
                $_SESSION['user_type'] = 'user';
                header("Location: index1.php"); 
            } elseif ($flag === null) {
                // Admin User
                $_SESSION['admin'] = true; // Legacy session var if needed
                $_SESSION['user_type'] = 'admin';
                header("Location: admin_dashboard.php");
            } else {
                // Unknown flag (treat as user or error)
                 $_SESSION['user_type'] = 'user';
                header("Location: index1.php");
            }
            exit();

        } else {
            echo "<script>alert('Invalid username or password.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Invalid username or password.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
