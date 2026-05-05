<?php
// Database configuration for Render (PostgreSQL)
$database_url = getenv('DATABASE_URL');

if ($database_url) {
    // Use PostgreSQL on Render
    $db = parse_url($database_url);
    $host = $db['host'];
    $port = $db['port'];
    $dbname = ltrim($db['path'], '/');
    $user = $db['user'];
    $pass = $db['pass'];
    
    try {
        $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e) {
        // Fallback to MySQL for local development
        define('DB_HOST', 'localhost');
        define('DB_NAME', 'teto_schools_db');
        define('DB_USER', 'root');
        define('DB_PASS', '');
        
        $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    }
} else {
    // Local development (XAMPP)
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'teto_schools_db');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
}

// Helper Functions
function formatMoney($amount) {
    return '₦' . number_format($amount, 2);
}

function generateReference() {
    return 'TETO_' . time() . '_' . bin2hex(random_bytes(8));
}

function sendSMS($phone, $message) {
    // Integrate with SMS provider
    error_log("SMS to $phone: $message");
    return true;
}
?>
