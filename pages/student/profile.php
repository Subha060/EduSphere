<?php include '../../includes/header.php'; ?>
<?php require_once '../../config/db.php'; ?>
<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

// Update Profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $new_password = trim($_POST['password']);
    $current_password = trim($_POST['current_password'] ?? '');
    $error = "";

    if (!empty($full_name)) {
        // If user wants to change password
        if (!empty($new_password)) {
            // Require current password verification for students and faculty
            if (empty($current_password)) {
                $msg = "Please enter your current password to update your password.";
            } else {
                // Verify current password
                $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $user_data = $stmt->fetch();

                if (password_verify($current_password, $user_data['password'])) {
                    // Current password is correct, update with new password
                    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, password = ? WHERE id = ?");
                    if ($stmt->execute([$full_name, $hashed, $user_id])) {
                        $msg = "Profile and password updated successfully!";
                        $_SESSION['full_name'] = $full_name;
                    } else {
                        $msg = "Failed to update profile.";
                    }
                } else {
                    $msg = "Current password is incorrect.";
                }
            }
        } else {
            // Only updating name, no password change
            $stmt = $pdo->prepare("UPDATE users SET full_name = ? WHERE id = ?");
            if ($stmt->execute([$full_name, $user_id])) {
                $msg = "Profile updated successfully!";
                $_SESSION['full_name'] = $full_name;
            } else {
                $msg = "Failed to update profile.";
            }
        }
    } else {
        $msg = "Full Name cannot be empty.";
    }
}

