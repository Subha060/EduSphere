<?php include '../../includes/header.php'; ?>
<?php require_once '../../config/db.php'; ?>

<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$msg = "";
$msg_type = "";
$edit_mode = false;
$course_to_edit = null;

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $msg = "Invalid CSRF Token.";
        $msg_type = "error";
    } elseif (isset($_POST['add_course'])) {
        $title = $_POST['title'];
        $code = $_POST['code'];
        $duration = $_POST['duration'];
        $fees = $_POST['fees'];
        $description = $_POST['description'];

        $thumbnail_path = null;

        // Handle File Upload
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $filename = $_FILES['thumbnail']['name'];
            $filetype = $_FILES['thumbnail']['type'];
            $filesize = $_FILES['thumbnail']['size'];

            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $new_filename = uniqid() . "." . $ext;
                $upload_dir = '../../assets/uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $upload_dir . $new_filename)) {
                    $thumbnail_path = "/dashboard/EduSphere/assets/uploads/" . $new_filename;
                } else {
                    $msg = "Failed to upload image.";
                    $msg_type = "error";
                }
            } else {
                $msg = "Invalid file type. Only JPG, PNG, GIF, and WebP allowed.";
                $msg_type = "error";
            }
        }

        if (!$msg_type || $msg_type == 'success') {
            $stmt = $pdo->prepare("INSERT INTO courses (title, course_code, duration, fees, description, thumbnail) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$title, $code, $duration, $fees, $description, $thumbnail_path])) {
                $msg = "Course added successfully!";
                $msg_type = "success";
            } else {
                $msg = "Failed to add course.";
                $msg_type = "error";
            }
        }
    } elseif (isset($_POST['delete_course'])) {
        $id = $_POST['course_id'];
        $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        $msg = "Course deleted successfully!";
        $msg_type = "success";
    }
}

// Pagination Setup
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Count Total
$total_records = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$total_pages = ceil($total_records / $limit);

