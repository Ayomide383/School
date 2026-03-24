<?php
require_once '../config.php';
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$message = '';
$error = '';

// Handle student deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $student_id = (int)$_POST['student_id'];
    $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
    if ($stmt->execute([$student_id])) {
        $message = 'Student deleted successfully';
    } else {
        $error = 'Failed to delete student';
    }
}

// Handle student update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $student_id = (int)$_POST['student_id'];
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $date_of_birth = $_POST['date_of_birth'] ?: null;
    $gender = sanitize($_POST['gender']);
    $class_id = isset($_POST['class_id']) && $_POST['class_id'] ? (int)$_POST['class_id'] : null;

    if ($name && $email) {
        $stmt = $pdo->prepare('UPDATE students SET name = ?, email = ?, phone = ?, date_of_birth = ?, gender = ?, class_id = ? WHERE id = ?');
        if ($stmt->execute([$name, $email, $phone, $date_of_birth, $gender, $class_id, $student_id])) {
            $message = 'Student updated successfully';
        } else {
            $error = 'Failed to update student';
        }
    } else {
        $error = 'Name and email are required';
    }
}

// Handle student addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $student_id = sanitize($_POST['student_id']);
    $password = $_POST['password'];
    $phone = sanitize($_POST['phone']);
    $date_of_birth = $_POST['date_of_birth'] ?: null;
    $gender = sanitize($_POST['gender']);
    $class_id = isset($_POST['class_id']) && $_POST['class_id'] ? (int)$_POST['class_id'] : null;

    if ($name && $email && $student_id && $password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO students (name, email, student_id, password, phone, date_of_birth, gender, class_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        if ($stmt->execute([$name, $email, $student_id, $hashed_password, $phone, $date_of_birth, $gender, $class_id])) {
            $message = 'Student added successfully';
        } else {
            $error = 'Failed to add student';
        }
    } else {
        $error = 'Name, email, student ID, and password are required';
    }
}

// Fetch students
$stmt = $pdo->prepare('SELECT s.*, c.name as class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id ORDER BY s.name ASC');
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch classes
$stmt = $pdo->prepare('SELECT * FROM classes ORDER BY name ASC');
$stmt->execute();
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get student to edit
$edit_student = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
    $stmt->execute([$edit_id]);
    $edit_student = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - Admin</title>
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
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Manage Students</h2>

        <!-- Messages -->
        <?php if ($message): ?>
            <div class="bg-green-100 text-green-700 p-4 mb-4 rounded"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-4 mb-4 rounded"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Add/Edit Student Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4"><?php echo $edit_student ? 'Edit Student' : 'Add New Student'; ?></h3>
            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <input type="hidden" name="action" value="<?php echo $edit_student ? 'update' : 'add'; ?>">
                <?php if ($edit_student): ?>
                    <input type="hidden" name="student_id" value="<?php echo $edit_student['id']; ?>">
                    <input type="text" value="<?php echo htmlspecialchars($edit_student['student_id']); ?>" disabled class="border rounded px-4 py-2 bg-gray-100">
                <?php else: ?>
                    <input type="text" name="student_id" placeholder="Student ID" required class="border rounded px-4 py-2">
                <?php endif; ?>
                <input type="text" name="name" placeholder="Full Name" value="<?php echo $edit_student ? htmlspecialchars($edit_student['name']) : ''; ?>" required class="border rounded px-4 py-2">
                <input type="email" name="email" placeholder="Email" value="<?php echo $edit_student ? htmlspecialchars($edit_student['email']) : ''; ?>" required class="border rounded px-4 py-2">
                <input type="tel" name="phone" placeholder="Phone Number" value="<?php echo $edit_student ? htmlspecialchars($edit_student['phone'] ?? '') : ''; ?>" class="border rounded px-4 py-2">
                <input type="date" name="date_of_birth" value="<?php echo $edit_student ? htmlspecialchars($edit_student['date_of_birth'] ?? '') : ''; ?>" class="border rounded px-4 py-2">
                <select name="gender" class="border rounded px-4 py-2">
                    <option value="">Select Gender</option>
                    <option value="male" <?php echo $edit_student && $edit_student['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                    <option value="female" <?php echo $edit_student && $edit_student['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                    <option value="other" <?php echo $edit_student && $edit_student['gender'] === 'other' ? 'selected' : ''; ?>>Other</option>
                </select>
                <select name="class_id" class="border rounded px-4 py-2">
                    <option value="">Select Class (Optional)</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?php echo $class['id']; ?>" <?php echo $edit_student && $edit_student['class_id'] == $class['id'] ? 'selected' : ''; ?>><?php echo $class['name']; ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!$edit_student): ?>
                    <input type="password" name="password" placeholder="Password" required class="border rounded px-4 py-2">
                <?php endif; ?>
                <div class="flex gap-2 lg:col-span-4">
                    <button type="submit" class="<?php echo $edit_student ? 'bg-green-600 hover:bg-green-700' : 'bg-blue-600 hover:bg-blue-700'; ?> text-white px-4 py-2 rounded flex-1">
                        <?php echo $edit_student ? 'Update Student' : 'Add Student'; ?>
                    </button>
                    <?php if ($edit_student): ?>
                        <a href="students.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded flex-1 text-center">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Students Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left">Student ID</th>
                            <th class="px-6 py-3 text-left">Name</th>
                            <th class="px-6 py-3 text-left">Email</th>
                            <th class="px-6 py-3 text-left">Phone</th>
                            <th class="px-6 py-3 text-left">DOB</th>
                            <th class="px-6 py-3 text-left">Class</th>
                            <th class="px-6 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-3"><?php echo htmlspecialchars($student['student_id']); ?></td>
                                <td class="px-6 py-3"><?php echo htmlspecialchars($student['name']); ?></td>
                                <td class="px-6 py-3"><?php echo htmlspecialchars($student['email']); ?></td>
                                <td class="px-6 py-3"><?php echo htmlspecialchars($student['phone'] ?? '-'); ?></td>
                                <td class="px-6 py-3"><?php echo $student['date_of_birth'] ? date('M d, Y', strtotime($student['date_of_birth'])) : '-'; ?></td>
                                <td class="px-6 py-3"><?php echo htmlspecialchars($student['class_name'] ?? 'N/A'); ?></td>
                                <td class="px-6 py-3 text-center space-x-2">
                                    <a href="?edit=<?php echo $student['id']; ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm inline-block">Edit</a>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                        <button type="submit" onclick="return confirm('Are you sure?')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>