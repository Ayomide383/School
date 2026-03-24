<?php
require 'config.php';
try {
    $stmt = $pdo->prepare('INSERT INTO submissions (assignment_id, student_id, submission_file, submission_text) VALUES (?, ?, ?, ?)');
    $result = $stmt->execute([9, 7, null, 'test text']);
    echo 'Insert result: ' . ($result ? 'success' : 'fail') . "\n";
    echo 'Last insert id: ' . $pdo->lastInsertId() . "\n";
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
?>