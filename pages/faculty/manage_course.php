<?php include '../../includes/header.php'; ?>
<?php require_once '../../config/db.php'; ?>

<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'faculty') {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: my_courses.php");
    exit();
}

$course_id = $_GET['id'];
$faculty_id = $_SESSION['user_id'];

// Fetch Course and Verify Assignment (In a real app, check if course is assigned to this faculty)
// For this demo, assuming all courses are visible or just fetching by ID
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    echo "Course not found.";
    exit();
}

$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $msg = "Invalid CSRF Token.";
    } else {
        $msg = "Content added successfully! (Simulation)";
    }
}
?>

<div class="container mx-auto px-4 py-8 min-h-screen">
    <div class="mb-8">
        <a href="my_courses.php" class="text-blue-600 dark:text-blue-400 hover:underline mb-4 inline-block">&larr; Back
            to My Courses</a>
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Manage Content:
            <?php echo htmlspecialchars($course['title']); ?>
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Course Code:
            <?php echo htmlspecialchars($course['course_code']); ?>
        </p>
    </div>

    <?php if ($msg): ?>
        <div class="mb-6 px-4 py-3 rounded bg-green-100 text-green-700 border border-green-400" role="alert">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Add Content Form -->
        <div class="lg:col-span-1">
            <div
                class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 sticky top-24 transition-colors duration-300">
                <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-white border-b dark:border-gray-700 pb-2">
                    Add New Module</h3>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Module
                            Title</label>
                        <input type="text" name="module_title" required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Content /
                            Description</label>
                        <textarea name="module_content" rows="4" required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Resource Link
                            (Optional)</label>
                        <input type="url" name="resource_link" placeholder="https://"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                    </div>
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition shadow-md">Add
                        Module</button>
                </form>
            </div>
        </div>

        <!-- Content List (Simulated) -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 transition-colors duration-300">
                <h3 class="text-xl font-semibold mb-6 text-gray-800 dark:text-white">Course Modules</h3>

                <div class="space-y-4">
                    <!-- Mock Data -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-sm transition">
                        <div class="flex justify-between items-start">
                            <h4 class="text-lg font-bold text-gray-800 dark:text-white">1. Introduction to the Course
                            </h4>
                            <span class="text-xs text-gray-500 bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">Module
                                1</span>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 mt-2 text-sm">Overview of the syllabus, grading
                            policy, and introduction to key concepts.</p>
                        <div class="mt-3 flex gap-2">
                            <button class="text-sm text-blue-600 hover:underline">Edit</button>
                            <button class="text-sm text-red-600 hover:underline">Delete</button>
                        </div>
                    </div>

                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-sm transition">
                        <div class="flex justify-between items-start">
                            <h4 class="text-lg font-bold text-gray-800 dark:text-white">2. Core Principles</h4>
                            <span class="text-xs text-gray-500 bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">Module
                                2</span>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 mt-2 text-sm">Deep dive into the fundamental
                            principles and theories.</p>
                        <div class="mt-3 flex gap-2">
                            <button class="text-sm text-blue-600 hover:underline">Edit</button>
                            <button class="text-sm text-red-600 hover:underline">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>