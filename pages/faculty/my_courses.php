<?php include '../../includes/header.php'; ?>
<?php require_once '../../config/db.php'; ?>

<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'faculty') {
    header("Location: ../auth/login.php");
    exit();
}

$faculty_id = $_SESSION['user_id'];
$courses = $pdo->prepare("SELECT * FROM courses WHERE faculty_id = ?");
$courses->execute([$faculty_id]);
$assigned_courses = $courses->fetchAll();
?>

<div class="container mx-auto px-4 py-8 min-h-screen">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">My Assigned Courses</h1>
    </div>

    <?php if (count($assigned_courses) > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($assigned_courses as $course): ?>
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 border border-gray-100 dark:border-gray-700">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-white">
                            <?php echo htmlspecialchars($course['title']); ?>
                        </h3>
                        <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            <span class="font-semibold">Code:</span> <?php echo htmlspecialchars($course['course_code']); ?>
                        </div>
                        <div class="flex justify-between items-center mt-4">
                            <a href="manage_course.php?id=<?php echo $course['id']; ?>"
                                class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium transition">Manage
                                Content</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-blue-50 dark:bg-gray-800 border-l-4 border-blue-500 text-blue-700 dark:text-blue-300 p-4 rounded"
            role="alert">
            <p class="font-bold">Info</p>
            <p>You have not been assigned any courses yet.</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>