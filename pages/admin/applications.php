<?php include '../../includes/header.php'; ?>
<?php require_once '../../config/db.php'; ?>

<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$msg = "";

// Handle Status Change
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $app_id = $_POST['app_id'];
    $status = $_POST['status'];

    // Fetch Application Details with Course Fees
    $stmt = $pdo->prepare("SELECT a.user_id, a.course_id, c.fees FROM applications a JOIN courses c ON a.course_id = c.id WHERE a.id = ?");
    $stmt->execute([$app_id]);
    $app_details = $stmt->fetch();

    if ($app_details) {
        $user_id = $app_details['user_id'];
        $course_id = $app_details['course_id'];
        $amount = $app_details['fees'];

        // Update Application Status
        $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $app_id])) {
            $msg = "Application status updated to " . ucfirst($status) . ".";

            // Handle Payment Logic
            if ($status == 'approved') {
                // Check if payment exists
                $check_payment = $pdo->prepare("SELECT id FROM payments WHERE user_id = ? AND course_id = ?");
                $check_payment->execute([$user_id, $course_id]);

                if ($check_payment->rowCount() > 0) {
                    // Update existing to completed
                    $update_pay = $pdo->prepare("UPDATE payments SET status = 'completed' WHERE user_id = ? AND course_id = ?");
                    $update_pay->execute([$user_id, $course_id]);
                } else {
                    // Create new completed payment
                    $txn_id = 'txn_' . uniqid();
                    $insert_pay = $pdo->prepare("INSERT INTO payments (transaction_id, amount, status, user_id, course_id) VALUES (?, ?, 'completed', ?, ?)");
                    $insert_pay->execute([$txn_id, $amount, $user_id, $course_id]);
                }
            } elseif ($status == 'rejected') {
                // Check if payment exists and mark as refunded
                $update_pay = $pdo->prepare("UPDATE payments SET status = 'refunded' WHERE user_id = ? AND course_id = ?");
                $update_pay->execute([$user_id, $course_id]);

                if ($update_pay->rowCount() > 0) {
                    $msg .= " Payment marked as refunded.";
                }
            }
        } else {
            $msg = "Failed to update status.";
        }
    } else {
        $msg = "Application not found.";
    }
}

// Fetch Applications
$stmt = $pdo->query("
    SELECT a.*, u.full_name, u.email, c.title as course_title, c.course_code 
    FROM applications a 
    JOIN users u ON a.user_id = u.id 
    JOIN courses c ON a.course_id = c.id 
    ORDER BY a.applied_at DESC
");
$applications = $stmt->fetchAll();
?>

<div class="container mx-auto px-4 py-8 min-h-screen">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Manage Applications</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Review and manage student course applications.</p>
    </div>

    <?php if ($msg): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <p><?php echo $msg; ?></p>
        </div>
    <?php endif; ?>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden transition-colors duration-300">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200 uppercase text-sm leading-normal">
                        <th class="py-3 px-6">Student</th>
                        <th class="py-3 px-6">Course</th>
                        <th class="py-3 px-6">Status</th>
                        <th class="py-3 px-6">Date</th>
                        <th class="py-3 px-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 dark:text-gray-300 text-sm font-light">
                    <?php foreach ($applications as $app): ?>
                        <tr
                            class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                            <td class="py-3 px-6 text-left whitespace-nowrap">
                                <span class="font-medium"><?php echo htmlspecialchars($app['full_name']); ?></span><br>
                                <span
                                    class="text-xs text-gray-500 dark:text-gray-400"><?php echo htmlspecialchars($app['email']); ?></span>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <span class="font-medium"><?php echo htmlspecialchars($app['course_title']); ?></span><br>
                                <span
                                    class="text-xs text-gray-500 dark:text-gray-400"><?php echo htmlspecialchars($app['course_code']); ?></span>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <span
                                    class="py-1 px-3 rounded-full text-xs font-bold uppercase
                                    <?php echo $app['status'] == 'approved' ? 'bg-green-100 text-green-700' :
                                        ($app['status'] == 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700'); ?>">
                                    <?php echo ucfirst($app['status']); ?>
                                </span>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <?php echo date('M d, Y', strtotime($app['applied_at'])); ?>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <?php if ($app['status'] != 'approved'): ?>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit"
                                            class="bg-green-500 hover:bg-green-600 text-white font-bold py-1 px-3 rounded text-xs transition duration-200 shadow hover:shadow-md transform hover:-translate-y-0.5">
                                            Approve
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if ($app['status'] != 'rejected'): ?>
                                    <form method="POST" style="display: inline-block;"
                                        onsubmit="return confirm('Are you sure you want to reject this application? If approved, this will refund any payments.');">
                                        <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded text-xs transition duration-200 ml-2 shadow hover:shadow-md transform hover:-translate-y-0.5">
                                            Reject
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>