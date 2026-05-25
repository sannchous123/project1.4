<?php
require_once __DIR__ . '/core/Database.php';
$pdo = Database::getInstance()->getPdo();
$stmt = $pdo->query("SELECT id, username, full_name FROM applications ORDER BY id DESC LIMIT 5");
echo '<pre>';
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo '</pre>';