<?php
$conn = new mysqli('localhost', 'root', '123qwe', 'mcd_order_system');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$sql = 'ALTER TABLE orders MODIFY user_id INT;';
if ($conn->query($sql) === TRUE) {
    echo 'SUCCESS: Table orders modified successfully - user_id now allows NULL values for guest orders';
} else {
    echo 'ERROR: ' . $conn->error;
}

$conn->close();
?>
