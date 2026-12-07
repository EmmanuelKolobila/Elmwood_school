<?php
/**
 * Safe Finance & Accounts Database Migration Runner
 * Executes database/migration_finance_accounts_system.sql idempotently
 * Elmwood International School
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Helpers/Env.php';
require_once dirname(__DIR__) . '/app/Helpers/Database.php';

use App\Helpers\Database;

$sqlFile = __DIR__ . '/migration_finance_accounts_system.sql';
if (!is_file($sqlFile)) {
    fwrite(STDERR, "Migration SQL file not found: {$sqlFile}\n");
    exit(1);
}

$sql = file_get_contents($sqlFile);
if ($sql === false) {
    fwrite(STDERR, "Failed to read migration SQL file.\n");
    exit(1);
}

// Strip single-line SQL comments and split by semicolon at line ends
$lines = preg_split('/\R/', $sql);
$cleanLines = [];
foreach ($lines as $line) {
    $trimmed = trim($line);
    if ($trimmed === '' || str_starts_with($trimmed, '--')) {
        continue;
    }
    $cleanLines[] = $line;
}
$cleanSql = implode("\n", $cleanLines);
$statements = array_filter(array_map('trim', explode(";\n", $cleanSql . "\n")));

$pdo = Database::getConnection();
$executed = 0;

foreach ($statements as $stmt) {
    $stmt = rtrim($stmt, "; \t\r\n");
    if ($stmt === '') {
        continue;
    }
    $pdo->exec($stmt);
    $executed++;
}

echo "Migration complete. Executed {$executed} SQL statements successfully.\n";
