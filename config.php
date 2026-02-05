<?php
$host = 'localhost';
$username = 'root';
$password = '123qwe';  // Try blank password first (XAMPP default)
$dbname = 'mcd_order_system';

// Use MySQLi instead of PDO since pdo_mysql driver is not available
$connection = mysqli_connect($host, $username, $password, $dbname);

if (!$connection) {
    // If blank password fails, try with common passwords
    $password = 'root';  // Try 'root' password
    $connection = mysqli_connect($host, $username, $password, $dbname);
    
    if (!$connection) {
        $password = 'admin';  // Try 'admin' password
        $connection = mysqli_connect($host, $username, $password, $dbname);
        
        if (!$connection) {
            $password = 'password';  // Try 'password'
            $connection = mysqli_connect($host, $username, $password, $dbname);
            
            if (!$connection) {
                die("Connection failed: " . mysqli_connect_error() . "\nPlease check your MySQL username/password in config.php");
            }
        }
    }
}

// Set charset
mysqli_set_charset($connection, "utf8");

// Rest of the Database wrapper class remains the same...
class Database {
    private $connection;
    
    public function __construct($connection) {
        $this->connection = $connection;
    }
    
    public function prepare($sql) {
        return new Statement($this->connection, $sql);
    }
    
    public function lastInsertId() {
        return mysqli_insert_id($this->connection);
    }
    
    public function query($sql) {
        return mysqli_query($this->connection, $sql);
    }
}

class Statement {
    private $connection;
    private $sql;
    private $stmt;
    private $result;
    
    public function __construct($connection, $sql) {
        $this->connection = $connection;
        $this->sql = $sql;
    }
    
    public function execute($params = []) {
        if (empty($params)) {
            $this->result = mysqli_query($this->connection, $this->sql);
            return $this->result !== false;
        }
        
        $this->stmt = mysqli_prepare($this->connection, $this->sql);
        if ($this->stmt) {
            $types = str_repeat('s', count($params));
            mysqli_stmt_bind_param($this->stmt, $types, ...$params);
            $result = mysqli_stmt_execute($this->stmt);
            if ($result) {
                $this->result = mysqli_stmt_get_result($this->stmt);
            }
            return $result;
        }
        return false;
    }
    
    public function fetch() {
        if ($this->result) {
            return mysqli_fetch_assoc($this->result);
        } elseif ($this->stmt) {
            return mysqli_stmt_fetch($this->stmt);
        }
        return false;
    }
    
    public function fetchAll() {
        if ($this->result) {
            return mysqli_fetch_all($this->result, MYSQLI_ASSOC);
        }
        return [];
    }
    
    public function rowCount() {
        if ($this->result) {
            return mysqli_num_rows($this->result);
        } elseif ($this->stmt) {
            return mysqli_stmt_affected_rows($this->stmt);
        }
        return 0;
    }
}

// Create database instance
$pdo = new Database($connection);
?>