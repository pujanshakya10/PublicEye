<?php
include("includes/connect.php");

// 1. Add 'flag' column if it doesn't exist
$flag_check = $conn->query("SHOW COLUMNS FROM tender_project_posts LIKE 'flag'");
if ($flag_check->num_rows == 0) {
    if ($conn->query("ALTER TABLE tender_project_posts ADD COLUMN flag INT DEFAULT NULL")) {
        echo "Added 'flag' column.<br>";
    } else {
        echo "Error adding 'flag' column: " . $conn->error . "<br>";
    }
} else {
    echo "'flag' column already exists.<br>";
}

// 2. Modify 'tender_user_id' to be NULLABLE
if ($conn->query("ALTER TABLE tender_project_posts MODIFY COLUMN tender_user_id INT NULL")) {
    echo "Modified 'tender_user_id' to be NULLABLE.<br>";
} else {
    echo "Error modifying 'tender_user_id': " . $conn->error . "<br>";
}

$conn->close();
?>
