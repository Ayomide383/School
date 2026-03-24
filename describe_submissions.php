<?php
require 'config.php';
$stmt = $pdo->query('DESCRIBE submissions');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['Field'] . ' ' . $row['Type'] . "\n";
}
?>