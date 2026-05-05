<?php
// ============================================
// TETO SCHOOLS - DATABASE CONFIGURATION
// ============================================

// For XAMPP (default credentials)
define('DB_HOST', 'localhost');
define('DB_NAME', 'teto_schools');
define('DB_USER', 'root');      // XAMPP default
define('DB_PASS', '');           // XAMPP default (empty password)

// For MAMP (Mac)
// define('DB_HOST', 'localhost');
// define('DB_NAME', 'teto_schools_db');
// define('DB_USER', 'root');
// define('DB_PASS', 'root');

// For WAMP (Windows)
// define('DB_HOST', 'localhost');
// define('DB_NAME', 'teto_schools_db');
// define('DB_USER', 'root');
// define('DB_PASS', '');

// For custom MySQL installation
// define('DB_HOST', 'localhost');
// define('DB_NAME', 'teto_schools_db');
// define('DB_USER', 'your_mysql_username');
// define('DB_PASS', 'your_mysql_password');

// Payment Gateway Keys
define('PAYSTACK_SECRET_KEY', 'sk_test_demo_123456789');
define('PAYSTACK_PUBLIC_KEY', 'pk_test_demo_123456789');

// School Information
define('SCHOOL_NAME', 'Teto Schools');
define('SCHOOL_ADDRESS', 'Yenagoa, Bayelsa State');
define('SCHOOL_PHONE', '+234 80 1234 5678');
define('SCHOOL_EMAIL', 'info@tetoschools.edu.ng');

// Self-Funding Model
define('DIGITAL_FEE_PER_STUDENT', 1500);

try {
    $pdo = new PDO(
        "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    
    // Test connection
    $pdo->query("SELECT 1");
    error_log("Database connected successfully!");
    
} catch(PDOException $e) {
    // If connection fails, switch to demo mode
    define('DEMO_MODE', true);
    error_log("Database connection failed: " . $e->getMessage());
    error_log("Switching to DEMO MODE");
    
    // Create dummy PDO for demo
    class DummyPDO {
        public function prepare($sql) { return new DummyStatement(); }
        public function query($sql) { return new DummyStatement(); }
        public function lastInsertId() { return 1; }
    }
    
    class DummyStatement {
        public function execute($params = []) { return true; }
        public function fetch($mode = null) {
            return [
                'id' => 1, 'name' => 'Chidi Okonkwo', 'adm_no' => 'TETO/2025/001',
                'class' => 'JSS 3', 'balance' => 87500, 'total_fees' => 125000,
                'amount_paid' => 37500, 'parent_phone' => '+2348123456789',
                'parent_email' => 'parent@example.com'
            ];
        }
        public function fetchAll($mode = null) {
            return [
                ['id' => 1, 'student_name' => 'Chidi Okonkwo', 'house' => 'Grace House', 
                 'action' => 'check_in', 'timestamp' => '2025-01-15 16:30:00', 'status' => 'Verified']
            ];
        }
        public function fetchColumn() { return 0; }
        public function rowCount() { return 1; }
    }
    
    $pdo = new DummyPDO();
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