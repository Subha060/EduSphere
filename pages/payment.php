<?php require_once '../config/db.php'; ?>
<?php require_once '../includes/functions.php'; ?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$course_id = isset($_GET['course_id']) ? (int) $_GET['course_id'] : (isset($_POST['course_id']) ? (int) $_POST['course_id'] : 0);
$course = null;
$logged_in_user = null;

if ($course_id > 0) {
    $course_stmt = $pdo->prepare("SELECT id, title, fees FROM courses WHERE id = ? LIMIT 1");
    $course_stmt->execute([$course_id]);
    $course = $course_stmt->fetch();
}

if (isset($_SESSION['user_id'])) {
    $user_stmt = $pdo->prepare("SELECT id, email, role FROM users WHERE id = ? LIMIT 1");
    $user_stmt->execute([$_SESSION['user_id']]);
    $logged_in_user = $user_stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');

    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF Token.']);
        exit;
    }

    if (!$course) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid course selected.']);
        exit;
    }

    if (!$logged_in_user || $logged_in_user['role'] !== 'student') {
        echo json_encode(['status' => 'error', 'message' => 'Please login as a student to continue.']);
        exit;
    }

    $user_id = (int) $logged_in_user['id'];
    $student_email = trim($_POST['student_email'] ?? '');
    $amount = (float) $course['fees'];

    // Validate inputs
    if (empty($student_email) || $amount <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
        exit;
    }

    if (strcasecmp($student_email, $logged_in_user['email']) !== 0) {
        echo json_encode(['status' => 'error', 'message' => 'Email does not match your account.']);
        exit;
    }

    $already_applied_stmt = $pdo->prepare("SELECT id FROM applications WHERE user_id = ? AND course_id = ? LIMIT 1");
    $already_applied_stmt->execute([$user_id, $course['id']]);
    if ($already_applied_stmt->fetchColumn()) {
        echo json_encode(['status' => 'error', 'message' => 'You have already applied for this course.']);
        exit;
    }

    $transaction_id = "TXN" . strtoupper(uniqid());
    $status = 'completed';

    try {
        $pdo->beginTransaction();

        $payment_stmt = $pdo->prepare("INSERT INTO payments (transaction_id, amount, status, user_id, course_id, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $payment_stmt->execute([$transaction_id, $amount, $status, $user_id, $course['id']]);

        $application_stmt = $pdo->prepare("INSERT INTO applications (user_id, course_id) VALUES (?, ?)");
        $application_stmt->execute([$user_id, $course['id']]);

        $pdo->commit();

        // Simulate delay
        sleep(1);
        echo json_encode([
            'status' => 'success',
            'message' => 'Payment successful and course application submitted. Transaction ID: ' . $transaction_id,
            'transaction_id' => $transaction_id,
            'course_id' => (int) $course['id']
        ]);
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
    }

    exit;
}
?>

<?php include '../includes/header.php'; ?>

<div class="container mx-auto px-4 py-16 min-h-screen">
    <h1 class="text-4xl font-bold text-center mb-8 text-gray-800 dark:text-white">Fee Payment</h1>

    <div
        class="max-w-md mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 transition-colors duration-300 border-t-4 border-blue-500">
        <div id="alert-container">
            <?php if (!$course): ?>
                <div class="mb-6 px-4 py-3 rounded border bg-red-100 text-red-700 border-red-400" role="alert">
                    <span class="block sm:inline font-medium">Please select a valid course before making payment.</span>
                </div>
            <?php elseif (!isset($_SESSION['user_id'])): ?>
                <div class="mb-6 px-4 py-3 rounded border bg-yellow-100 text-yellow-800 border-yellow-400" role="alert">
                    <span class="block sm:inline font-medium">Please <a href="auth/login.php" class="underline font-bold">login</a> as student to continue payment.</span>
                </div>
            <?php elseif ($logged_in_user && $logged_in_user['role'] !== 'student'): ?>
                <div class="mb-6 px-4 py-3 rounded border bg-red-100 text-red-700 border-red-400" role="alert">
                    <span class="block sm:inline font-medium">Only student accounts can make course payments.</span>
                </div>
            <?php endif; ?>
        </div>

        <form id="payment-form" method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <input type="hidden" name="course_id" value="<?php echo $course ? (int) $course['id'] : 0; ?>">

            <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-white flex items-center gap-2">
                <i class="fas fa-credit-card"></i> Payment Details
            </h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Course</label>
                <input type="text"
                    value="<?php echo $course ? htmlspecialchars($course['title']) : ''; ?>" readonly
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-700/80 text-gray-900 dark:text-white transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Student Email</label>
                <input type="email" name="student_email"
                    value="<?php echo $logged_in_user ? htmlspecialchars($logged_in_user['email']) : ''; ?>" readonly required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-700/80 text-gray-900 dark:text-white transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Price (₹)</label>
                <input type="text" name="amount" value="<?php echo $course ? number_format((float) $course['fees'], 2) : ''; ?>" readonly
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-700/80 text-gray-900 dark:text-white transition">
            </div>

            <div class="relative">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Card Number</label>
                <div class="relative">
                    <input type="text" placeholder="**** **** **** ****" required
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition pl-10">
                    <i class="fas fa-lock absolute left-3 top-4 text-gray-400"></i>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Expiry</label>
                    <input type="text" placeholder="MM/YY" required
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">CVV</label>
                    <input type="text" placeholder="123" required
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                </div>
            </div>

            <button type="submit" id="pay-btn" <?php echo (!$course || !isset($_SESSION['user_id']) || ($logged_in_user && $logged_in_user['role'] !== 'student')) ? 'disabled' : ''; ?>
                class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-md flex items-center justify-center text-lg">
                <span>Pay Now</span>
            </button>
            <p class="text-xs text-center text-gray-500 mt-4"><i class="fas fa-shield-alt"></i> Secure Payment Gateway
            </p>
        </form>
    </div>
</div>

<script>
    document.getElementById('payment-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const form = this;
        const btn = document.getElementById('pay-btn');
        const alertContainer = document.getElementById('alert-container');
        const originalBtnContent = btn.innerHTML;

        // Loading State
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

        const formData = new FormData(form);

        fetch('payment.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                let alertClass = data.status === 'success'
                    ? 'bg-green-100 text-green-700 border-green-400'
                    : 'bg-red-100 text-red-700 border-red-400';

                alertContainer.innerHTML = `
            <div class="mb-6 px-4 py-3 rounded border ${alertClass}" role="alert">
                <span class="block sm:inline font-medium">${data.message}</span>
            </div>
        `;

                if (data.status === 'success') {
                    setTimeout(() => {
                        const query = new URLSearchParams({
                            transaction_id: data.transaction_id || '',
                            course_id: String(data.course_id || '')
                        });
                        window.location.href = `payment_success.php?${query.toString()}`;
                    }, 900);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alertContainer.innerHTML = `
            <div class="mb-6 px-4 py-3 rounded border bg-red-100 text-red-700 border-red-400" role="alert">
                <span class="block sm:inline">An unexpected error occurred.</span>
            </div>
        `;
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalBtnContent;
            });
    });
</script>

<?php include '../includes/footer.php'; ?>