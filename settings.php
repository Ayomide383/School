<?php
require_once '../config.php';
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $school_name = sanitize($_POST['school_name']);
    $academic_session = sanitize($_POST['academic_session']);
    $term = sanitize($_POST['term']);
    $logo_path = null;

    // Handle logo upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed) && $_FILES['logo']['size'] < 2 * 1024 * 1024) { // 2MB
            $logo_path = 'logo_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['logo']['tmp_name'], '../uploads/' . $logo_path);
        } else {
            $error = 'Invalid logo file. Only JPG, PNG, GIF under 2MB allowed.';
        }
    }

    if (empty($error)) {
        try {
            $stmt = $pdo->prepare('UPDATE settings SET school_name = ?, logo = COALESCE(?, logo), academic_session = ?, term = ? WHERE id = 1');
            $stmt->execute([$school_name, $logo_path, $academic_session, $term]);
            $message = 'Settings updated successfully!';
        } catch (PDOException $e) {
            $error = 'Failed to update settings: ' . $e->getMessage();
        }
    }
}

// Fetch current settings
$stmt = $pdo->query('SELECT * FROM settings WHERE id = 1');
$settings = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Portal</title>
    <link href="../assets/css/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="dashboard.php" class="text-xl font-bold text-gray-800">Admin Portal</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="dashboard.php" class="text-gray-700 hover:text-gray-900">Dashboard</a>
                    <a href="../logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">School Settings</h1>
            <a href="dashboard.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Back to Dashboard</a>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded mb-6"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded mb-6"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">School Name</label>
                    <input type="text" name="school_name" value="<?php echo htmlspecialchars($settings['school_name'] ?? ''); ?>" required class="w-full p-3 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Academic Session</label>
                    <input type="text" name="academic_session" value="<?php echo htmlspecialchars($settings['academic_session'] ?? ''); ?>" required class="w-full p-3 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Term</label>
                    <input type="text" name="term" value="<?php echo htmlspecialchars($settings['term'] ?? ''); ?>" required class="w-full p-3 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">School Logo</label>
                    <?php if (!empty($settings['logo'])): ?>
                        <div class="mb-2">
                            <img src="../uploads/<?php echo htmlspecialchars($settings['logo']); ?>" alt="Current Logo" class="h-16 w-auto">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="logo" accept="image/*" class="w-full p-2 border border-gray-300 rounded">
                    <p class="text-xs text-gray-500 mt-1">Upload a new logo (JPG, PNG, GIF, max 2MB). Leave empty to keep current.</p>
                </div>

                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">Update Settings</button>
            </form>
        </div>
    </div>
</body>
</html>