<?php
/**
 * Idempotente DB-Fixes vor setup:upgrade.
 *
 * Swissup Checkout Fields: Magento erzeugt ein kombiniertes ALTER
 *   MODIFY `value` text, ADD INDEX (`field_id`)
 * Solange noch ein Index auf `value` liegt, scheitert das unter utf8mb4
 * mit SQLSTATE 1071 (max key length 3072).
 *
 * Aufruf (Magento-Root = cwd oder argv1):
 *   php deploy/pre-upgrade-fixes.php
 *   php deploy/pre-upgrade-fixes.php /var/www/vhosts/ie.gourvita.com/staging/current
 */

declare(strict_types=1);

$root = isset($argv[1]) ? rtrim($argv[1], '/') : getcwd();
$envFile = $root . '/app/etc/env.php';
if (!is_file($envFile)) {
    fwrite(STDERR, "[pre-upgrade] env.php nicht gefunden: {$envFile}\n");
    exit(1);
}

$env = include $envFile;
$db = $env['db']['connection']['default'] ?? null;
if (!is_array($db)) {
    fwrite(STDERR, "[pre-upgrade] db.connection.default fehlt in env.php\n");
    exit(1);
}

$prefix = (string) ($env['db']['table_prefix'] ?? '');
$table = $prefix . 'swissup_checkoutfields_values';
$fieldIdIndex = strtoupper($prefix . 'SWISSUP_CHECKOUTFIELDS_VALUES_FIELD_ID');

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=utf8mb4',
    $db['host'],
    $db['dbname']
);
$pdo = new PDO($dsn, $db['username'], $db['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$exists = $pdo->query(
    'SELECT COUNT(*) FROM information_schema.tables'
    . ' WHERE table_schema = DATABASE()'
    . ' AND table_name = ' . $pdo->quote($table)
)->fetchColumn();

if (!(int) $exists) {
    echo "[pre-upgrade] Tabelle {$table} fehlt – übersprungen\n";
    exit(0);
}

$indexes = $pdo->query('SHOW INDEX FROM `' . str_replace('`', '``', $table) . '`')->fetchAll(PDO::FETCH_ASSOC);
$drop = [];
$hasFieldIdIndex = false;
foreach ($indexes as $row) {
    $key = (string) $row['Key_name'];
    $col = (string) $row['Column_name'];
    if ($col === 'value' && $key !== 'PRIMARY') {
        $drop[$key] = true;
    }
    if ($col === 'field_id' && strcasecmp($key, $fieldIdIndex) === 0) {
        $hasFieldIdIndex = true;
    }
}

foreach (array_keys($drop) as $key) {
    echo "[pre-upgrade] Drop Index {$key} auf {$table}.value\n";
    $pdo->exec('ALTER TABLE `' . str_replace('`', '``', $table) . '` DROP INDEX `' . str_replace('`', '``', $key) . '`');
}

echo "[pre-upgrade] MODIFY {$table}.value → text\n";
$pdo->exec(
    'ALTER TABLE `' . str_replace('`', '``', $table) . '`'
    . ' MODIFY COLUMN `value` text NULL COMMENT "Field Value"'
);

if (!$hasFieldIdIndex) {
    echo "[pre-upgrade] ADD INDEX {$fieldIdIndex} ({$table}.field_id)\n";
    $pdo->exec(
        'ALTER TABLE `' . str_replace('`', '``', $table) . '`'
        . ' ADD INDEX `' . str_replace('`', '``', $fieldIdIndex) . '` (`field_id`)'
    );
} else {
    echo "[pre-upgrade] Index {$fieldIdIndex} existiert bereits\n";
}

echo "[pre-upgrade] swissup_checkoutfields_values ok\n";
exit(0);
