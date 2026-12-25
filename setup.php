<?php
// Run once from the terminal:  php setup.php YOUR_ADMIN_PASSWORD
if (PHP_SAPI !== 'cli') exit('Run this from the terminal.');
$password = $argv[1] ?? '';
if (strlen($password) < 8) exit("Usage: php setup.php <admin password, 8+ characters>\n");
$pdo = new PDO('mysql:host=' . (getenv('DB_HOST') ?: '127.0.0.1'), getenv('DB_USER') ?: 'root', getenv('DB_PASS') ?: '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
foreach (array_filter(array_map('trim', explode(';', file_get_contents(__DIR__ . '/schema.sql')))) as $sql) $pdo->exec($sql);
$pdo->prepare('REPLACE INTO admins (username, password_hash) VALUES (?, ?)')->execute(['admin', password_hash($password, PASSWORD_DEFAULT)]);
echo "Done. Admin username: admin\n";
