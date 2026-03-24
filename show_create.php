<?php
require 'config.php';
$stmt = $pdo->query('SHOW CREATE TABLE submissions');
$row = $stmt->fetch();
echo $row[1];
?>