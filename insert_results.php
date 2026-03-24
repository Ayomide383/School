<?php
require 'config.php';

// Insert some dummy results
$results = [
    [1, 'First Term', '2025/2026', 450, 90.0, 'A', 1],
    [2, 'First Term', '2025/2026', 420, 84.0, 'B+', 2],
    [7, 'First Term', '2025/2026', 400, 80.0, 'B', 3],
];

foreach ($results as $result) {
    try {
        $stmt = $pdo->prepare('INSERT INTO results (student_id, term, session, total, average, grade, position) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute($result);
        echo "Inserted result for student {$result[0]}\n";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
?>