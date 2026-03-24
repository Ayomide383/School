<?php
require_once 'config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    if ($username && $password) {
        // Try admin login first
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE (username = :u OR email = :u)');
        $stmt->execute(['u' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // admin login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'admin';
            redirect('admin/dashboard.php');
        } else {
            // Try teacher login
            $stmt = $pdo->prepare('SELECT * FROM teachers WHERE (teacher_id = :u OR email = :u)');
            $stmt->execute(['u' => $username]);
            $teacher = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($teacher && password_verify($password, $teacher['password'])) {
                $_SESSION['user_id'] = $teacher['id'];
                $_SESSION['role'] = 'teacher';
                redirect('teacher/dashboard.php');
            } else {
                // Try student login
                $stmt = $pdo->prepare('SELECT * FROM students WHERE (student_id = :u OR email = :u)');
                $stmt->execute(['u' => $username]);
                $student = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($student && password_verify($password, $student['password'])) {
                    $_SESSION['user_id'] = $student['id'];
                    $_SESSION['role'] = 'student';
                    redirect('student/dashboard.php');
                } else {
                    $error = 'Invalid credentials';
                }
            }
        }
    } else {
        $error = 'Please fill all fields';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - School System</title>
    <link href="assets/css/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="w-full max-w-md bg-white p-8 rounded shadow">
        <h1 class="text-2xl font-bold mb-6 text-center">Login</h1>
        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-2 mb-4 rounded"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-gray-700">Username or Email</label>
                <input type="text" name="username" class="w-full p-2 border rounded" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700">Password</label>
                <input type="password" name="password" class="w-full p-2 border rounded" required>
            </div>
            <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded">Login</button>
        </form>
    </div>
</body>
</html>