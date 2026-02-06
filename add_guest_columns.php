<?php
// Run this script from the project folder: php add_guest_columns.php
$host = 'localhost';
$user = 'root';
$pass = '123qwe';
$db   = 'mcd_order_system';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error . "\n");
}

$columns = [
    "guest_token VARCHAR(64) DEFAULT NULL",
    "guest_name VARCHAR(150) DEFAULT NULL",
    "guest_email VARCHAR(200) DEFAULT NULL"
];

foreach ($columns as $col) {
    $sql = "ALTER TABLE orders ADD COLUMN $col";
    if ($conn->query($sql) === TRUE) {
        echo "Added: $col\n";
    } else {
        // If column exists, ignore error
        if (stripos($conn->error, 'Duplicate') !== false || stripos($conn->error, 'already exists') !== false) {
            echo "Already exists, skipping: $col\n";
        } else {
            echo "Error adding $col: " . $conn->error . "\n";
        }
    }
}

// Ensure user_id allows NULL (already done earlier, but run again safely)
$sql = "ALTER TABLE orders MODIFY user_id INT";
if ($conn->query($sql) === TRUE) {
    echo "Ensured user_id allows NULL\n";
} else {
    if (stripos($conn->error, 'Duplicate') !== false) {
        // noop
    } else {
        echo "Error modifying user_id: " . $conn->error . "\n";
    }
}

$conn->close();
echo "Done.\n";
?>