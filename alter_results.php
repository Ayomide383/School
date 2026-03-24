<?php
require 'config.php';
$pdo->exec('ALTER TABLE results ADD COLUMN status ENUM("pending", "approved", "rejected") DEFAULT "pending"');
$pdo->exec('ALTER TABLE results ADD COLUMN reviewed_by INT DEFAULT NULL');
echo 'Table altered\n';
?>