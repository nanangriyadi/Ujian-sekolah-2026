<?php
// Konfigurasi Database MariaDB
define('DB_HOST', 'localhost');
define('DB_PORT', '9696');
define('DB_USER', 'admin_baru');
define('DB_PASS', 'password_baru_anda');
define('DB_NAME', 'ujian_online');

// Konfigurasi Aplikasi
define('BASE_URL', 'http://localhost:9696/ujian-online/');
define('ADMIN_URL', BASE_URL . 'admin/');

// Session Configuration
ini_set('session.cookie_httponly', 1);
session_start();

// Database Connection for MariaDB
class Database {
    private static $instance = null;
    private $conn;
    
    private function __construct() {
        try {
            // MariaDB connection dengan port terpisah
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
            
            if ($this->conn->connect_error) {
                throw new Exception("Koneksi database gagal: " . $this->conn->connect_error);
            }
            
            // Set charset untuk MariaDB
            $this->conn->set_charset("utf8mb4");
            
            // Optional: Set SQL mode untuk kompatibilitas MariaDB
            $this->conn->query("SET SQL_MODE=''");
            
        } catch (Exception $e) {
            die("Error Database: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    public function query($sql) {
        $result = $this->conn->query($sql);
        if (!$result) {
            error_log("Query Error: " . $this->conn->error);
        }
        return $result;
    }
    
    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }
    
    public function escape($str) {
        return $this->conn->real_escape_string($str);
    }
    
    public function lastInsertId() {
        return $this->conn->insert_id;
    }
    
    public function affectedRows() {
        return $this->conn->affected_rows;
    }
    
    public function error() {
        return $this->conn->error;
    }
}

// Helper Functions
function redirect($url) {
    header("Location: " . $url);
    exit;
}

function setMessage($message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function getMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'];
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function isSiswaLoggedIn() {
    return isset($_SESSION['siswa_id']);
}

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        redirect(ADMIN_URL . 'login.php');
    }
}

function formatTanggal($datetime) {
    $timestamp = strtotime($datetime);
    return date('d/m/Y H:i', $timestamp);
}

function generatePassword($length = 8) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    return substr(str_shuffle($chars), 0, $length);
}

// Test koneksi database (hanya untuk debugging - hapus di production)
function testDatabaseConnection() {
    try {
        $db = Database::getInstance();
        $result = $db->query("SELECT VERSION() as version");
        if ($result) {
            $row = $result->fetch_assoc();
            error_log("Database Connected: MariaDB Version " . $row['version']);
            return true;
        }
    } catch (Exception $e) {
        error_log("Database Connection Failed: " . $e->getMessage());
        return false;
    }
}

// Uncomment baris ini untuk test koneksi saat pertama kali install
// testDatabaseConnection();
?>