<?php
echo "Testing MySQL connections...\n\n";

$host = 'localhost';
$username = 'root';
$passwords = ['', 'root', 'admin', 'password', '123456', '123qwe'];

foreach ($passwords as $password) {
    echo "Trying password: '" . ($password === '' ? '(blank)' : $password) . "' ... ";
    
    $connection = @mysqli_connect($host, $username, $password);
    
    if ($connection) {
        echo "SUCCESS!\n";
        echo "Connected with password: '" . ($password === '' ? '(blank)' : $password) . "'\n";
        mysqli_close($connection);
        
        // Update config.php with the working password
        $config_content = file_get_contents('config.php');
        $config_content = preg_replace("/\\\$password = '[^']*';/", "\$password = '$password';", $config_content);
        file_put_contents('config.php', $config_content);
        
        echo "Config file updated successfully!\n";
        break;
    } else {
        echo "FAILED\n";
    }
}

echo "\nTest completed.\n";
?>