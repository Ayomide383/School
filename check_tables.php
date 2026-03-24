<?php
require 'config.php';
$stmt = $pdo->query('SELECT * FROM settings');
echo 'Settings: ' . $stmt->rowCount() . "\n";
$stmt = $pdo->query('SELECT * FROM results');
echo 'Results: ' . $stmt->rowCount() . "\n";
?>