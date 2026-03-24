<?php
require_once '../config.php';
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$message = '';
$error = '';

// Handle teacher deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $teacher_id = (int)$_POST['teacher_id'];
    $stmt = $pdo->prepare('DELETE FROM teachers WHERE id = ?');
    if ($stmt->execute([$teacher_id])) {
        $message = 'Teacher deleted successfully';
    } else {
        $error = 'Failed to delete teacher';
    }
}

// Handle teacher-class assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'assign_class') {
    $teacher_id = (int)$_POST['teacher_id'];
    $class_id = (int)$_POST['class_id'];
    $subject_id = (int)$_POST['subject_id'];

    // Check if assignment already exists
    $stmt = $pdo->prepare('SELECT id FROM teacher_classes WHERE teacher_id = ? AND class_id = ? AND subject_id = ?');
    $stmt->execute([$teacher_id, $class_id, $subject_id]);
    $existing = $stmt->fetch();

    if ($existing) {
        $error = 'This teacher is already assigned to this class and subject.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO teacher_classes (teacher_id, class_id, subject_id) VALUES (?, ?, ?)');
        if ($stmt->execute([$teacher_id, $class_id, $subject_id])) {
            $message = 'Teacher assigned to class successfully';
        } else {
            $error = 'Failed to assign teacher to class';
        }
    }
}

// Handle teacher-class removal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove_class') {
    $assignment_id = (int)$_POST['assignment_id'];
    $stmt = $pdo->prepare('DELETE FROM teacher_classes WHERE id = ?');
    if ($stmt->execute([$assignment_id])) {
        $message = 'Teacher assignment removed successfully';
    } else {
        $error = 'Failed to remove teacher assignment';
    }
}

// Handle teacher addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $phone = sanitize($_POST['phone']);
    $subject_id = isset($_POST['subject_id']) && $_POST['subject_id'] ? (int)$_POST['subject_id'] : null;
    $class_id = isset($_POST['class_id']) && $_POST['class_id'] ? (int)$_POST['class_id'] : null;

    if ($name && $email && $password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $teacher_id = 'T' . str_pad(rand(1, 9999), 3, '0', STR_PAD_LEFT);
        $stmt = $pdo->prepare('INSERT INTO teachers (teacher_id, name, email, phone, password, subject_id, class_id) VALUES (?, ?, ?, ?, ?, ?, ?)');
        if ($stmt->execute([$teacher_id, $name, $email, $phone, $hashed_password, $subject_id, $class_id])) {
            $message = 'Teacher added successfully';
        } else {
            $error = 'Failed to add teacher';
        }
    } else {
        $error = 'Name, email, and password are required';
    }
}

// Handle teacher update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $teacher_id_val = (int)$_POST['teacher_id'];
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $subject_id = isset($_POST['subject_id']) && $_POST['subject_id'] ? (int)$_POST['subject_id'] : null;
    $class_id = isset($_POST['class_id']) && $_POST['class_id'] ? (int)$_POST['class_id'] : null;

    if ($name && $email) {
        $stmt = $pdo->prepare('UPDATE teachers SET name = ?, email = ?, phone = ?, subject_id = ?, class_id = ? WHERE id = ?');
        if ($stmt->execute([$name, $email, $phone, $subject_id, $class_id, $teacher_id_val])) {
            $message = 'Teacher updated successfully';
            $edit_teacher = null;
        } else {
            $error = 'Failed to update teacher';
        }
    } else {
        $error = 'Name and email are required';
    }
}

