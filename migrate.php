<?php
// Run this once to setup database tables
// Access via: https://your-app.onrender.com/migrate.php

$database_url = getenv('DATABASE_URL');

if (!$database_url) {
    die("DATABASE_URL not set. Add environment variable first.");
}

try {
    $db = parse_url($database_url);
    $pdo = new PDO(
        "pgsql:host={$db['host']};port={$db['port']};dbname=" . ltrim($db['path'], '/'),
        $db['user'],
        $db['pass']
    );
    
    $sql = file_get_contents('install_teto_tables.sql');
    
    // Convert MySQL syntax to PostgreSQL if needed
    $sql = str_replace('ENGINE=InnoDB', '', $sql);
    $sql = str_replace('AUTO_INCREMENT', 'SERIAL', $sql);
    
    $pdo->exec($sql);
    
    echo "✅ Database migration completed successfully!";
    
} catch(PDOException $e) {
    die("Migration failed: " . $e->getMessage());
}
?>
