<?php include '../includes/header.php'; ?>
<?php require_once '../config/db.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');

    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF Token.']);
        exit;
    }

    // Mock Payment Logic
    $student_id_or_email = trim($_POST['student_id']);
    $amount = $_POST['amount'];

    // Validate inputs
    if (empty($student_id_or_email) || empty($amount)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
        exit;
    }

    // Attempt to find user
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR id = ?");
    $stmt->execute([$student_id_or_email, $student_id_or_email]);
    $user = $stmt->fetch();

    if ($user) {
        $user_id = $user['id'];
        $transaction_id = "TXN" . strtoupper(uniqid());
        $status = 'completed'; // Mock success

        try {
            $stmt = $pdo->prepare("INSERT INTO payments (transaction_id, amount, status, user_id, created_at) VALUES (?, ?, ?, ?, NOW())");
            if ($stmt->execute([$transaction_id, $amount, $status, $user_id])) {
                // Simulate delay
                sleep(1);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Payment Successful! Transaction ID: ' . $transaction_id
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Payment Failed. Database error.']);
            }
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'User not found. Please check your Student ID or Email.']);
    }
    exit;
}
?>

<div class="container mx-auto px-4 py-16 min-h-screen">
    <h1 class="text-4xl font-bold text-center mb-8 text-gray-800 dark:text-white">Fee Payment</h1>

    <div
        class="max-w-md mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 transition-colors duration-300 border-t-4 border-blue-500">
        <div id="alert-container"></div>

        <form id="payment-form" method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

            <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-white flex items-center gap-2">
                <i class="fas fa-credit-card"></i> Payment Details
            </h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Student ID /
                    Email</label>
                <input type="text" name="student_id" placeholder="Enter your registered Email or ID" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Amount (₹)</label>
                <input type="number" name="amount" placeholder="e.g. 50000" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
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

            <button type="submit" id="pay-btn"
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
                    form.reset();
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