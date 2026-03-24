<?php
// test_db.php - Test database connection and queries
require_once 'config.php';

echo "Testing database connection...<br>";

try {
    // Test student query
    $stmt = $pdo->prepare('SELECT s.*, c.name as class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id WHERE s.id = ?');
    $stmt->execute([1]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Student query successful: " . ($student ? $student['name'] : 'No student found') . "<br>";

    // Test announcements query
    $stmt = $pdo->prepare('SELECT * FROM announcements ORDER BY created_at DESC LIMIT 5');
    $stmt->execute();
    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Announcements query successful: " . count($announcements) . " announcements found<br>";

    // Test assignments query
    $stmt = $pdo->prepare('SELECT * FROM assignments ORDER BY created_at DESC LIMIT 5');
    $stmt->execute();
    $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Assignments query successful: " . count($assignments) . " assignments found<br>";

    // Test results query
    $stmt = $pdo->prepare('SELECT * FROM results WHERE student_id = ? ORDER BY created_at DESC LIMIT 3');
    $stmt->execute([1]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Results query successful: " . count($results) . " results found<br>";

    // Test attendance query
    $stmt = $pdo->prepare('SELECT COUNT(*) as total_days, SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present_days FROM attendance WHERE student_id = ?');
    $stmt->execute([1]);
    $attendance = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Attendance query successful: Total days: " . $attendance['total_days'] . ", Present days: " . $attendance['present_days'] . "<br>";

    echo "All tests passed!";

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "<br>";
    echo "File: " . $e->getFile() . "<br>";
    echo "Line: " . $e->getLine() . "<br>";
}
?>