// Fetch teachers with class info
$stmt = $pdo->prepare('SELECT t.*, c.name as class_name FROM teachers t LEFT JOIN classes c ON t.class_id = c.id ORDER BY t.name ASC');
$stmt->execute();
$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch subjects
$stmt = $pdo->prepare('SELECT * FROM subjects ORDER BY name ASC');
$stmt->execute();
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch classes
$stmt = $pdo->prepare('SELECT * FROM classes ORDER BY name ASC');
$stmt->execute();
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch teacher-class assignments
$stmt = $pdo->prepare('
    SELECT tc.*, t.name as teacher_name, t.teacher_id as teacher_code,
           c.name as class_name, s.name as subject_name
    FROM teacher_classes tc
    JOIN teachers t ON tc.teacher_id = t.id
    JOIN classes c ON tc.class_id = c.id
    JOIN subjects s ON tc.subject_id = s.id
    ORDER BY t.name, c.name, s.name
');
$stmt->execute();
$teacher_assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get teacher to edit
$edit_teacher = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM teachers WHERE id = ?');
    $stmt->execute([$edit_id]);
    $edit_teacher = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Teachers - Admin</title>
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
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Manage Teachers</h2>

        <!-- Messages -->
        <?php if ($message): ?>
            <div class="bg-green-100 text-green-700 p-4 mb-4 rounded"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-4 mb-4 rounded"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Add/Edit Teacher Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4"><?php echo $edit_teacher ? 'Edit Teacher' : 'Add New Teacher'; ?></h3>
            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <input type="hidden" name="action" value="<?php echo $edit_teacher ? 'update' : 'add'; ?>">
                <?php if ($edit_teacher): ?>
                    <input type="hidden" name="teacher_id" value="<?php echo $edit_teacher['id']; ?>">
                    <input type="text" value="<?php echo htmlspecialchars($edit_teacher['teacher_id']); ?>" disabled class="border rounded px-4 py-2 bg-gray-100">
                <?php endif; ?>
                <input type="text" name="name" placeholder="Full Name" value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['name']) : ''; ?>" required class="border rounded px-4 py-2">
                <input type="email" name="email" placeholder="Email" value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['email']) : ''; ?>" required class="border rounded px-4 py-2">
                <input type="tel" name="phone" placeholder="Phone Number" value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['phone'] ?? '') : ''; ?>" class="border rounded px-4 py-2">
                <select name="subject_id" class="border rounded px-4 py-2">
                    <option value="">Select Subject (Optional)</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?php echo $subject['id']; ?>" <?php echo $edit_teacher && $edit_teacher['subject_id'] == $subject['id'] ? 'selected' : ''; ?>><?php echo $subject['name']; ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="class_id" class="border rounded px-4 py-2">
                    <option value="">Select Default Class (Optional)</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?php echo $class['id']; ?>" <?php echo $edit_teacher && $edit_teacher['class_id'] == $class['id'] ? 'selected' : ''; ?>><?php echo $class['name']; ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!$edit_teacher): ?>
                    <input type="password" name="password" placeholder="Password" required class="border rounded px-4 py-2">
                <?php endif; ?>
                <div class="flex gap-2 lg:col-span-4">
                    <button type="submit" class="<?php echo $edit_teacher ? 'bg-green-600 hover:bg-green-700' : 'bg-blue-600 hover:bg-blue-700'; ?> text-white px-4 py-2 rounded flex-1">
                        <?php echo $edit_teacher ? 'Update Teacher' : 'Add Teacher'; ?>
                    </button>
                    <?php if ($edit_teacher): ?>
                        <a href="teachers.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded flex-1 text-center">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Teachers Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left">Teacher ID</th>
                            <th class="px-6 py-3 text-left">Name</th>
                            <th class="px-6 py-3 text-left">Email</th>
                            <th class="px-6 py-3 text-left">Phone</th>
                            <th class="px-6 py-3 text-left">Default Class</th>
                            <th class="px-6 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($teachers as $teacher): ?>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-3"><?php echo htmlspecialchars($teacher['teacher_id']); ?></td>
                                <td class="px-6 py-3"><?php echo htmlspecialchars($teacher['name']); ?></td>
                                <td class="px-6 py-3"><?php echo htmlspecialchars($teacher['email']); ?></td>
                                <td class="px-6 py-3"><?php echo htmlspecialchars($teacher['phone'] ?? '-'); ?></td>
                                <td class="px-6 py-3"><?php echo htmlspecialchars($teacher['class_name'] ?? '-'); ?></td>
                                <td class="px-6 py-3 text-center space-x-2">
                                    <a href="?edit=<?php echo $teacher['id']; ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm inline-block">Edit</a>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="teacher_id" value="<?php echo $teacher['id']; ?>">
                                        <button type="submit" onclick="return confirm('Are you sure?')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Teacher-Class Assignments -->
        <div class="bg-white rounded-lg shadow p-6 mt-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Teacher-Class Assignments</h3>
            <p class="text-sm text-gray-600 mb-4">Assign each teacher to one or more class‑subject combinations so they can create assignments.</p>

            <!-- Assign Teacher to Class Form -->
            <div class="mb-6 p-4 bg-gray-50 rounded">
                <h4 class="font-semibold mb-3">Assign Teacher to Class</h4>
                <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="hidden" name="action" value="assign_class">
                    <select name="teacher_id" required class="border rounded px-4 py-2">
                        <option value="">Select Teacher</option>
                        <?php foreach ($teachers as $teacher): ?>
                            <option value="<?php echo $teacher['id']; ?>"><?php echo $teacher['name']; ?> (<?php echo $teacher['teacher_id']; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <select name="class_id" required class="border rounded px-4 py-2">
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class['id']; ?>"><?php echo $class['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="subject_id" required class="border rounded px-4 py-2">
                        <option value="">Select Subject</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?php echo $subject['id']; ?>"><?php echo $subject['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Assign</button>
                </form>
            </div>

            <!-- Current Assignments Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left">Teacher</th>
                            <th class="px-6 py-3 text-left">Class</th>
                            <th class="px-6 py-3 text-left">Subject</th>
                            <th class="px-6 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($teacher_assignments as $assignment): ?>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-3"><?php echo htmlspecialchars($assignment['teacher_name']); ?> (<?php echo htmlspecialchars($assignment['teacher_code']); ?>)</td>
                                <td class="px-6 py-3"><?php echo htmlspecialchars($assignment['class_name']); ?></td>
                                <td class="px-6 py-3"><?php echo htmlspecialchars($assignment['subject_name']); ?></td>
                                <td class="px-6 py-3 text-center">
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="remove_class">
                                        <input type="hidden" name="assignment_id" value="<?php echo $assignment['id']; ?>">
                                        <button type="submit" onclick="return confirm('Remove this assignment?')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($teacher_assignments)): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">No teacher-class assignments yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>