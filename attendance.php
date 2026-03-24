<?php
require_once '../config.php';
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

// Get attendance statistics
$stmt = $pdo->prepare('
    SELECT 
        s.id, 
        s.name, 
        s.student_id,
        COUNT(a.id) as total_days,
        SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END) as present_days,
        CASE 
            WHEN COUNT(a.id) = 0 THEN 0 
            ELSE ROUND((SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 1)
        END as attendance_percentage
    FROM students s
    LEFT JOIN attendance a ON s.id = a.student_id
    GROUP BY s.id, s.name, s.student_id
    ORDER BY s.name ASC
');
$stmt->execute();
$attendance_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get overall statistics
$total_students = count($attendance_data);
$avg_attendance = 0;
if ($total_students > 0) {
    $total_percent = 0;
    foreach ($attendance_data as $record) {
        $total_percent += $record['attendance_percentage'];
    }
    $avg_attendance = round($total_percent / $total_students, 1);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Reports - Admin</title>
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
                <a href="announcements.php" class="text-white hover:text-indigo-100">Announcements</a>
                <a href="attendance.php" class="text-white hover:text-indigo-100">Reports</a>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto p-6">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Attendance Reports</h2>

        <!-- Statistics Card -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">AVERAGE ATTENDANCE</p>
                    <p class="text-4xl font-bold text-indigo-600"><?php echo $avg_attendance; ?>%</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm font-semibold">TOTAL STUDENTS</p>
                    <p class="text-4xl font-bold text-blue-600"><?php echo $total_students; ?></p>
                </div>
            </div>
        </div>

        <!-- Attendance Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left">Student ID</th>
                        <th class="px-6 py-3 text-left">Name</th>
                        <th class="px-6 py-3 text-center">Total Days</th>
                        <th class="px-6 py-3 text-center">Present Days</th>
                        <th class="px-6 py-3 text-center">Attendance %</th>
                        <th class="px-6 py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendance_data as $record): ?>
                        <?php 
                            $percentage = $record['attendance_percentage'];
                            $status = $percentage >= 75 ? 'Good' : 'Need Improvement';
                            $status_color = $percentage >= 75 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                        ?>
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-6 py-3"><?php echo $record['student_id']; ?></td>
                            <td class="px-6 py-3"><?php echo $record['name']; ?></td>
                            <td class="px-6 py-3 text-center"><?php echo $record['total_days']; ?></td>
                            <td class="px-6 py-3 text-center"><?php echo $record['present_days']; ?></td>
                            <td class="px-6 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="w-24 bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo $percentage; ?>%"></div>
                                    </div>
                                    <span class="font-semibold"><?php echo $percentage; ?>%</span>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <span class="<?php echo $status_color; ?> px-3 py-1 rounded-full text-sm font-semibold">
                                    <?php echo $status; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>