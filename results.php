<?php
require_once '../config.php';
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'approve') {
            $result_id = (int)$_POST['result_id'];
            try {
                $stmt = $pdo->prepare('UPDATE results SET status = "approved", reviewed_by = ? WHERE id = ?');
                $stmt->execute([$_SESSION['user_id'], $result_id]);
                $message = 'Result approved!';
            } catch (PDOException $e) {
                $error = 'Failed to approve result: ' . $e->getMessage();
            }
        } elseif ($_POST['action'] === 'reject') {
            $result_id = (int)$_POST['result_id'];
            try {
                $stmt = $pdo->prepare('UPDATE results SET status = "rejected", reviewed_by = ? WHERE id = ?');
                $stmt->execute([$_SESSION['user_id'], $result_id]);
                $message = 'Result rejected!';
            } catch (PDOException $e) {
                $error = 'Failed to reject result: ' . $e->getMessage();
            }
        }
    }
}

// Fetch all results with student names and status
$stmt = $pdo->prepare('
    SELECT r.*, s.name as student_name
    FROM results r
    JOIN students s ON r.student_id = s.id
    ORDER BY r.status ASC, r.created_at DESC
');
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Results - Admin Portal</title>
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

    <div class="max-w-7xl mx-auto px-4 py-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Student Results</h1>
            <a href="dashboard.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Back to Dashboard</a>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded mb-6"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded mb-6"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold text-gray-800 mb-4">All Student Results</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Term</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Session</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Average</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Position</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Report</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($results as $result): ?>
                            <tr>
                                <td class="px-4 py-2 whitespace-nowrap"><?php echo htmlspecialchars($result['student_name']); ?></td>
                                <td class="px-4 py-2 whitespace-nowrap"><?php echo htmlspecialchars($result['term']); ?></td>
                                <td class="px-4 py-2 whitespace-nowrap"><?php echo htmlspecialchars($result['session']); ?></td>
                                <td class="px-4 py-2 whitespace-nowrap"><?php echo htmlspecialchars($result['total']); ?></td>
                                <td class="px-4 py-2 whitespace-nowrap"><?php echo htmlspecialchars($result['average']); ?></td>
                                <td class="px-4 py-2 whitespace-nowrap"><?php echo htmlspecialchars($result['grade']); ?></td>
                                <td class="px-4 py-2 whitespace-nowrap"><?php echo htmlspecialchars($result['position']); ?></td>
                                <td class="px-4 py-2 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        <?php echo $result['status'] === 'approved' ? 'bg-green-100 text-green-800' : 
                                                  ($result['status'] === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'); ?>">
                                        <?php echo ucfirst($result['status']); ?>
                                    </span>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap">
                                    <?php if ($result['report_sheet']): ?>
                                        <a href="../uploads/<?php echo htmlspecialchars($result['report_sheet']); ?>" target="_blank" class="text-blue-600 hover:text-blue-800">View</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap">
                                    <?php if ($result['status'] === 'pending'): ?>
                                        <form method="POST" class="inline mr-2">
                                            <input type="hidden" name="action" value="approve">
                                            <input type="hidden" name="result_id" value="<?php echo $result['id']; ?>">
                                            <button type="submit" class="text-green-600 hover:text-green-800">Approve</button>
                                        </form>
                                        <form method="POST" class="inline">
                                            <input type="hidden" name="action" value="reject">
                                            <input type="hidden" name="result_id" value="<?php echo $result['id']; ?>">
                                            <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800">Reject</button>
                                        </form>
                                    <?php else: ?>
                                        Reviewed
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>