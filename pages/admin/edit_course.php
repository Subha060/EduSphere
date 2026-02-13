<?php include '../../includes/header.php'; ?>
<?php require_once '../../config/db.php'; ?>

<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: courses.php");
    exit();
}

$id = $_GET['id'];
$msg = "";

// Handle Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $msg = "Invalid CSRF Token.";
    } else {
        $title = $_POST['title'];
        $code = $_POST['code'];
        $duration = $_POST['duration'];
        $fees = $_POST['fees'];
        $description = $_POST['description'];

        // Image Upload (Basic URL for now, can be improved with file handling)
        $thumbnail = $_POST['thumbnail'];

        $stmt = $pdo->prepare("UPDATE courses SET title=?, course_code=?, duration=?, fees=?, description=?, thumbnail=? WHERE id=?");
        if ($stmt->execute([$title, $code, $duration, $fees, $description, $thumbnail, $id])) {
            $msg = "Course updated successfully!";
        } else {
            $msg = "Failed to update course.";
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$id]);
$course = $stmt->fetch();
?>

<div class="container py-10 px-4">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-6">Edit Course</h1>

    <?php if ($msg): ?>
        <div
            class="bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg mb-6 shadow-sm">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <div
        class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-gray-200 dark:border-slate-700 p-6 md:p-8 max-w-4xl mx-auto">
        <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Course Title</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($course['title']); ?>" required
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Course Code</label>
                <input type="text" name="code" value="<?php echo htmlspecialchars($course['course_code']); ?>" required
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Duration</label>
                <input type="text" name="duration" value="<?php echo htmlspecialchars($course['duration']); ?>" required
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Fees (₹)</label>
                <input type="number" name="fees" value="<?php echo htmlspecialchars($course['fees']); ?>" required
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Thumbnail (URL)</label>
                <input type="text" name="thumbnail" value="<?php echo htmlspecialchars($course['thumbnail']); ?>"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assign Faculty</label>
                <select name="faculty_id"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition">
                    <option value="">-- Select Faculty --</option>
                    <?php foreach ($faculty_list as $faculty): ?>
                        <option value="<?php echo $faculty['id']; ?>" <?php echo $course['faculty_id'] == $faculty['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($faculty['full_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                <textarea name="description" rows="6" required
                    class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition resize-vertical"><?php echo htmlspecialchars($course['description']); ?></textarea>
            </div>
            <div class="md:col-span-2 flex gap-3">
                <button type="submit"
                    class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                    <i class="fas fa-save mr-2"></i>Update Course
                </button>
                <a href="courses.php"
                    class="px-6 py-2.5 bg-gray-500 hover:bg-gray-600 dark:bg-gray-600 dark:hover:bg-gray-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Back
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>