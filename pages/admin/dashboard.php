<?php include '../../includes/header.php'; ?>
<?php require_once '../../config/db.php'; ?>

<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch Stats
$total_students = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$total_courses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$pending_apps = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'pending'")->fetchColumn();
$total_apps = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(amount) FROM payments WHERE status = 'completed'")->fetchColumn();
$total_revenue = $total_revenue ? $total_revenue : 0;
?>

<div class="container mx-auto px-4 py-8 min-h-screen">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Admin Dashboard</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Welcome back, Administrator!</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Revenue</p>
            <h2 class="text-2xl font-bold text-green-600 dark:text-green-400">
                ₹<?php echo number_format($total_revenue); ?></h2>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Students Card -->
        <div
            class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-blue-600 dark:text-blue-400 mb-1"><?php echo $total_students; ?>
                    </h3>
                    <p class="text-gray-600 dark:text-gray-300 font-medium">Total Students</p>
                </div>
                <div class="text-blue-200 dark:text-blue-900 text-4xl">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>

        <!-- Courses Card -->
        <div
            class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-teal-500 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-teal-600 dark:text-teal-400 mb-1"><?php echo $total_courses; ?>
                    </h3>
                    <p class="text-gray-600 dark:text-gray-300 font-medium">Total Courses</p>
                </div>
                <div class="text-teal-200 dark:text-teal-900 text-4xl">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>

        <!-- Pending Apps Card -->
        <div
            class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-yellow-500 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-yellow-600 dark:text-yellow-400 mb-1">
                        <?php echo $pending_apps; ?></h3>
                    <p class="text-gray-600 dark:text-gray-300 font-medium">Pending Apps</p>
                </div>
                <div class="text-yellow-200 dark:text-yellow-900 text-4xl">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>

        <!-- Total Apps Card -->
        <div
            class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-gray-700 dark:border-gray-500 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-700 dark:text-gray-300 mb-1"><?php echo $total_apps; ?></h3>
                    <p class="text-gray-600 dark:text-gray-400 font-medium">Total Apps</p>
                </div>
                <div class="text-gray-200 dark:text-gray-700 text-4xl">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Application Statistics</h3>
            <canvas id="appChart"></canvas>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4">User Distribution</h3>
            <canvas id="userChart"></canvas>
        </div>
    </div>

    <!-- Quick Actions -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Quick Actions</h2>
        <div class="flex flex-wrap gap-4">
            <a href="courses.php"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition transform hover:-translate-y-1 flex items-center gap-2">
                <i class="fas fa-book-open"></i> Courses
            </a>
            <a href="applications.php"
                class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-3 px-6 rounded-lg shadow-md transition transform hover:-translate-y-1 flex items-center gap-2">
                <i class="fas fa-clipboard-check"></i> Applications
            </a>
            <a href="users.php"
                class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-3 px-6 rounded-lg shadow-md transition transform hover:-translate-y-1 flex items-center gap-2">
                <i class="fas fa-users"></i> Users
            </a>
            <a href="reviews.php"
                class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition transform hover:-translate-y-1 flex items-center gap-2">
                <i class="fas fa-star"></i> Reviews
            </a>
            <a href="payments.php"
                class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition transform hover:-translate-y-1 flex items-center gap-2">
                <i class="fas fa-money-bill-wave"></i> Payments
            </a>
            <a href="settings.php"
                class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition transform hover:-translate-y-1 flex items-center gap-2">
                <i class="fas fa-cogs"></i> Settings
            </a>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data from PHP
    const appStats = {
        pending: <?php echo $pending_apps; ?>,
        total: <?php echo $total_apps; ?>
    };

    const userStats = {
        students: <?php echo $total_students; ?>,
        faculty: <?php echo $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'faculty'")->fetchColumn(); ?>,
        admins: <?php echo $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn(); ?>
    };

    // Chart Configuration
    const chartConfig = {
        responsive: true,
        plugins: {
            legend: {
                labels: {
                    color: document.body.classList.contains('dark:bg-gray-900') ? '#fff' : '#333'
                }
            }
        },
        scales: {
            y: {
                ticks: { color: document.body.classList.contains('dark:bg-gray-900') ? '#ccc' : '#666' },
                grid: { color: document.body.classList.contains('dark:bg-gray-900') ? '#444' : '#ddd' }
            },
            x: {
                ticks: { color: document.body.classList.contains('dark:bg-gray-900') ? '#ccc' : '#666' },
                grid: { color: document.body.classList.contains('dark:bg-gray-900') ? '#444' : '#ddd' }
            }
        }
    };

    // App Chart
    new Chart(document.getElementById('appChart'), {
        type: 'bar',
        data: {
            labels: ['Total Applications', 'Pending', 'Approved', 'Rejected'],
            datasets: [{
                label: 'Applications',
                data: [appStats.total, appStats.pending, <?php echo $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'approved'")->fetchColumn(); ?>, <?php echo $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'rejected'")->fetchColumn(); ?>],
                backgroundColor: ['#4a90e2', '#f5a623', '#28a745', '#dc3545'],
                borderWidth: 1
            }]
        },
        options: chartConfig
    });

    // User Chart
    new Chart(document.getElementById('userChart'), {
        type: 'doughnut',
        data: {
            labels: ['Students', 'Faculty', 'Admins'],
            datasets: [{
                data: [userStats.students, userStats.faculty, userStats.admins],
                backgroundColor: ['#4a90e2', '#50e3c2', '#333'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#666' // Simplified for demo
                    }
                }
            }
        }
    });
</script>

<?php include '../../includes/footer.php'; ?>