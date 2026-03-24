<?php
require 'config.php';
$stmt = $pdo->query('SELECT id, title, class_id FROM assignments');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['id'] . ' ' . $row['title'] . ' class: ' . ($row['class_id'] ?? 'null') . "\n";
}
?>