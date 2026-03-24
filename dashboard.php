<?php
require_once '../config.php';
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

// Get dashboard statistics
$mysqli = new mysqli('localhost', 'root', '', 'school_system');

$total_students = $mysqli->query("SELECT COUNT(*) FROM students")->fetch_row()[0];
$total_teachers = $mysqli->query("SELECT COUNT(*) FROM teachers")->fetch_row()[0];
$total_classes = $mysqli->query("SELECT COUNT(*) FROM classes")->fetch_row()[0];
$total_announcements = $mysqli->query("SELECT COUNT(*) FROM announcements")->fetch_row()[0];
$total_assignments = $mysqli->query("SELECT COUNT(*) FROM assignments")->fetch_row()[0];
$total_subjects = $mysqli->query("SELECT COUNT(*) FROM subjects")->fetch_row()[0];

$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - School System</title>
    <link href="../assets/css/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Navigation Bar -->
    <nav class="bg-indigo-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center">
                <h1 class="text-2xl font-bold text-white">Admin Dashboard</h1>
            </div>
            <div class="flex items-center space-x-4">
                <a href="dashboard.php" class="text-white hover:text-indigo-100">Dashboard</a>
                <a href="students.php" class="text-white hover:text-indigo-100">Students</a>
                <a href="teachers.php" class="text-white hover:text-indigo-100">Teachers</a>
                <a href="classes.php" class="text-white hover:text-indigo-100">Classes</a>
                <a href="subjects.php" class="text-white hover:text-indigo-100">Subjects</a>
                <a href="announcements.php" class="text-white hover:text-indigo-100">Announcements</a>
                <a href="settings.php" class="text-white hover:text-indigo-100">Settings</a>
                <a href="results.php" class="text-white hover:text-indigo-100">Results</a>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto p-6">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Welcome, Admin!</h2>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <!-- Students Card -->
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold">TOTAL STUDENTS</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo $total_students; ?></p>
                    </div>
                    <a href="students.php" class="text-blue-600 hover:text-blue-800">
                        <svg class="w-12 h-12 opacity-20" fill="currentColor" viewBox="0 0 20 20"><path d="M10.5 1.5H3.75A2.25 2.25 0 001.5 3.75v12.5A2.25 2.25 0 003.75 18.5h12.5a2.25 2.25 0 002.25-2.25V9.5m-15-4h12m-12 4v8m4-12v12m4-12v12"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Teachers Card -->
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold">TOTAL TEACHERS</p>
                        <p class="text-3xl font-bold text-green-600"><?php echo $total_teachers; ?></p>
                    </div>
                    <a href="teachers.php" class="text-green-600 hover:text-green-800">
                        <svg class="w-12 h-12 opacity-20" fill="currentColor" viewBox="0 0 20 20"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Classes Card -->
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold">TOTAL CLASSES</p>
                        <p class="text-3xl font-bold text-purple-600"><?php echo $total_classes; ?></p>
                    </div>
                    <a href="classes.php" class="text-purple-600 hover:text-purple-800">
                        <svg class="w-12 h-12 opacity-20" fill="currentColor" viewBox="0 0 20 20"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Subjects Card -->
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold">TOTAL SUBJECTS</p>
                        <p class="text-3xl font-bold text-teal-600"><?php echo $total_subjects; ?></p>
                    </div>
                    <a href="subjects.php" class="text-teal-600 hover:text-teal-800">
                        <svg class="w-12 h-12 opacity-20" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a1 1 0 000 2h12a1 1 0 100-2H4zM4 7a1 1 0 000 2h12a1 1 0 100-2H4zM4 11a1 1 0 000 2h12a1 1 0 100-2H4zM4 15a1 1 0 000 2h12a1 1 0 100-2H4z"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Announcements Card -->
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold">ANNOUNCEMENTS</p>
                        <p class="text-3xl font-bold text-yellow-600"><?php echo $total_announcements; ?></p>
                    </div>
                    <a href="announcements.php" class="text-yellow-600 hover:text-yellow-800">
                        <svg class="w-12 h-12 opacity-20" fill="currentColor" viewBox="0 0 20 20"><path d="M2.93 5.93a6 6 0 1110.88 1.46l4.6 4.6a2 2 0 01-2.83 2.83l-4.6-4.6A6 6 0 012.93 5.93z"></path></svg>
                    </a>
                </div>
            </div>
            <!-- Assignments Card -->
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold">ASSIGNMENTS</p>
                        <p class="text-3xl font-bold text-indigo-600"><?php echo $total_assignments; ?></p>
                    </div>
                    <a href="javascript:void(0)" class="text-indigo-600 hover:text-indigo-800">
                        <svg class="w-12 h-12 opacity-20" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="students.php" class="bg-blue-50 m-3 hover:bg-blue-100 border-2 border-blue-200 rounded p-4 transition">
                    <p class="font-semibold text-blue-800">Manage Students</p>
                    <p class="text-sm text-blue-600">Add, edit, or remove students</p>
                </a>
                <a href="teachers.php" class="bg-green-50 m-3 hover:bg-green-100 border-2 border-green-200 rounded p-4 transition">
                    <p class="font-semibold text-green-800">Manage Teachers</p>
                    <p class="text-sm text-green-600">Add, edit, or remove teachers</p>
                </a>
                <a href="classes.php" class="bg-purple-50 m-3 hover:bg-purple-100 border-2 border-purple-200 rounded p-4 transition">
                    <p class="font-semibold text-purple-800">Manage Classes</p>
                    <p class="text-sm text-purple-600">Create or manage classes</p>
                </a>
                <a href="announcements.php" class="bg-yellow-50 m-3 hover:bg-yellow-100 border-2 border-yellow-200 rounded p-4 transition">
                    <p class="font-semibold text-yellow-800">Post Announcements</p>
                    <p class="text-sm text-yellow-600">Create new announcements</p>
                </a>
            </div>
        </div>
    </main>
</body>
</html>