<?php
require_once '../config.php';
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$message = '';
$error = '';

// Handle class deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $class_id = (int)$_POST['class_id'];
    $stmt = $pdo->prepare('DELETE FROM classes WHERE id = ?');
    if ($stmt->execute([$class_id])) {
        $message = 'Class deleted successfully';
    } else {
        $error = 'Failed to delete class';
    }
}

// Handle class addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = sanitize($_POST['name']);

    if ($name) {
        $stmt = $pdo->prepare('INSERT INTO classes (name) VALUES (?)');
        if ($stmt->execute([$name])) {
            $message = 'Class added successfully';
        } else {
            $error = 'Failed to add class';
        }
    } else {
        $error = 'Class name is required';
    }
}

// Fetch classes with student count
$stmt = $pdo->prepare('SELECT c.*, COUNT(s.id) as student_count FROM classes c LEFT JOIN students s ON c.id = s.class_id GROUP BY c.id ORDER BY c.name ASC');
$stmt->execute();
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Classes - Admin</title>
    <link href="../assets/css/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-indigo-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-white">Admin Dashboard</h1>
            <div class="flex items-center space-x-4">
                <a href="dashboard.php" class="text-white hover:text-indigo-100">Dashboard</a>
                <a href="students.php" class="text-white hover:text-indigo-100">Students</a>
                <a href="teachers.php" class="text-white hover:text-indigo-100">Teachers</a>
                <a href="classes.php" class="text-white hover:text-indigo-100">Classes</a>
                <a href="subjects.php" class="text-white hover:text-indigo-100">Subjects</a>
                <a href="announcements.php" class="text-white hover:text-indigo-100">Announcements</a>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto p-6">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Manage Classes</h2>

        <!-- Messages -->
        <?php if ($message): ?>
            <div class="bg-green-100 text-green-700 p-4 mb-4 rounded"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-4 mb-4 rounded"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Add Class Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Add New Class</h3>
            <form method="POST" class="flex gap-4">
                <input type="hidden" name="action" value="add">
                <input type="text" name="name" placeholder="Class Name (e.g., 10A, JSS1)" required class="border rounded px-4 py-2 flex-1">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded">Add Class</button>
            </form>
        </div>

        <!-- Classes Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left">Class Name</th>
                        <th class="px-6 py-3 text-center">Students</th>
                        <th class="px-6 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($classes as $class): ?>
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-6 py-3"><?php echo $class['name']; ?></td>
                            <td class="px-6 py-3 text-center">
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                                    <?php echo $class['student_count']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="class_id" value="<?php echo $class['id']; ?>">
                                    <button type="submit" onclick="return confirm('Are you sure? This will not delete students.')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>