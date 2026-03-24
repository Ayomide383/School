<?php
require 'config.php';
$stmt = $pdo->query('SELECT * FROM submissions');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo 'ID: ' . $row['id'] . ' Assignment: ' . $row['assignment_id'] . ' Student: ' . $row['student_id'] . ' Text: ' . substr($row['submission_text'] ?? '', 0, 50) . ' File: ' . ($row['submission_file'] ?? 'none') . "\n";
}
?>