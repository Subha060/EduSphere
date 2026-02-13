<?php include '../includes/header.php'; ?>
<?php require_once '../config/db.php'; ?>

<?php
if (!isset($_GET['id'])) {
    header("Location: courses.php");
    exit();
}

$course_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    echo "<div class='container mx-auto px-4 py-12 text-center'><p class='text-red-500 text-xl'>Course not found.</p></div>";
    include '../includes/footer.php';
    exit();
}

// Handle Application
$application_msg = "";
$application_status = "";
if (isset($_POST['apply']) && isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] != 'student') {
        $application_msg = "Only students can apply for courses.";
        $application_status = "error";
    } else {
        // Check if already applied
        $check = $pdo->prepare("SELECT * FROM applications WHERE user_id = ? AND course_id = ?");
        $check->execute([$_SESSION['user_id'], $course_id]);
        if ($check->rowCount() > 0) {
            $application_msg = "You have already applied for this course.";
            $application_status = "warning";
        } else {
            $apply = $pdo->prepare("INSERT INTO applications (user_id, course_id) VALUES (?, ?)");
            if ($apply->execute([$_SESSION['user_id'], $course_id])) {
                $application_msg = "Application submitted successfully!";
                $application_status = "success";
            } else {
                $application_msg = "Failed to apply. Please try again.";
                $application_status = "error";
            }
        }
    }
}

// Handle Review Submission
$review_msg = "";
$review_status = "";
if (isset($_POST['submit_review']) && isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] != 'student') {
        $review_msg = "Only students can write reviews.";
        $review_status = "error";
    } else {
        $rating = $_POST['rating'];
        $comment = trim($_POST['comment']);

        $stmt = $pdo->prepare("INSERT INTO reviews (user_id, course_id, rating, comment) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$_SESSION['user_id'], $course_id, $rating, $comment])) {
            $review_msg = "Review submitted for moderation!";
            $review_status = "success";
        } else {
            $review_msg = "Failed to submit review.";
            $review_status = "error";
        }
    }
}

// Fetch Reviews
$stmt = $pdo->prepare("SELECT r.*, u.full_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.course_id = ? AND r.is_approved = TRUE ORDER BY r.created_at DESC");
$stmt->execute([$course_id]);
$reviews = $stmt->fetchAll();
?>

<div class="container mx-auto px-4 py-12 min-h-screen">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden transition-colors duration-300">
        <div class="md:flex">
            <!-- Course Image -->
            <div class="md:w-1/2">
                <?php if ($course['thumbnail']): ?>
                    <img src="<?php echo htmlspecialchars($course['thumbnail']); ?>"
                        alt="<?php echo htmlspecialchars($course['title']); ?>" class="w-full h-64 md:h-full object-cover">
                <?php else: ?>
                    <div
                        class="w-full h-64 md:h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500">
                        No Image</div>
                <?php endif; ?>
            </div>

            <!-- Course Details -->
            <div class="md:w-1/2 p-8">
                <h1 class="text-3xl font-bold mb-4 text-gray-800 dark:text-white">
                    <?php echo htmlspecialchars($course['title']); ?>
                </h1>

                <div class="flex flex-wrap gap-4 text-gray-600 dark:text-gray-300 mb-6">
                    <div class="bg-gray-100 dark:bg-gray-700 px-3 py-1 rounded-full text-sm">
                        <span class="font-bold">Code:</span> <?php echo htmlspecialchars($course['course_code']); ?>
                    </div>
                    <div class="bg-gray-100 dark:bg-gray-700 px-3 py-1 rounded-full text-sm">
                        <span class="font-bold">Duration:</span> <?php echo htmlspecialchars($course['duration']); ?>
                    </div>
                    <div
                        class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-full text-sm">
                        <span class="font-bold">Fees:</span> ₹<?php echo number_format($course['fees']); ?>
                    </div>
                </div>

                <div class="prose dark:prose-invert text-gray-600 dark:text-gray-300 mb-8 leading-relaxed">
                    <?php echo nl2br(htmlspecialchars($course['description'])); ?>
                </div>

                <!-- Application Section -->
                <div class="mt-6 border-t pt-6 dark:border-gray-700">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($application_msg): ?>
                            <div
                                class="mb-4 px-4 py-3 rounded relative <?php echo $application_status == 'success' ? 'bg-green-100 text-green-700 border-green-400' : ($application_status == 'warning' ? 'bg-yellow-100 text-yellow-700 border-yellow-400' : 'bg-red-100 text-red-700 border-red-400'); ?>">
                                <?php echo $application_msg; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <button type="submit" name="apply"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 shadow-md">
                                Apply Now
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <p class="text-gray-600 dark:text-gray-300">
                                <a href="auth/login.php" class="text-blue-600 hover:text-blue-500 font-bold">Login</a> to
                                apply for this course.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div id="student-reviews" class="p-8 border-t dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
            <h3 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white">Student Reviews</h3>

            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'student'): ?>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm mb-8">
                    <h4 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">Write a Review</h4>
                    <?php if ($review_msg): ?>
                        <div
                            class="mb-4 px-4 py-3 rounded relative <?php echo $review_status == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                            <?php echo $review_msg; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        <div class="mb-4">
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Rating</label>
                            <select name="rating" required
                                class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white sm:text-sm">
                                <option value="5">5 - Excellent</option>
                                <option value="4">4 - Good</option>
                                <option value="3">3 - Average</option>
                                <option value="2">2 - Poor</option>
                                <option value="1">1 - Terrible</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Your Review</label>
                            <textarea name="comment" rows="3" placeholder="Share your experience..." required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></textarea>
                        </div>
                        <button type="submit" name="submit_review"
                            class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition shadow-md hover:shadow-lg">Submit
                            Review</button>
                    </form>
                </div>
            <?php endif; ?>

            <div class="space-y-6">
                <?php if (count($reviews) > 0): ?>
                    <?php foreach ($reviews as $review): ?>
                        <div
                            class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h5 class="font-bold text-gray-800 dark:text-white">
                                        <?php echo htmlspecialchars($review['full_name']); ?>
                                    </h5>
                                    <span
                                        class="text-sm text-gray-500 dark:text-gray-400"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></span>
                                </div>
                                <div class="text-yellow-400">
                                    <?php echo str_repeat('★', $review['rating']); ?>
                                    <?php echo str_repeat('☆', 5 - $review['rating']); ?>
                                </div>
                            </div>
                            <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">
                                <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500 dark:text-gray-400 italic">No reviews yet. Be the first to review!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>