<?php include '../../includes/header.php'; ?>
<?php require_once '../../config/db.php'; ?>

<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'faculty') {
    header("Location: ../auth/login.php");
    exit();
}
?>

<div class="container mx-auto px-4 py-8 min-h-screen">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Faculty Dashboard</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Welcome, Professor
            <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</p>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
        <div
            class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">My Courses</h3>
                <div class="text-blue-200 dark:text-blue-900 text-3xl">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
            <p class="text-gray-600 dark:text-gray-300 mb-6">View and manage courses assigned to you.</p>
            <a href="my_courses.php"
                class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">View
                Assigned Courses</a>
        </div>

        <div
            class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-teal-500 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Student Progress</h3>
                <div class="text-teal-200 dark:text-teal-900 text-3xl">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Track student performance and grades (Coming Soon).</p>
            <button
                class="bg-gray-300 dark:bg-gray-600 text-gray-500 dark:text-gray-400 font-bold py-2 px-4 rounded cursor-not-allowed">Coming
                Soon</button>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>