// Fetch User
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch Applied Courses
$stmt = $pdo->prepare("
    SELECT a.*, c.title, c.course_code 
    FROM applications a 
    JOIN courses c ON a.course_id = c.id 
    WHERE a.user_id = ? 
    ORDER BY a.applied_at DESC
");
$stmt->execute([$user_id]);
$applications = $stmt->fetchAll();

// Fetch Payment History
$stmt = $pdo->prepare("SELECT * FROM payments WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$payments = $stmt->fetchAll();
?>

<div class="container mx-auto px-4 py-6 md:py-10 min-h-screen">
    <!-- Page Header -->
    <div class="mb-6 md:mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 dark:text-white">My Profile</h1>
        <p class="text-sm md:text-base text-gray-600 dark:text-gray-400 mt-1">Manage your account settings and view your
            activity</p>
    </div>

    <!-- Alert Messages -->
    <?php if ($msg): ?>
        <div
            class="bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 px-4 py-3 rounded-lg mb-4 md:mb-6 shadow-sm">
            <div class="flex items-center gap-2">
                <i class="fas fa-info-circle"></i>
                <span><?php echo $msg; ?></span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tab Navigation -->
    <div
        class="bg-white dark:bg-slate-800 rounded-xl shadow-md border border-gray-200 dark:border-slate-700 overflow-hidden">
        <!-- Tab Headers -->
        <div class="flex border-b border-gray-200 dark:border-slate-700 overflow-x-auto">
            <button onclick="switchTab('profile')" id="tab-profile"
                class="tab-button flex-1 px-4 md:px-6 py-3 md:py-4 font-medium text-sm md:text-base transition-all whitespace-nowrap border-b-2 border-blue-600 text-blue-600 dark:text-blue-400">
                <i class="fas fa-user-circle mr-2"></i>
                <span class="hidden sm:inline">Account </span>Info
            </button>
            <button onclick="switchTab('courses')" id="tab-courses"
                class="tab-button flex-1 px-4 md:px-6 py-3 md:py-4 font-medium text-sm md:text-base transition-all whitespace-nowrap border-b-2 border-transparent text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">
                <i class="fas fa-graduation-cap mr-2"></i>
                <span class="hidden sm:inline">Applied </span>Courses
                <?php if (count($applications) > 0): ?>
                    <span
                        class="ml-1 px-2 py-0.5 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs rounded-full"><?php echo count($applications); ?></span>
                <?php endif; ?>
            </button>
            <button onclick="switchTab('payments')" id="tab-payments"
                class="tab-button flex-1 px-4 md:px-6 py-3 md:py-4 font-medium text-sm md:text-base transition-all whitespace-nowrap border-b-2 border-transparent text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">
                <i class="fas fa-history mr-2"></i>
                <span class="hidden sm:inline">Payment </span>History
                <?php if (count($payments) > 0): ?>
                    <span
                        class="ml-1 px-2 py-0.5 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 text-xs rounded-full"><?php echo count($payments); ?></span>
                <?php endif; ?>
            </button>
        </div>

        <!-- Tab Content -->
        <div class="p-4 md:p-8">
            <!-- Profile Tab Content -->
            <div id="content-profile" class="tab-content">
                <form method="POST" class="space-y-4 md:space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        <div class="md:col-span-2">
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fas fa-envelope text-gray-400 mr-1"></i> Email Address
                            </label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled
                                class="w-full px-4 py-2.5 md:py-3 border border-gray-300 dark:border-slate-600 rounded-lg bg-gray-50 dark:bg-slate-700 text-gray-500 dark:text-gray-400 cursor-not-allowed text-sm md:text-base">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Email cannot be changed</p>
                        </div>

                        <div class="md:col-span-2">
                            <label for="full_name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fas fa-user text-gray-400 mr-1"></i> Full Name
                            </label>
                            <input type="text" name="full_name" id="full_name"
                                value="<?php echo htmlspecialchars($user['full_name']); ?>" required
                                class="w-full px-4 py-2.5 md:py-3 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition text-sm md:text-base">
                        </div>
                    </div>

                    <div class="border-t border-gray-200 dark:border-slate-700 pt-4 md:pt-6 mt-4 md:mt-6">
                        <h3
                            class="text-base md:text-lg font-semibold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                            <i class="fas fa-lock text-gray-400"></i>
                            Change Password
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div>
                                <label for="current_password"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Current Password
                                </label>
                                <input type="password" name="current_password" id="current_password"
                                    placeholder="••••••••"
                                    class="w-full px-4 py-2.5 md:py-3 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition text-sm md:text-base">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Required to update password</p>
                            </div>

                            <div>
                                <label for="password"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    New Password
                                </label>
                                <input type="password" name="password" id="password" placeholder="••••••••"
                                    class="w-full px-4 py-2.5 md:py-3 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition text-sm md:text-base">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Leave blank to keep current</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit"
                            class="w-full md:w-auto px-6 py-2.5 md:py-3 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-medium rounded-lg transition shadow-md hover:shadow-lg transform hover:scale-[1.02] text-sm md:text-base">
                            <i class="fas fa-save mr-2"></i>Update Profile
                        </button>
                    </div>
                </form>
            </div>

            <!-- Applied Courses Tab Content -->
            <div id="content-courses" class="tab-content hidden">
                <?php if (count($applications) > 0): ?>
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 dark:bg-slate-700 border-b border-gray-200 dark:border-slate-600">
                                    <th class="p-3 md:p-4 text-gray-700 dark:text-gray-200 font-semibold text-sm">Course
                                    </th>
                                    <th class="p-3 md:p-4 text-gray-700 dark:text-gray-200 font-semibold text-sm">Code</th>
                                    <th class="p-3 md:p-4 text-gray-700 dark:text-gray-200 font-semibold text-sm">Status
                                    </th>
                                    <th class="p-3 md:p-4 text-gray-700 dark:text-gray-200 font-semibold text-sm">Applied
                                        Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $app): ?>
                                    <tr
                                        class="border-b border-gray-200 dark:border-slate-700 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition">
                                        <td class="p-3 md:p-4 text-gray-800 dark:text-gray-200 font-medium">
                                            <?php echo htmlspecialchars($app['title']); ?></td>
                                        <td class="p-3 md:p-4 text-gray-600 dark:text-gray-400 font-mono text-sm">
                                            <?php echo htmlspecialchars($app['course_code']); ?></td>
                                        <td class="p-3 md:p-4">
                                            <span
                                                class="px-3 py-1 rounded-full text-xs font-bold <?php echo $app['status'] == 'approved' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : ($app['status'] == 'rejected' ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400' : 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400'); ?>">
                                                <?php echo ucfirst($app['status']); ?>
                                            </span>
                                        </td>
                                        <td class="p-3 md:p-4 text-gray-600 dark:text-gray-400 text-sm">
                                            <?php echo date('M d, Y', strtotime($app['applied_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden space-y-3">
                        <?php foreach ($applications as $app): ?>
                            <div
                                class="bg-gray-50 dark:bg-slate-700/50 rounded-lg p-4 border border-gray-200 dark:border-slate-600">
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm flex-1 pr-2">
                                        <?php echo htmlspecialchars($app['title']); ?>
                                    </h3>
                                    <span
                                        class="px-2 py-1 rounded-full text-xs font-bold whitespace-nowrap <?php echo $app['status'] == 'approved' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : ($app['status'] == 'rejected' ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400' : 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400'); ?>">
                                        <?php echo ucfirst($app['status']); ?>
                                    </span>
                                </div>
                                <div class="space-y-1 text-sm">
                                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                                        <i class="fas fa-code w-5 text-xs"></i>
                                        <span class="font-mono"><?php echo htmlspecialchars($app['course_code']); ?></span>
                                    </div>
                                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                                        <i class="fas fa-calendar w-5 text-xs"></i>
                                        <span><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8 md:py-12">
                        <div
                            class="w-16 h-16 md:w-20 md:h-20 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-graduation-cap text-2xl md:text-3xl text-gray-400 dark:text-gray-500"></i>
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm md:text-base mb-4">You have not applied to any
                            courses yet.</p>
                        <a href="../courses.php"
                            class="inline-block px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition text-sm">
                            <i class="fas fa-search mr-2"></i>Browse Courses
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Payment History Tab Content -->
            <div id="content-payments" class="tab-content hidden">
                <?php if (count($payments) > 0): ?>
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 dark:bg-slate-700 border-b border-gray-200 dark:border-slate-600">
                                    <th class="p-3 md:p-4 text-gray-700 dark:text-gray-200 font-semibold text-sm">
                                        Transaction ID</th>
                                    <th class="p-3 md:p-4 text-gray-700 dark:text-gray-200 font-semibold text-sm">Amount
                                    </th>
                                    <th class="p-3 md:p-4 text-gray-700 dark:text-gray-200 font-semibold text-sm">Status
                                    </th>
                                    <th class="p-3 md:p-4 text-gray-700 dark:text-gray-200 font-semibold text-sm">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payments as $pay): ?>
                                    <tr
                                        class="border-b border-gray-200 dark:border-slate-700 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition">
                                        <td class="p-3 md:p-4 font-mono text-xs md:text-sm text-gray-600 dark:text-gray-400">
                                            <?php echo htmlspecialchars($pay['transaction_id']); ?></td>
                                        <td class="p-3 md:p-4 font-bold text-gray-800 dark:text-gray-200">
                                            ₹<?php echo number_format($pay['amount'], 2); ?></td>
                                        <td class="p-3 md:p-4">
                                            <?php
                                            $status = trim(strtolower($pay['status']));
                                            $status_classes = '';
                                            $status_icon = '';
                                            switch ($status) {
                                                case 'completed':
                                                    $status_classes = 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400';
                                                    $status_icon = 'fa-check-circle';
                                                    break;
                                                case 'pending':
                                                    $status_classes = 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400';
                                                    $status_icon = 'fa-clock';
                                                    break;
                                                case 'refunded':
                                                    $status_classes = 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400';
                                                    $status_icon = 'fa-undo';
                                                    break;
                                                case 'failed':
                                                default:
                                                    $status_classes = 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400';
                                                    $status_icon = 'fa-times-circle';
                                                    break;
                                            }
                                            $display_status = ucfirst($status);
                                            ?>
                                            <span
                                                class="px-3 py-1 rounded-full text-xs font-bold uppercase inline-flex items-center gap-1.5 <?php echo $status_classes; ?>">
                                                <i class="fas <?php echo $status_icon; ?>"></i>
                                                <?php echo $display_status; ?>
                                            </span>
                                        </td>
                                        <td class="p-3 md:p-4 text-gray-600 dark:text-gray-400 text-sm">
                                            <?php echo date('M d, Y', strtotime($pay['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden space-y-3">
                        <?php foreach ($payments as $pay): ?>
                            <?php
                            $status = trim(strtolower($pay['status']));
                            $status_classes = $status_icon = '';
                            switch ($status) {
                                case 'completed':
                                    $status_classes = 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400';
                                    $status_icon = 'fa-check-circle';
                                    break;
                                case 'pending':
                                    $status_classes = 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400';
                                    $status_icon = 'fa-clock';
                                    break;
                                case 'refunded':
                                    $status_classes = 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400';
                                    $status_icon = 'fa-undo';
                                    break;
                                default:
                                    $status_classes = 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400';
                                    $status_icon = 'fa-times-circle';
                            }
                            $display_status = ucfirst($status);
                            ?>
                            <div
                                class="bg-gray-50 dark:bg-slate-700/50 rounded-lg p-4 border border-gray-200 dark:border-slate-600">
                                <div class="flex justify-between items-start mb-3">
                                    <span
                                        class="font-bold text-lg text-gray-800 dark:text-white">₹<?php echo number_format($pay['amount'], 2); ?></span>
                                    <span
                                        class="px-2 py-1 rounded-full text-xs font-bold uppercase inline-flex items-center gap-1 <?php echo $status_classes; ?>">
                                        <i class="fas <?php echo $status_icon; ?>"></i>
                                        <?php echo $display_status; ?>
                                    </span>
                                </div>
                                <div class="space-y-1 text-sm">
                                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                                        <i class="fas fa-hashtag w-5 text-xs"></i>
                                        <span
                                            class="font-mono text-xs truncate"><?php echo htmlspecialchars($pay['transaction_id']); ?></span>
                                    </div>
                                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                                        <i class="fas fa-calendar w-5 text-xs"></i>
                                        <span><?php echo date('M d, Y', strtotime($pay['created_at'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8 md:py-12">
                        <div
                            class="w-16 h-16 md:w-20 md:h-20 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-receipt text-2xl md:text-3xl text-gray-400 dark:text-gray-500"></i>
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm md:text-base">No payment records found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    function switchTab(tabName) {
        const allContents = document.querySelectorAll('.tab-content');
        allContents.forEach(content => content.classList.add('hidden'));

        const allTabs = document.querySelectorAll('.tab-button');
        allTabs.forEach(tab => {
            tab.classList.remove('border-blue-600', 'text-blue-600', 'dark:text-blue-400');
            tab.classList.add('border-transparent', 'text-gray-600', 'dark:text-gray-400');
        });

        document.getElementById('content-' + tabName).classList.remove('hidden');

        const activeTab = document.getElementById('tab-' + tabName);
        activeTab.classList.remove('border-transparent', 'text-gray-600', 'dark:text-gray-400');
        activeTab.classList.add('border-blue-600', 'text-blue-600', 'dark:text-blue-400');
    }

    window.addEventListener('DOMContentLoaded', () => {
        const hash = window.location.hash.substring(1);
        if (hash === 'payment-history') {
            switchTab('payments');
        } else if (hash === 'courses') {
            switchTab('courses');
        }
    });
</script>

<?php include '../../includes/footer.php'; ?>