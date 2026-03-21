<?php require_once '../config/db.php'; ?>
<?php require_once '../includes/functions.php'; ?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
    header('Location: auth/login.php');
    exit;
}

$transaction_id = trim($_GET['transaction_id'] ?? '');
$course_id = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;

$payment = null;
$course = null;

if ($transaction_id !== '') {
    $payment_stmt = $pdo->prepare('SELECT id, transaction_id, amount, status, course_id, created_at FROM payments WHERE transaction_id = ? AND user_id = ? LIMIT 1');
    $payment_stmt->execute([$transaction_id, $_SESSION['user_id']]);
    $payment = $payment_stmt->fetch();

    if ($payment && (int) $payment['course_id'] > 0) {
        $course_stmt = $pdo->prepare('SELECT id, title, course_code, duration FROM courses WHERE id = ? LIMIT 1');
        $course_stmt->execute([(int) $payment['course_id']]);
        $course = $course_stmt->fetch();
    } elseif ($course_id > 0) {
        $course_stmt = $pdo->prepare('SELECT id, title, course_code, duration FROM courses WHERE id = ? LIMIT 1');
        $course_stmt->execute([$course_id]);
        $course = $course_stmt->fetch();
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container mx-auto px-4 py-16 min-h-screen">
    <div class="max-w-2xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 border-t-4 border-green-500">
        <?php if ($payment && $payment['status'] === 'completed'): ?>
            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check text-3xl text-green-600 dark:text-green-400"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Payment Successful</h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Your payment is complete and your course application has been submitted.</p>
            </div>

            <div class="space-y-4 bg-gray-50 dark:bg-gray-700/40 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500 dark:text-gray-300">Transaction ID</span>
                    <span class="font-semibold text-gray-900 dark:text-white"><?php echo htmlspecialchars($payment['transaction_id']); ?></span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500 dark:text-gray-300">Amount Paid</span>
                    <span class="font-semibold text-gray-900 dark:text-white">Rs <?php echo number_format((float) $payment['amount'], 2); ?></span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500 dark:text-gray-300">Payment Date</span>
                    <span class="font-semibold text-gray-900 dark:text-white"><?php echo date('d M Y, h:i A', strtotime($payment['created_at'])); ?></span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500 dark:text-gray-300">Status</span>
                    <span class="font-semibold text-green-600 dark:text-green-400 capitalize"><?php echo htmlspecialchars($payment['status']); ?></span>
                </div>
                <?php if ($course): ?>
                    <hr class="border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between gap-4">
                        <span class="text-gray-500 dark:text-gray-300">Course</span>
                        <span class="font-semibold text-gray-900 dark:text-white"><?php echo htmlspecialchars($course['title']); ?></span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-gray-500 dark:text-gray-300">Course Code</span>
                        <span class="font-semibold text-gray-900 dark:text-white"><?php echo htmlspecialchars($course['course_code']); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <a href="student/dashboard.php" class="text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-5 rounded-lg transition">Go To Dashboard</a>
                <a href="courses.php" class="text-center bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-semibold py-3 px-5 rounded-lg transition">Browse More Courses</a>
            </div>
        <?php else: ?>
            <div class="text-center">
                <div class="w-20 h-20 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-times text-3xl text-red-600 dark:text-red-400"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Payment Record Not Found</h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2">We could not verify this payment record. Please try from the course page again.</p>
                <a href="courses.php" class="inline-block mt-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition">Back To Courses</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
