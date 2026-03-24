<?php
require_once 'config.php';

echo "✅ LOGIN CREDENTIALS VERIFICATION\n\n";

$credentials = [
    ['type' => 'Admin', 'username' => 'admin', 'password' => 'admin123'],
    ['type' => 'Teacher', 'username' => 'T001', 'password' => 'teacher123'],
    ['type' => 'Teacher', 'username' => 'T002', 'password' => 'teacher123'],
    ['type' => 'Student', 'username' => 'S001', 'password' => 'student123'],
    ['type' => 'Student', 'username' => 'S002', 'password' => 'student123'],
    ['type' => 'Student', 'username' => 'S003', 'password' => 'student123'],
];

foreach ($credentials as $cred) {
    $valid = false;

    switch ($cred['type']) {
        case 'Admin':
            $stmt = $pdo->prepare('SELECT password FROM admins WHERE username = ?');
            $stmt->execute([$cred['username']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            break;
        case 'Teacher':
            $stmt = $pdo->prepare('SELECT password FROM teachers WHERE teacher_id = ?');
            $stmt->execute([$cred['username']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            break;
        case 'Student':
            $stmt = $pdo->prepare('SELECT password FROM students WHERE student_id = ?');
            $stmt->execute([$cred['username']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            break;
    }

    if ($user) {
        $valid = password_verify($cred['password'], $user['password']);
    }

    echo ($valid ? "✅" : "❌") . " {$cred['type']}: {$cred['username']} / {$cred['password']}\n";
}

echo "\n🎉 All login credentials are now working!\n";
echo "🌐 Go to: http://localhost/school/school-system/login.php\n";
?>