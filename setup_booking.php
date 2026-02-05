<?php
require_once 'config.php';

// Clear existing tables and create exactly 20 tables
$stmt = $pdo->prepare("DELETE FROM tables");
$stmt->execute();

// Create exactly 20 tables
$tables_data = [];
for ($i = 1; $i <= 20; $i++) {
    $table_number = "T" . str_pad($i, 2, '0', STR_PAD_LEFT);
    $capacity = ($i <= 10) ? 4 : (($i <= 15) ? 6 : 8); // Mix of 4, 6, and 8 seaters
    $location = ($i <= 10) ? 'indoor' : (($i <= 15) ? 'outdoor' : 'vip');
    $status = 'available';
    
    $tables_data[] = "('$table_number', $capacity, '$location', '$status')";
}

$insert_sql = "INSERT INTO tables (table_number, capacity, location, status) VALUES " . implode(',', $tables_data);
$stmt = $pdo->prepare($insert_sql);
if ($stmt->execute()) {
    echo "Created exactly 20 tables successfully!\n";
    
    // Show table distribution
    echo "\nTable Distribution:\n";
    echo "10 tables (4-seaters) - Indoor\n";
    echo "5 tables (6-seaters) - Outdoor\n"; 
    echo "5 tables (8-seaters) - VIP\n";
    echo "Total: 20 tables\n";
} else {
    echo "Error creating tables\n";
}

echo "\nBooking system updated with 20 tables!\n";
?>