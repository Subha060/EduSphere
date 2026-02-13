<?php
require_once '../config/db.php';

// --- Logic Section (Runs before any HTML output) ---

// Pagination Setup
$default_limit = 9;
$limit = isset($_GET['limit']) && is_numeric($_GET['limit']) ? (int) $_GET['limit'] : $default_limit;
$valid_limits = [6, 9, 12, 18, 24];
if (!in_array($limit, $valid_limits))
    $limit = $default_limit;

$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$total_records = 0;
$courses = [];

// Prepare Query
if ($search) {
    // Count Total
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM courses WHERE title LIKE :search OR description LIKE :search OR course_code LIKE :search");
    $like = "%$search%";
    $stmt->execute([':search' => $like]);
    $total_records = $stmt->fetchColumn();

    // Fetch Records
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE title LIKE :search OR description LIKE :search OR course_code LIKE :search ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':search', $like, PDO::PARAM_STR);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
} else {
    // Count Total
    $total_records = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();

    // Fetch Records
    $stmt = $pdo->prepare("SELECT * FROM courses ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
}

$courses = $stmt->fetchAll();
$total_pages = ceil($total_records / $limit);

// --- AJAX Response Handler ---
// If this is an AJAX request, we output ONLY the cards and EXIT.
// This prevents header/footer from being included in the response.
if (isset($_GET['ajax'])) {
    if (count($courses) > 0) {
        foreach ($courses as $course) {
            echo '<div class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 rounded-xl shadow-xl overflow-hidden hover:shadow-2xl hover:scale-105 transition-all duration-300 flex flex-col h-full group">';

            if ($course['thumbnail']) {
                echo '<div class="overflow-hidden">';
                echo '<img src="' . htmlspecialchars($course['thumbnail']) . '" alt="' . htmlspecialchars($course['title']) . '" class="w-full h-56 object-cover transform group-hover:scale-110 transition duration-500">';
                echo '</div>';
            } else {
                echo '<div class="w-full h-56 bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-400">No Image</div>';
            }

            echo '<div class="p-6 flex flex-col flex-grow">';
            echo '<h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-white group-hover:text-blue-600 transition">' . htmlspecialchars($course['title']) . '</h3>';

            echo '<div class="text-sm text-gray-500 dark:text-gray-400 mb-4 flex justify-between items-center">';
            echo '<span><i class="far fa-clock mr-1"></i> ' . htmlspecialchars($course['duration']) . '</span>';
            echo '<span class="font-bold text-green-600 dark:text-green-400">₹' . number_format($course['fees']) . '</span>';
            echo '</div>';

            echo '<div class="text-gray-600 dark:text-gray-300 text-sm mb-6 flex-grow">';
            echo substr(htmlspecialchars($course['description']), 0, 100) . '...';
            echo '</div>';

            echo '<a href="course_details.php?id=' . $course['id'] . '" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition shadow-md hover:shadow-lg">View Details</a>';
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo '<p class="col-span-full text-center text-gray-500 dark:text-gray-400 text-lg py-12">No courses found matching your search.</p>';
    }
    exit; // STOP HERE for AJAX
}

// --- Regular Page Render (Include Header/Footer) ---
include '../includes/header.php';
?>

<div class="container mx-auto px-4 py-12 min-h-screen">
    <h1 class="text-4xl font-bold text-center mb-8 text-gray-800 dark:text-white">Our Courses</h1>

    <!-- Search & Filter Form (Glassmorphism) -->
    <div class="max-w-5xl mx-auto mb-12">
        <form method="GET"
            class="bg-white/30 dark:bg-gray-800/50 backdrop-blur-md border border-white/20 dark:border-gray-700/30 p-2 rounded-2xl shadow-lg flex flex-col md:flex-row gap-2 relative z-10">
            <!-- Search Input -->
            <div class="relative flex-grow">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </span>
                <input type="text" name="search" placeholder="Search for courses..."
                    value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                    class="w-full pl-10 pr-4 py-3 bg-white/50 dark:bg-gray-700/50 border-none rounded-xl focus:ring-2 focus:ring-blue-500 placeholder-gray-500 text-gray-900 dark:text-white transition placeholder-opacity-75 focus:placeholder-opacity-50">
            </div>

            <!-- Limit Dropdown -->
            <div class="relative min-w-[140px]">
                <select name="limit" onchange="this.form.submit()"
                    class="w-full h-full px-4 py-3 bg-white/50 dark:bg-gray-700/50 border-none rounded-xl focus:ring-2 focus:ring-blue-500 text-gray-700 dark:text-gray-200 cursor-pointer appearance-none">
                    <?php foreach ($valid_limits as $val): ?>
                        <option value="<?php echo $val; ?>" <?php echo $limit == $val ? 'selected' : ''; ?>>
                            Show
                            <?php echo $val; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-500">
                    <i class="fas fa-chevron-down text-sm"></i>
                </div>
            </div>

            <button type="submit"
                class="bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 hover:shadow-lg hover:scale-105 transition duration-300 font-medium whitespace-nowrap">
                Search
            </button>
            <?php if (isset($_GET['search'])): ?>
                <a href="courses.php"
                    class="bg-gray-500/80 text-white px-6 py-3 rounded-xl hover:bg-gray-600 hover:shadow-lg transition duration-300 font-medium flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Loading Spinner (Hidden by default) -->
    <div id="loading-spinner" class="hidden flex justify-center items-center mb-8">
        <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-blue-600"></div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (count($courses) > 0): ?>
            <?php foreach ($courses as $course): ?>
                <div
                    class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 rounded-xl shadow-xl overflow-hidden hover:shadow-2xl hover:scale-105 transition-all duration-300 flex flex-col h-full group">
                    <?php if ($course['thumbnail']): ?>
                        <div class="overflow-hidden h-56">
                            <img src="<?php echo htmlspecialchars($course['thumbnail']); ?>"
                                alt="<?php echo htmlspecialchars($course['title']); ?>"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                        </div>
                    <?php else: ?>
                        <div class="w-full h-56 bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-400">
                            No Image
                        </div>
                    <?php endif; ?>

                    <div class="p-6 flex flex-col flex-grow">
                        <h3
                            class="text-xl font-bold mb-2 text-gray-800 dark:text-white group-hover:text-blue-600 transition line-clamp-2">
                            <?php echo htmlspecialchars($course['title']); ?>
                        </h3>

                        <div class="text-sm text-gray-500 dark:text-gray-400 mb-4 flex justify-between items-center">
                            <span><i class="far fa-clock mr-1"></i> <?php echo htmlspecialchars($course['duration']); ?></span>
                            <span
                                class="font-bold text-green-600 dark:text-green-400">₹<?php echo number_format($course['fees']); ?></span>
                        </div>

                        <div class="text-gray-600 dark:text-gray-300 text-sm mb-6 flex-grow line-clamp-3">
                            <?php echo substr(htmlspecialchars($course['description']), 0, 100); ?>...
                        </div>

                        <a href="course_details.php?id=<?php echo $course['id']; ?>"
                            class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition shadow-md hover:shadow-lg text-sm">
                            View Details
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="col-span-full text-center text-gray-500 dark:text-gray-400 text-lg py-12">No courses available at the
                moment.</p>
        <?php endif; ?>
    </div>

    <!-- Pagination Controls -->
    <?php if ($total_pages > 1): ?>
        <div class="flex justify-center items-center mt-12 space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo htmlspecialchars($search); ?>&limit=<?php echo $limit; ?>"
                    class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                    Previous
                </a>
            <?php endif; ?>

            <span class="px-4 py-2 font-medium text-gray-600 dark:text-gray-400">
                Page <?php echo $page; ?> of <?php echo $total_pages; ?>
            </span>

            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo htmlspecialchars($search); ?>&limit=<?php echo $limit; ?>"
                    class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                    Next
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.querySelector('input[name="search"]');
        const limitSelect = document.querySelector('select[name="limit"]');
        const courseGrid = document.querySelector('.grid.grid-cols-1');
        const paginationContainer = document.querySelector('.flex.justify-center.items-center.mt-12'); // Select pagination
        const spinner = document.getElementById('loading-spinner');

        let timeout = null;

        searchInput.addEventListener('input', function () {
            clearTimeout(timeout);
            const query = this.value;
            const limit = limitSelect ? limitSelect.value : 6;

            // Show spinner immediately if typing
            spinner.classList.remove('hidden');
            courseGrid.classList.add('opacity-50'); // Dim the current results

            timeout = setTimeout(() => {
                fetch(`courses.php?ajax=1&search=${encodeURIComponent(query)}&limit=${limit}`)
                    .then(response => response.text())
                    .then(html => {
                        courseGrid.innerHTML = html;
                        courseGrid.classList.remove('opacity-50');
                        spinner.classList.add('hidden');

                        if (paginationContainer) {
                            paginationContainer.style.display = query.length > 0 ? 'none' : 'flex';
                        }
                    })
                    .catch(err => {
                        console.error('Search failed', err);
                        spinner.classList.add('hidden');
                        courseGrid.classList.remove('opacity-50');
                    });
            }, 300); // Debounce 300ms
        });
    });
</script>