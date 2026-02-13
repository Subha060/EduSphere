<?php include '../../includes/header.php'; ?>
<?php require_once '../../config/db.php'; ?>

<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$msg = "";
$msg_type = "";

// Handle Add User
if (isset($_POST['add_user'])) {
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $msg = "Invalid CSRF Token.";
        $msg_type = "error";
    } else {
        $full_name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $role = $_POST['role'];

        // Validate inputs
        if (empty($full_name) || empty($email) || empty($password) || empty($role)) {
            $msg = "All fields are required.";
            $msg_type = "error";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $msg = "Invalid email format.";
            $msg_type = "error";
        } else {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $msg = "Email already exists.";
                $msg_type = "error";
            } else {
                // Hash password and insert
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$full_name, $email, $hashed_password, $role])) {
                    $msg = "User added successfully!";
                    $msg_type = "success";
                } else {
                    $msg = "Failed to add user.";
                    $msg_type = "error";
                }
            }
        }
    }
}

// Handle Delete
if (isset($_POST['delete_user'])) {
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $msg = "Invalid CSRF Token.";
        $msg_type = "error";
    } else {
        $id = $_POST['user_id'];
        if ($id != $_SESSION['user_id']) { // Prevent self-delete
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            if ($stmt->execute([$id])) {
                $msg = "User deleted successfully!";
                $msg_type = "success";
            } else {
                $msg = "Failed to delete user.";
                $msg_type = "error";
            }
        } else {
            $msg = "You cannot delete your own account.";
            $msg_type = "error";
        }
    }
}

// Pagination Setup
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Count Total
$total_records = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_pages = ceil($total_records / $limit);

