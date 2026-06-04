<?php
// includes/config.php
// ─────────────────────────────────────────────
// SmartBill — Database Configuration
// Edit these values to match your XAMPP setup
// ─────────────────────────────────────────────

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // XAMPP default: empty password
define('DB_NAME', 'smartbill');

define('SHOP_NAME',    'ABC Stores');
define('SHOP_ADDRESS', '123 Gandhi Road, Puducherry - 605001');
define('SHOP_PHONE',   '+91 98765 43210');
define('SHOP_GSTIN',   '34ABCDE1234F1Z5');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

function jsonResponse(bool $success, $data = null, string $message = ''): void {
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'data' => $data, 'message' => $message]);
    exit;
}
