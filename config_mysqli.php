<?php
$host = 'localhost';
$username = 'root';
$password = '123qwe';
$dbname = 'mcd_order_system';

// Try PDO first
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // If PDO fails, try mysqli
    if (function_exists('mysqli_connect')) {
        $connection = mysqli_connect($host, $username, $password, $dbname);
        if (!$connection) {
            die("Connection failed: " . mysqli_connect_error());
        }
        // Create a simple wrapper class for compatibility
        class MySQLWrapper {
            private $connection;
            
            public function __construct($connection) {
                $this->connection = $connection;
            }
            
            public function prepare($sql) {
                return new MySQLStatement($this->connection, $sql);
            }
            
            public function lastInsertId() {
                return mysqli_insert_id($this->connection);
            }
        }
        
        class MySQLStatement {
            private $connection;
            private $sql;
            private $stmt;
            
            public function __construct($connection, $sql) {
                $this->connection = $connection;
                $this->sql = $sql;
            }
            
            public function execute($params = []) {
                $this->stmt = mysqli_prepare($this->connection, $this->sql);
                if ($params) {
                    $types = str_repeat('s', count($params));
                    mysqli_stmt_bind_param($this->stmt, $types, ...$params);
                }
                return mysqli_stmt_execute($this->stmt);
            }
            
            public function fetch() {
                mysqli_stmt_bind_result($this->stmt, $id, $username, $password);
                if (mysqli_stmt_fetch($this->stmt)) {
                    return ['id' => $id, 'username' => $username, 'password' => $password];
                }
                return false;
            }
            
            public function fetchAll() {
                $result = mysqli_query($this->connection, $this->sql);
                return mysqli_fetch_all($result, MYSQLI_ASSOC);
            }
            
            public function rowCount() {
                return mysqli_stmt_affected_rows($this->stmt);
            }
        }
        
        $pdo = new MySQLWrapper($connection);
    } else {
        die("No database driver available. Please enable PDO or MySQLi extension.");
    }
}
?>