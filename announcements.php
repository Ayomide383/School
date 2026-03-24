<?php
require_once '../config.php';
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$message = '';
$error = '';

// Handle announcement deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $announcement_id = (int)$_POST['announcement_id'];
    $stmt = $pdo->prepare('DELETE FROM announcements WHERE id = ?');
    if ($stmt->execute([$announcement_id])) {
        $message = 'Announcement deleted successfully';
    } else {
        $error = 'Failed to delete announcement';
    }
}

// Handle announcement creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $title = sanitize($_POST['title']);
    $content = sanitize($_POST['content']);

    if ($title && $content) {
        $stmt = $pdo->prepare('INSERT INTO announcements (title, message, created_at) VALUES (?, ?, NOW())');
        if ($stmt->execute([$title, $content])) {
            $message = 'Announcement posted successfully';
        } else {
            $error = 'Failed to post announcement';
        }
    } else {
        $error = 'Title and content are required';
    }
}

// Fetch announcements
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

$stmt = $pdo->prepare('SELECT COUNT(*) as total FROM announcements');
$stmt->execute();
$total_announcements = $stmt->fetch()['total'];
$total_pages = ceil($total_announcements / $per_page);

$limit = (int)$per_page;
$offset_val = (int)$offset;
$query = "SELECT * FROM announcements ORDER BY created_at DESC LIMIT $limit OFFSET $offset_val";
$announcements = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Announcements - Admin</title>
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
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Manage Announcements</h2>

        <!-- Messages -->
        <?php if ($message): ?>
            <div class="bg-green-100 text-green-700 p-4 mb-4 rounded"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-4 mb-4 rounded"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Post Announcement Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Post New Announcement</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Title</label>
                    <input type="text" name="title" required class="w-full border rounded px-4 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Content</label>
                    <textarea name="content" rows="5" required class="w-full border rounded px-4 py-2"></textarea>
                </div>
                <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded">Post Announcement</button>
            </form>
        </div>

        <!-- Announcements List -->
        <div class="space-y-4">
            <?php foreach ($announcements as $announcement): ?>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-800"><?php echo $announcement['title']; ?></h3>
                            <p class="text-gray-600 mt-2"><?php echo nl2br($announcement['message']); ?></p>
                            <p class="text-sm text-gray-500 mt-3">Posted on <?php echo date('M d, Y - H:i', strtotime($announcement['created_at'])); ?></p>
                        </div>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="announcement_id" value="<?php echo $announcement['id']; ?>">
                            <button type="submit" onclick="return confirm('Are you sure?')" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm">Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="mt-8 flex justify-center gap-2">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i == $page): ?>
                        <button class="bg-indigo-600 text-white px-4 py-2 rounded"><?php echo $i; ?></button>
                    <?php else: ?>
                        <a href="?page=<?php echo $i; ?>" class="bg-white text-gray-800 border px-4 py-2 rounded hover:bg-gray-100"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>