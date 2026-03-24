<?php
require 'config.php';
$pdo->exec("INSERT INTO settings (school_name, academic_session, term) VALUES ('My School', '2025/2026', 'First Term')");
echo 'Settings inserted\n';
?>