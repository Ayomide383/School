<?php
require 'config.php';
$pdo->exec('UPDATE results SET status = "approved" WHERE status IS NULL OR status = ""');
echo 'Updated\n';
?>