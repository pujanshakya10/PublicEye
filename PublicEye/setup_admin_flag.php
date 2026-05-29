<?php
include("includes/connect.php");

// Add 'flag' column to 'users' table
// flag = 1 : Normal User
// flag = NULL : Admin
$conn->query("ALTER TABLE users ADD COLUMN flag INT DEFAULT 1");

if ($conn->error) {
    // Ignore error if column already exists or handle gracefully
    echo "Notice: " . $conn->error . "<br>";
} else {
    echo "Added 'flag' column to users table.<br>";
}

// Optionally, update existing users to have flag = 1 if they are NULL (except if we manually want an admin)
// But strictly per instructions: "represent normal user if flag 1 if null then represent it as admin"
// So standard users SHOULD be 1.
$conn->query("UPDATE users SET flag = 1 WHERE flag IS NULL");
echo "Updated existing users to flag = 1.<br>";

$conn->close();
?>