// Fetch Records
$stmt = $pdo->prepare("SELECT * FROM courses ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();
?>



<div class="container mx-auto px-4 py-8 min-h-screen">
    <div class="flex justify-between items-center mb-8">
        <h1 class="responsive-h1 font-bold text-gray-800 dark:text-white">Manage Courses</h1>
        <button onclick="openAddCourseModal()"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 md:px-6 rounded-lg transition shadow-md flex items-center gap-2">
            <i class="fas fa-plus"></i> <span class="responsive-button">Add New Course</span>
        </button>
    </div>

    <?php if ($msg): ?>
        <div class="mb-6 px-4 py-3 rounded relative <?php echo $msg_type == 'success' ? 'bg-green-100 text-green-700 border border-green-400' : 'bg-red-100 text-red-700 border border-red-400'; ?>"
            role="alert">
            <span class="block sm:inline"><?php echo $msg; ?></span>
        </div>
    <?php endif; ?>

    <!-- Course List -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden transition-colors duration-300">
        <h3 class="responsive-subheading font-semibold p-6 text-gray-800 dark:text-white border-b dark:border-gray-700">
            Existing
            Courses</h3>

        <!-- Desktop Table View -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200 uppercase text-sm leading-normal">
                        <th class="py-3 px-6">ID</th>
                        <th class="py-3 px-6">Title</th>
                        <th class="py-3 px-6">Code</th>
                        <th class="py-3 px-6">Fees</th>
                        <th class="py-3 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 dark:text-gray-300 text-sm font-light">
                    <?php foreach ($courses as $course): ?>
                        <tr
                            class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                            <td class="py-3 px-6 text-left whitespace-nowrap font-medium"><?php echo $course['id']; ?></td>
                            <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($course['title']); ?></td>
                            <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($course['course_code']); ?></td>
                            <td class="py-3 px-6 text-left">₹<?php echo number_format($course['fees']); ?></td>
                            <td class="py-3 px-6 text-center">
                                <div class="flex item-center justify-center space-x-2">
                                    <a href="edit_course.php?id=<?php echo $course['id']; ?>"
                                        class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300 flex items-center justify-center hover:bg-blue-200 dark:hover:bg-blue-800 transition transform hover:scale-110">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this course?');"
                                        style="display: inline-block;">
                                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                        <button type="submit" name="delete_course"
                                            class="w-8 h-8 rounded-full bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-300 flex items-center justify-center hover:bg-red-200 dark:hover:bg-red-800 transition transform hover:scale-110">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden divide-y divide-gray-200 dark:divide-gray-700">
            <?php foreach ($courses as $course): ?>
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                    <!-- Course Header -->
                    <div class="flex gap-3 mb-3">
                        <?php if ($course['thumbnail']): ?>
                            <img src="<?php echo htmlspecialchars($course['thumbnail']); ?>"
                                alt="<?php echo htmlspecialchars($course['title']); ?>"
                                class="w-20 h-20 object-cover rounded-lg flex-shrink-0">
                        <?php else: ?>
                            <div
                                class="w-20 h-20 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-book text-2xl text-gray-400 dark:text-gray-500"></i>
                            </div>
                        <?php endif; ?>

                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-800 dark:text-gray-200 text-base leading-tight mb-1">
                                <?php echo htmlspecialchars($course['title']); ?>
                            </h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                Code: <?php echo htmlspecialchars($course['course_code']); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Course Details -->
                    <div class="flex items-center justify-between mb-3 text-sm">
                        <div class="flex items-center gap-4">
                            <div class="flex items-center text-gray-600 dark:text-gray-400">
                                <i class="fas fa-clock w-4 text-xs mr-1"></i>
                                <span class="text-xs"><?php echo htmlspecialchars($course['duration'] ?? 'N/A'); ?></span>
                            </div>
                            <div class="flex items-center font-bold text-gray-800 dark:text-gray-200">
                                <i class="fas fa-rupee-sign w-4 text-xs mr-1"></i>
                                <span><?php echo number_format($course['fees']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2">
                        <a href="edit_course.php?id=<?php echo $course['id']; ?>"
                            class="flex-1 bg-blue-100 hover:bg-blue-200 dark:bg-blue-900 dark:hover:bg-blue-800 text-blue-700 dark:text-blue-300 font-medium py-2 px-4 rounded-lg transition text-center text-sm">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                        <form method="POST" class="flex-1"
                            onsubmit="return confirm('Are you sure you want to delete this course?');">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                            <button type="submit" name="delete_course"
                                class="w-full bg-red-100 hover:bg-red-200 dark:bg-red-900 dark:hover:bg-red-800 text-red-700 dark:text-red-300 font-medium py-2 px-4 rounded-lg transition text-sm">
                                <i class="fas fa-trash-alt mr-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div class="flex justify-center items-center mt-8 space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>"
                    class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-3 py-1 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">Previous</a>
            <?php endif; ?>

            <span class="px-3 py-1 font-medium text-gray-600 dark:text-gray-400">Page <?php echo $page; ?> of
                <?php echo $total_pages; ?></span>

            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>"
                    class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-3 py-1 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">Next</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Add Course Modal -->
<div id="addCourseModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4 border-b pb-4 dark:border-gray-700">
                <h3 class="responsive-modal-heading font-bold text-gray-800 dark:text-white">Add New Course</h3>
                <button onclick="closeAddCourseModal()"
                    class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Course Title</label>
                    <input type="text" name="title" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Course Code</label>
                    <input type="text" name="code" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Duration</label>
                    <input type="text" name="duration" placeholder="e.g. 4 Years" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Fees (₹)</label>
                    <input type="number" name="fees" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Thumbnail
                        Image</label>
                    <input type="file" name="thumbnail" accept="image/*"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                    <textarea name="description" rows="4" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition"></textarea>
                </div>

                <div class="md:col-span-2 flex gap-3 justify-end pt-4 border-t dark:border-gray-700">
                    <button type="button" onclick="closeAddCourseModal()"
                        class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition shadow-md">Cancel</button>
                    <button type="submit" name="add_course"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition shadow-md">Add
                        Course</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openAddCourseModal() {
        document.getElementById('addCourseModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Prevent background scroll
    }

    function closeAddCourseModal() {
        document.getElementById('addCourseModal').classList.add('hidden');
        document.body.style.overflow = 'auto'; // Restore scroll
    }

    // Close modal on outside click
    document.getElementById('addCourseModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeAddCourseModal();
        }
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAddCourseModal();
        }
    });
</script>

<?php include '../../includes/footer.php'; ?>