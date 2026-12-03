<?php
/**
 * Database Setup and Admin Seeder Script
 * Can be run from CLI via: php database/setup.php
 * Or accessed via browser during initial setup: http://localhost/1_ElmWood/database/setup.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/Helpers/Database.php';

$isCli = (php_sapi_name() === 'cli');

function output(string $msg, bool $isCli): void {
    if ($isCli) {
        echo $msg . PHP_EOL;
    } else {
        echo '<div style="font-family:sans-serif; margin:8px 0; padding:10px; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; border-radius:6px;">' . htmlspecialchars($msg) . '</div>';
    }
}

function outputError(string $msg, bool $isCli): void {
    if ($isCli) {
        echo "[ERROR] " . $msg . PHP_EOL;
    } else {
        echo '<div style="font-family:sans-serif; margin:8px 0; padding:10px; background:#fef2f2; border:1px solid #fecaca; color:#991b1b; border-radius:6px;">[ERROR] ' . htmlspecialchars($msg) . '</div>';
    }
}

try {
    $dbConfig = require __DIR__ . '/../config/database.php';
    
    // Connect to MySQL server without database first to ensure database exists
    $dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};charset={$dbConfig['charset']}";
    $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], $dbConfig['options']);
    
    output("Connected to MySQL server successfully.", $isCli);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbConfig['database']}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    output("Database '{$dbConfig['database']}' confirmed/created.", $isCli);
    
    // Switch to database
    $pdo->exec("USE `{$dbConfig['database']}`");
    
    // Check if tables already exist
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    $tablesExist = $stmt->rowCount() > 0;
    
    if (!$tablesExist) {
        output("Importing database schema from database/elmwood_school.sql...", $isCli);
        $sql = file_get_contents(__DIR__ . '/elmwood_school.sql');
        
        // Execute queries
        $pdo->exec($sql);
        output("Database tables and structure seeded successfully!", $isCli);
    } else {
        output("Tables already exist. Skipping full SQL re-import to preserve existing data.", $isCli);
    }
    
    // Now ensure Default Super Administrator Account exists
    $adminUsername = 'admin';
    $adminEmail = 'admin@elmwoodschool.ac';
    $adminPassword = 'ElmwoodAdmin@2026'; // Strong default, must be hashed
    
    $checkAdmin = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $checkAdmin->execute([$adminUsername, $adminEmail]);
    $adminUser = $checkAdmin->fetch();
    
    if (!$adminUser) {
        $passwordHash = password_hash($adminPassword, PASSWORD_DEFAULT);
        
        $insertAdmin = $pdo->prepare("
            INSERT INTO users (username, email, password_hash, first_name, last_name, phone, status, created_at)
            VALUES (?, ?, ?, 'System', 'Administrator', '+256 700 123 456', 'active', NOW())
        ");
        $insertAdmin->execute([$adminUsername, $adminEmail, $passwordHash]);
        $adminId = (int)$pdo->lastInsertId();
        
        // Assign Super Admin role (role_id 1)
        $assignRole = $pdo->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (?, 1)");
        $assignRole->execute([$adminId]);
        
        output("Default Super Administrator created successfully!", $isCli);
        output("Username: {$adminUsername}", $isCli);
        output("Email: {$adminEmail}", $isCli);
        output("Initial Password: {$adminPassword}", $isCli);
        output("Please change this password immediately after first login.", $isCli);
    } else {
        output("Super Administrator account already exists (User ID: {$adminUser['id']}).", $isCli);
    }
    
    output("Setup completed successfully! You can now access the system.", $isCli);
    if (!$isCli) {
        echo '<p style="margin-top:20px;"><a href="../public/login" style="background:#5d7936; color:#fff; padding:10px 20px; text-decoration:none; border-radius:6px; font-family:sans-serif;">Proceed to Login</a></p>';
    }
    
} catch (Throwable $e) {
    outputError("Setup failed: " . $e->getMessage(), $isCli);
}