// Fetch Users
$stmt = $pdo->prepare("SELECT * FROM users ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll();
?>

<div class="container mx-auto px-4 py-8 min-h-screen">
    <div class="flex justify-between items-center mb-8">
        <h1 class="responsive-h1 font-bold text-gray-800 dark:text-white">Manage Users</h1>
        <button onclick="openAddUserModal()"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 md:px-6 rounded-lg transition shadow-md flex items-center gap-2">
            <i class="fas fa-plus"></i> <span class="responsive-button">Add New User</span>
        </button>
    </div>

    <?php if ($msg): ?>
        <div class="mb-6 px-4 py-3 rounded relative <?php echo $msg_type == 'success' ? 'bg-green-100 text-green-700 border border-green-400' : 'bg-red-100 text-red-700 border border-red-400'; ?>"
            role="alert">
            <span class="block sm:inline responsive-body"><?php echo $msg; ?></span>
        </div>
    <?php endif; ?>

    <!-- Role Filter Tabs -->
    <div
        class="mb-6 bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 rounded-xl p-2 shadow-lg">
        <div class="flex flex-wrap gap-2">
            <button onclick="filterUsers('all')"
                class="role-tab active flex-1 sm:flex-none px-6 py-3 rounded-lg font-semibold transition-all duration-300 bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-md">
                <i class="fas fa-users mr-2"></i>All Users
            </button>
            <button onclick="filterUsers('student')"
                class="role-tab flex-1 sm:flex-none px-6 py-3 rounded-lg font-semibold transition-all duration-300 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600">
                <i class="fas fa-user-graduate mr-2"></i>Students
            </button>
            <button onclick="filterUsers('faculty')"
                class="role-tab flex-1 sm:flex-none px-6 py-3 rounded-lg font-semibold transition-all duration-300 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600">
                <i class="fas fa-chalkboard-teacher mr-2"></i>Faculty
            </button>
            <button onclick="filterUsers('admin')"
                class="role-tab flex-1 sm:flex-none px-6 py-3 rounded-lg font-semibold transition-all duration-300 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600">
                <i class="fas fa-user-shield mr-2"></i>Admins
            </button>
        </div>
    </div>

    <!-- User List -->


    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden transition-colors duration-300">
        <!-- Desktop Table View -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200 uppercase text-sm leading-normal">
                        <th class="py-3 px-6">ID</th>
                        <th class="py-3 px-6">Name</th>
                        <th class="py-3 px-6">Email</th>
                        <th class="py-3 px-6">Role</th>
                        <th class="py-3 px-6">Joined</th>
                        <th class="py-3 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 dark:text-gray-300 text-sm font-light">
                    <?php foreach ($users as $user): ?>
                        <tr data-role="<?php echo $user['role']; ?>"
                            class="user-row border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                            <td class="py-3 px-6 text-left whitespace-nowrap font-medium"><?php echo $user['id']; ?></td>
                            <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($user['email']); ?></td>
                            <td class="py-3 px-6 text-left">
                                <span
                                    class="py-1 px-3 rounded-full text-xs font-bold 
                                    <?php echo $user['role'] == 'admin' ? 'bg-red-200 text-red-700' : ($user['role'] == 'faculty' ? 'bg-yellow-200 text-yellow-700' : 'bg-green-200 text-green-700'); ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td class="py-3 px-6 text-left"><?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <div class="flex item-center justify-center space-x-2">
                                    <a href="edit_user.php?id=<?php echo $user['id']; ?>"
                                        class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300 flex items-center justify-center hover:bg-blue-200 dark:hover:bg-blue-800 transition transform hover:scale-110">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($user['role'] != 'admin'): ?>
                                        <form method="POST"
                                            onsubmit="return confirm('Are you sure? This will delete all associated data.');"
                                            style="display: inline-block;">
                                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" name="delete_user"
                                                class="w-8 h-8 rounded-full bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-300 flex items-center justify-center hover:bg-red-200 dark:hover:bg-red-800 transition transform hover:scale-110">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span
                                            class="w-8 h-8 flex items-center justify-center text-gray-400 cursor-not-allowed"><i
                                                class="fas fa-ban"></i></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden divide-y divide-gray-200 dark:divide-gray-700">
            <?php foreach ($users as $user): ?>
                <div data-role="<?php echo $user['role']; ?>" class="user-row p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                    <!-- Header: Name and Role -->
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800 dark:text-gray-200 text-lg">
                                <?php echo htmlspecialchars($user['full_name']); ?>
                            </h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">ID: <?php echo $user['id']; ?></p>
                        </div>
                        <span
                            class="py-1 px-2.5 rounded-full text-xs font-bold uppercase
                            <?php echo $user['role'] == 'admin' ? 'bg-red-200 text-red-700 dark:bg-red-900/30 dark:text-red-400' : ($user['role'] == 'faculty' ? 'bg-yellow-200 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400' : 'bg-green-200 text-green-700 dark:bg-green-900/30 dark:text-green-400'); ?>">
                            <?php echo ucfirst($user['role']); ?>
                        </span>
                    </div>

                    <!-- User Details -->
                    <div class="space-y-2 mb-4 text-sm">
                        <div class="flex items-center text-gray-600 dark:text-gray-400">
                            <i class="fas fa-envelope w-5 text-xs"></i>
                            <span class="truncate"><?php echo htmlspecialchars($user['email']); ?></span>
                        </div>
                        <div class="flex items-center text-gray-600 dark:text-gray-400">
                            <i class="fas fa-calendar w-5 text-xs"></i>
                            <span class="text-xs">Joined
                                <?php echo date('M d, Y', strtotime($user['created_at'])); ?></span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2">
                        <a href="edit_user.php?id=<?php echo $user['id']; ?>"
                            class="flex-1 bg-blue-100 hover:bg-blue-200 dark:bg-blue-900 dark:hover:bg-blue-800 text-blue-700 dark:text-blue-300 font-medium py-2 px-4 rounded-lg transition text-center text-sm">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                        <?php if ($user['role'] != 'admin'): ?>
                            <form method="POST" class="flex-1"
                                onsubmit="return confirm('Are you sure? This will delete all associated data.');">
                                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" name="delete_user"
                                    class="w-full bg-red-100 hover:bg-red-200 dark:bg-red-900 dark:hover:bg-red-800 text-red-700 dark:text-red-300 font-medium py-2 px-4 rounded-lg transition text-sm">
                                    <i class="fas fa-trash-alt mr-1"></i> Delete
                                </button>
                            </form>
                        <?php else: ?>
                            <button disabled
                                class="flex-1 bg-gray-100 dark:bg-gray-700 text-gray-400 dark:text-gray-500 font-medium py-2 px-4 rounded-lg cursor-not-allowed text-sm">
                                <i class="fas fa-ban mr-1"></i> Protected
                            </button>
                        <?php endif; ?>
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

<!-- Add User Modal -->
<div id="addUserModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4 border-b pb-4 dark:border-gray-700">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Add New User</h3>
                <button onclick="closeAddUserModal()"
                    class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Name</label>
                    <input type="text" name="full_name" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                    <input type="email" name="email" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                    <input type="password" name="password" required minlength="6"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Minimum 6 characters</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Role</label>
                    <select name="role" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
                        <option value="">Select Role</option>
                        <option value="student">Student</option>
                        <option value="faculty">Faculty</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex gap-3 justify-end pt-4 border-t dark:border-gray-700">
                    <button type="button" onclick="closeAddUserModal()"
                        class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition shadow-md">Cancel</button>
                    <button type="submit" name="add_user"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition shadow-md">Add
                        User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openAddUserModal() {
        document.getElementById('addUserModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Prevent background scroll
    }

    function closeAddUserModal() {
        document.getElementById('addUserModal').classList.add('hidden');
        document.body.style.overflow = 'auto'; // Restore scroll
    }

    // Close modal on outside click
    document.getElementById('addUserModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeAddUserModal();
        }
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAddUserModal();
        }
    });

    // Filter users by role
    function filterUsers(role) {
        const userRows = document.querySelectorAll('.user-row');
        const tabs = document.querySelectorAll('.role-tab');
        
        // Update tab styles
        tabs.forEach(tab => {
            tab.classList.remove('bg-gradient-to-r', 'from-blue-600', 'to-blue-700', 'text-white', 'shadow-md', 'active');
            tab.classList.add('bg-gray-200', 'dark:bg-gray-700', 'text-gray-700', 'dark:text-gray-300', 'hover:bg-gray-300', 'dark:hover:bg-gray-600');
        });
        
        // Highlight active tab
        event.target.classList.remove('bg-gray-200', 'dark:bg-gray-700', 'text-gray-700', 'dark:text-gray-300', 'hover:bg-gray-300', 'dark:hover:bg-gray-600');
        event.target.classList.add('bg-gradient-to-r', 'from-blue-600', 'to-blue-700', 'text-white', 'shadow-md', 'active');
        
        // Filter rows
        userRows.forEach(row => {
            if (role === 'all' || row.getAttribute('data-role') === role) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>

<?php include '../../includes/footer.php'; ?>