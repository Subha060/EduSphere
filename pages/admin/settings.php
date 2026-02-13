<?php include '../../includes/header.php'; ?>
<?php require_once '../../config/db.php'; ?>

<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$msg = "";
// Mock Settings Save
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $msg = "Invalid CSRF Token.";
    } else {
        $msg = "Settings saved successfully (Simulation).";
    }
}
?>

<div class="container mx-auto px-4 py-8 min-h-screen">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-8">System Settings</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- General Settings -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 transition-colors duration-300">
            <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-white border-b dark:border-gray-700 pb-2">
                General Configuration</h3>
            <?php if ($msg): ?>
                <div class="mb-4 text-green-600 bg-green-100 p-2 rounded border border-green-400">
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">University
                        Name</label>
                    <input type="text" name="uni_name" value="EduSphere"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Contact Email</label>
                    <input type="email" name="contact_email" value="admin@edusphere.com"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                </div>
                <div class="mb-4">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" checked class="form-checkbox text-blue-600 h-5 w-5">
                        <span class="text-gray-700 dark:text-gray-300">Enable Student Registration</span>
                    </label>
                </div>
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition shadow-md">Save
                    Changes</button>
            </form>
        </div>

        <!-- System Info -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 transition-colors duration-300">
            <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-white border-b dark:border-gray-700 pb-2">
                System Information</h3>
            <ul class="space-y-3 text-gray-600 dark:text-gray-300">
                <li class="flex justify-between">
                    <span class="font-medium">PHP Version:</span>
                    <span>
                        <?php echo phpversion(); ?>
                    </span>
                </li>
                <li class="flex justify-between">
                    <span class="font-medium">Server Software:</span>
                    <span>
                        <?php echo $_SERVER['SERVER_SOFTWARE']; ?>
                    </span>
                </li>
                <li class="flex justify-between">
                    <span class="font-medium">Database:</span>
                    <span>MySQL</span>
                </li>
                <li class="flex justify-between">
                    <span class="font-medium">App Version:</span>
                    <span>1.0.0</span>
                </li>
            </ul>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>