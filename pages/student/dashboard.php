<?php
// Authentication must happen BEFORE including header.php
// Note: session_start() is called by header.php, so we don't need it here
require_once '../../config/db.php';

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>
<?php include '../../includes/header.php'; ?>

<?php
// Fetch Applications
$stmt = $pdo->prepare("
SELECT a.*, c.title, c.course_code
FROM applications a
JOIN courses c ON a.course_id = c.id
WHERE a.user_id = ?
ORDER BY a.applied_at DESC
");
$stmt->execute([$user_id]);
$applications = $stmt->fetchAll();
?>

<div class="container mx-auto px-4 py-8 min-h-screen">
    <div class="mb-8">
        <h1 class="responsive-h1 font-bold text-gray-800 dark:text-white">Student Dashboard</h1>
        <p class="responsive-body text-gray-600 dark:text-gray-400 mt-2">Welcome back,
            <?php echo htmlspecialchars($_SESSION['full_name']); ?>!
        </p>
    </div>

    <!-- Quick Actions -->
    <div class="mb-10">
        <h2 class="responsive-h2 font-bold text-gray-800 dark:text-white mb-6">Quick Actions</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="../courses.php"
                class="group bg-gradient-to-br from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-3 relative overflow-hidden">
                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
                <i class="fas fa-search text-lg"></i>
                <span class="responsive-button">Browse Courses</span>
            </a>
            <a href="profile.php"
                class="group bg-gradient-to-br from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-3 relative overflow-hidden">
                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
                <i class="fas fa-user-edit text-lg"></i>
                <span class="responsive-button">Edit Profile</span>
            </a>
            <a href="profile.php#payment-history"
                class="group bg-gradient-to-br from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-semibold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-3 relative overflow-hidden sm:col-span-2 lg:col-span-1">
                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
                <i class="fas fa-history text-lg"></i>
                <span class="responsive-button">Payment History</span>
            </a>
        </div>
    </div>

    <!-- Applications Section -->
    <div
        class="bg-white/40 dark:bg-slate-800/40 backdrop-blur-md border border-white/20 dark:border-slate-700/30 rounded-2xl shadow-xl overflow-hidden transition-all duration-300 hover:shadow-2xl">
        <div
            class="bg-gradient-to-r from-blue-600/10 to-purple-600/10 dark:from-blue-600/20 dark:to-purple-600/20 p-4 md:p-6 border-b border-gray-200/50 dark:border-slate-700/50">
            <h3 class="responsive-h3 font-bold text-gray-800 dark:text-white flex items-center gap-3">
                <div
                    class="w-10 h-10 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center shadow-md">
                    <i class="fas fa-graduation-cap text-white text-lg"></i>
                </div>
                <span>My Applications / Enrolled Courses</span>
            </h3>
        </div>

        <?php if (count($applications) > 0): ?>
            <!-- Desktop Table View (hidden on mobile) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-gradient-to-r from-gray-50 to-blue-50 dark:from-slate-700 dark:to-slate-600 text-gray-700 dark:text-gray-200 uppercase responsive-body-sm font-semibold leading-normal">
                            <th class="py-4 px-6 text-left">Course</th>
                            <th class="py-4 px-6 text-left">Code</th>
                            <th class="py-4 px-6 text-left">Status</th>
                            <th class="py-4 px-6 text-left">Applied Date</th>
                            <th class="py-4 px-6 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 dark:text-gray-300 responsive-body">
                        <?php foreach ($applications as $app): ?>
                            <tr
                                class="border-b border-gray-200 dark:border-slate-700 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition">
                                <td class="py-3 px-6 text-left font-medium"><?php echo htmlspecialchars($app['title']); ?></td>
                                <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($app['course_code']); ?></td>
                                <td class="py-3 px-6 text-left">
                                    <span
                                        class="py-1 px-3 rounded-full text-xs font-bold uppercase
                                        <?php echo $app['status'] == 'approved' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' :
                                            ($app['status'] == 'rejected' ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400' :
                                                'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400'); ?>">
                                        <?php echo $app['status']; ?>
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-left"><?php echo date('M d, Y', strtotime($app['applied_at'])); ?>
                                </td>
                                <td class="py-3 px-6 text-center">
                                    <a href="../course_details.php?id=<?php echo $app['course_id']; ?>"
                                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition shadow-sm hover:shadow-md responsive-body-sm font-medium">
                                        <i class="fas fa-eye text-xs"></i>
                                        View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View (hidden on desktop) -->
            <div class="md:hidden divide-y divide-gray-200 dark:divide-slate-700">
                <?php foreach ($applications as $app): ?>
                    <div class="p-4 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition">
                        <div class="flex justify-between items-start mb-3">
                            <h4 class="text-base font-semibold text-gray-800 dark:text-white pr-2">
                                <?php echo htmlspecialchars($app['title']); ?>
                            </h4>
                            <span
                                class="py-1 px-3 rounded-full text-xs font-bold uppercase whitespace-nowrap
                                <?php echo $app['status'] == 'approved' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' :
                                    ($app['status'] == 'rejected' ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400' :
                                        'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400'); ?>">
                                <?php echo $app['status']; ?>
                            </span>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                                <i class="fas fa-code text-xs w-4"></i>
                                <span class="font-mono"><?php echo htmlspecialchars($app['course_code']); ?></span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                                <i class="fas fa-calendar text-xs w-4"></i>
                                <span><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></span>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-t border-gray-200 dark:border-slate-700">
                            <a href="../course_details.php?id=<?php echo $app['course_id']; ?>"
                                class="inline-flex items-center gap-2 text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium text-sm">
                                <i class="fas fa-arrow-right"></i>
                                View Course Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-6 md:p-12 text-center">
                <div
                    class="w-16 h-16 md:w-24 md:h-24 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-graduation-cap text-3xl md:text-4xl text-gray-400 dark:text-gray-500"></i>
                </div>
                <p class="text-gray-500 dark:text-gray-400 text-base md:text-lg">You haven't applied to any courses yet.</p>
                <a href="../courses.php"
                    class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                    Browse Courses
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>