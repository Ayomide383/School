<?php
require 'config.php';
$stmt = $pdo->query('SELECT id, name, class_id FROM students');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['id'] . ' ' . $row['name'] . ' ' . ($row['class_id'] ?? 'null') . "\n";
}
?>