<?php include '../../includes/header.php'; ?>
<?php require_once '../../config/db.php'; ?>

<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Pagination Setup
$limit = 20;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Count Total
$total_records = $pdo->query("SELECT COUNT(*) FROM payments")->fetchColumn();
$total_pages = ceil($total_records / $limit);

// Fetch Payments
$stmt = $pdo->prepare("
    SELECT p.*, u.full_name, u.email 
    FROM payments p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.created_at DESC 
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$payments = $stmt->fetchAll();
?>

<div class="container mx-auto px-4 py-8 min-h-screen">
    <div class="flex justify-between items-center mb-8">
        <h1 class="responsive-h1 font-bold text-gray-800 dark:text-white">Transaction History</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden transition-colors duration-300">
        <!-- Desktop Table View -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200 uppercase text-sm leading-normal">
                        <th class="py-3 px-6">Transaction ID</th>
                        <th class="py-3 px-6">Student</th>
                        <th class="py-3 px-6">Amount</th>
                        <th class="py-3 px-6">Status</th>
                        <th class="py-3 px-6">Date</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 dark:text-gray-300 text-sm font-light">
                    <?php if (count($payments) > 0): ?>
                        <?php foreach ($payments as $p): ?>
                            <tr
                                class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                                <td class="py-3 px-6 text-left font-mono">
                                    <?php echo htmlspecialchars($p['transaction_id']); ?>
                                </td>
                                <td class="py-3 px-6 text-left">
                                    <div class="font-medium">
                                        <?php echo htmlspecialchars($p['full_name']); ?>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <?php echo htmlspecialchars($p['email']); ?>
                                    </div>
                                </td>
                                <td class="py-3 px-6 text-left font-bold text-gray-800 dark:text-gray-200">₹
                                    <?php echo number_format($p['amount'], 2); ?>
                                </td>
                                <td class="py-3 px-6 text-left">
                                    <?php
                                    // Define status badge colors
                                    $status = trim(strtolower($p['status'])); // Normalize status
                                    $status_classes = '';
                                    $status_icon = '';
                                    switch ($status) {
                                        case 'completed':
                                            $status_classes = 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400';
                                            $status_icon = 'fa-check-circle';
                                            break;
                                        case 'pending':
                                            $status_classes = 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400';
                                            $status_icon = 'fa-clock';
                                            break;
                                        case 'refunded':
                                            $status_classes = 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400';
                                            $status_icon = 'fa-undo';
                                            break;
                                        case 'failed':
                                        default:
                                            $status_classes = 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400';
                                            $status_icon = 'fa-times-circle';
                                            break;
                                    }
                                    $display_status = ucfirst($status);
                                    ?>
                                    <span
                                        class="py-1 px-3 rounded-full text-xs font-bold uppercase inline-flex items-center gap-1.5 <?php echo $status_classes; ?>">
                                        <i class="fas <?php echo $status_icon; ?>"></i>
                                        <?php echo $display_status; ?>
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-left">
                                    <?php echo date('M d, Y H:i', strtotime($p['created_at'])); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-6 text-center text-gray-500">No transactions found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden">
            <?php if (count($payments) > 0): ?>
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php foreach ($payments as $p): ?>
                        <?php
                        // Define status badge colors for mobile
                        $status = trim(strtolower($p['status']));
                        $status_classes = '';
                        $status_icon = '';
                        switch ($status) {
                            case 'completed':
                                $status_classes = 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400';
                                $status_icon = 'fa-check-circle';
                                break;
                            case 'pending':
                                $status_classes = 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400';
                                $status_icon = 'fa-clock';
                                break;
                            case 'refunded':
                                $status_classes = 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400';
                                $status_icon = 'fa-undo';
                                break;
                            default:
                                $status_classes = 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400';
                                $status_icon = 'fa-times-circle';
                        }
                        $display_status = ucfirst($status);
                        ?>
                        <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                            <!-- Amount and Status Row -->
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-xl font-bold text-gray-800 dark:text-gray-200">
                                    ₹<?php echo number_format($p['amount'], 2); ?>
                                </span>
                                <span
                                    class="py-1 px-2.5 rounded-full text-xs font-bold uppercase inline-flex items-center gap-1 <?php echo $status_classes; ?>">
                                    <i class="fas <?php echo $status_icon; ?>"></i>
                                    <?php echo $display_status; ?>
                                </span>
                            </div>

                            <!-- Transaction Details -->
                            <div class="space-y-2 text-sm">
                                <div class="flex items-start text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-hashtag w-5 text-xs mt-0.5"></i>
                                    <span
                                        class="font-mono text-xs break-all"><?php echo htmlspecialchars($p['transaction_id']); ?></span>
                                </div>

                                <div class="flex items-center text-gray-700 dark:text-gray-300">
                                    <i class="fas fa-user w-5 text-xs"></i>
                                    <span class="font-medium"><?php echo htmlspecialchars($p['full_name']); ?></span>
                                </div>

                                <div class="flex items-center text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-envelope w-5 text-xs"></i>
                                    <span class="text-xs truncate"><?php echo htmlspecialchars($p['email']); ?></span>
                                </div>

                                <div class="flex items-center text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-calendar w-5 text-xs"></i>
                                    <span class="text-xs"><?php echo date('M d, Y H:i', strtotime($p['created_at'])); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="p-8 text-center">
                    <div
                        class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-receipt text-2xl text-gray-400 dark:text-gray-500"></i>
                    </div>
                    <p class="text-gray-500 dark:text-gray-400">No transactions found.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div class="flex justify-center items-center mt-8 space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>"
                    class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-3 py-1 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">Previous</a>
            <?php endif; ?>

            <span class="px-3 py-1 font-medium text-gray-600 dark:text-gray-400">Page
                <?php echo $page; ?> of
                <?php echo $total_pages; ?>
            </span>

            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>"
                    class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-3 py-1 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">Next</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>