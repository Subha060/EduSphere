<?php include '../../includes/header.php'; ?>
<?php require_once '../../config/db.php'; ?>

<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$msg = "";
$msg_type = "";

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $review_id = $_POST['review_id'];

    if (isset($_POST['approve'])) {
        $stmt = $pdo->prepare("UPDATE reviews SET is_approved = TRUE WHERE id = ?");
        if ($stmt->execute([$review_id])) {
            $msg = "Review approved.";
            $msg_type = "success";
        } else {
            $msg = "Failed to approve review.";
            $msg_type = "error";
        }
    } elseif (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
        if ($stmt->execute([$review_id])) {
            $msg = "Review deleted.";
            $msg_type = "success";
        } else {
            $msg = "Failed to delete review.";
            $msg_type = "error";
        }
    }
}

// Fetch Pending Reviews
$stmt = $pdo->query("
    SELECT r.*, u.full_name, c.title as course_title 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    JOIN courses c ON r.course_id = c.id 
    WHERE r.is_approved = FALSE 
    ORDER BY r.created_at DESC
");
$pending_reviews = $stmt->fetchAll();

// Fetch All Reviews (Limit 20)
$stmt = $pdo->query("
    SELECT r.*, u.full_name, c.title as course_title 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    JOIN courses c ON r.course_id = c.id 
    ORDER BY r.created_at DESC LIMIT 20
");
$all_reviews = $stmt->fetchAll();
?>

<div class="container mx-auto px-4 py-8 min-h-screen">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Manage Reviews</h1>
    </div>

    <?php if ($msg): ?>
        <div class="mb-6 px-4 py-3 rounded relative <?php echo $msg_type == 'success' ? 'bg-green-100 text-green-700 border border-green-400' : 'bg-red-100 text-red-700 border border-red-400'; ?>"
            role="alert">
            <span class="block sm:inline"><?php echo $msg; ?></span>
        </div>
    <?php endif; ?>

    <!-- Pending Reviews -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden transition-colors duration-300 mb-12">
        <h3
            class="text-xl font-semibold p-6 text-gray-800 dark:text-white border-b dark:border-gray-700 flex items-center gap-2">
            <i class="fas fa-hourglass-half text-yellow-500"></i> Pending Approval
        </h3>

        <?php if (count($pending_reviews) > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200 uppercase text-sm leading-normal">
                            <th class="py-3 px-6">Course</th>
                            <th class="py-3 px-6">Student</th>
                            <th class="py-3 px-6">Rating</th>
                            <th class="py-3 px-6">Comment</th>
                            <th class="py-3 px-6 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 dark:text-gray-300 text-sm font-light">
                        <?php foreach ($pending_reviews as $r): ?>
                            <tr
                                class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                                <td class="py-3 px-6 text-left font-medium"><?php echo htmlspecialchars($r['course_title']); ?>
                                </td>
                                <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($r['full_name']); ?></td>
                                <td class="py-3 px-6 text-left text-yellow-500 font-bold"><?php echo $r['rating']; ?>/5</td>
                                <td class="py-3 px-6 text-left italic">"<?php echo htmlspecialchars($r['comment']); ?>"</td>
                                <td class="py-3 px-6 text-center">
                                    <form method="POST" class="flex justify-center space-x-2">
                                        <input type="hidden" name="review_id" value="<?php echo $r['id']; ?>">
                                        <button type="submit" name="approve"
                                            class="bg-green-100 text-green-600 hover:bg-green-200 px-3 py-1 rounded text-xs font-bold uppercase transition">Approve</button>
                                        <button type="submit" name="delete"
                                            class="bg-red-100 text-red-600 hover:bg-red-200 px-3 py-1 rounded text-xs font-bold uppercase transition">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="p-6 text-gray-500 dark:text-gray-400 italic">No pending reviews.</p>
        <?php endif; ?>
    </div>

    <!-- All Reviews -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden transition-colors duration-300">
        <h3 class="text-xl font-semibold p-6 text-gray-800 dark:text-white border-b dark:border-gray-700">Recent Reviews
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200 uppercase text-sm leading-normal">
                        <th class="py-3 px-6">Course</th>
                        <th class="py-3 px-6">Student</th>
                        <th class="py-3 px-6">Rating</th>
                        <th class="py-3 px-6">Status</th>
                        <th class="py-3 px-6 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 dark:text-gray-300 text-sm font-light">
                    <?php foreach ($all_reviews as $r): ?>
                        <tr
                            class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                            <td class="py-3 px-6 text-left font-medium"><?php echo htmlspecialchars($r['course_title']); ?>
                            </td>
                            <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($r['full_name']); ?></td>
                            <td class="py-3 px-6 text-left text-yellow-500 font-bold"><?php echo $r['rating']; ?>/5</td>
                            <td class="py-3 px-6 text-left">
                                <?php if ($r['is_approved']): ?>
                                    <span
                                        class="bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-bold uppercase">Approved</span>
                                <?php else: ?>
                                    <span
                                        class="bg-yellow-100 text-yellow-700 py-1 px-3 rounded-full text-xs font-bold uppercase">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <form method="POST" onsubmit="return confirm('Delete this review?');"
                                    style="display: inline-block;">
                                    <input type="hidden" name="review_id" value="<?php echo $r['id']; ?>">
                                    <button type="submit" name="delete" class="text-red-500 hover:text-red-700 transition">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>