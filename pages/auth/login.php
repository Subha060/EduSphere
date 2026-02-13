<?php include '../../includes/header.php'; ?>

<div
    class="min-h-screen flex items-center justify-center relative overflow-hidden bg-gray-100 dark:bg-gray-900 py-16 px-4 sm:px-6 lg:px-8">
    <!-- Background Elements for Glass Effect -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
        <div
            class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
        </div>
        <div
            class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000">
        </div>
        <div
            class="absolute bottom-[-20%] left-[20%] w-96 h-96 bg-pink-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000">
        </div>
    </div>

    <div
        class="max-w-md w-full space-y-8 bg-white/30 dark:bg-gray-800/50 backdrop-blur-xl border border-white/20 dark:border-gray-700/30 p-8 rounded-2xl shadow-2xl relative z-10 transition-colors duration-300">
        <div>
            <h2 id="login-title" class="mt-6 text-center text-3xl font-extrabold text-gray-900 dark:text-white">
                Student Login
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-400">
                Or <a href="register.php" class="font-medium text-blue-600 hover:text-blue-500 transition">register for
                    a new account</a>
            </p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative text-center" role="alert">
                <span class="block sm:inline"><?php echo htmlspecialchars($_GET['error']); ?></span>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative text-center"
                role="alert">
                <span class="block sm:inline"><?php echo htmlspecialchars($_GET['success']); ?></span>
            </div>
        <?php endif; ?>

        <!-- Role Toggle -->
        <div class="flex justify-center gap-2 mb-6">
            <button type="button"
                class="toggle-btn active flex-1 py-2.5 px-4 rounded-lg text-sm font-semibold transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-md hover:shadow-lg transform hover:scale-105"
                onclick="setLoginType('student')">
                <i class="fas fa-user-graduate mr-1"></i> Student
            </button>
            <button type="button"
                class="toggle-btn flex-1 py-2.5 px-4 rounded-lg text-sm font-semibold text-gray-700 bg-gray-200 hover:bg-gray-300 dark:bg-slate-700 dark:text-gray-200 dark:hover:bg-slate-600 transition duration-200 focus:outline-none shadow-sm"
                onclick="setLoginType('faculty')">
                <i class="fas fa-chalkboard-teacher mr-1"></i> Faculty
            </button>
            <button type="button"
                class="toggle-btn flex-1 py-2.5 px-4 rounded-lg text-sm font-semibold text-gray-700 bg-gray-200 hover:bg-gray-300 dark:bg-slate-700 dark:text-gray-200 dark:hover:bg-slate-600 transition duration-200 focus:outline-none shadow-sm"
                onclick="setLoginType('admin')">
                <i class="fas fa-user-shield mr-1"></i> Admin
            </button>
        </div>

        <form class="mt-8 space-y-6" action="login_process.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <input type="hidden" name="login_type" id="login_type" value="student">

            <div class="rounded-md shadow-sm -space-y-px">
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email
                        address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                        class="appearance-none relative block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 placeholder-gray-500 text-gray-900 dark:text-white rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm dark:bg-gray-700 transition"
                        placeholder="Email address">
                </div>
                <div>
                    <label for="password"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            class="appearance-none relative block w-full px-3 py-2 pr-10 border border-gray-300 dark:border-gray-600 placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white bg-white dark:bg-gray-700 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition"
                            placeholder="Password">
                        <button type="button" onclick="togglePassword('password', 'toggleIcon')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition">
                            <i id="toggleIcon" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end">
                <div class="text-sm">
                    <a href="forgot_password.php"
                        class="font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400">
                        Forgot your password?
                    </a>
                </div>
            </div>

            <div>
                <button type="submit"
                    class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out shadow-md hover:shadow-lg">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <!-- Heroicon name: solid/lock-closed -->
                        <svg class="h-5 w-5 text-blue-500 group-hover:text-blue-400" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </span>
                    Sign in
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function setLoginType(type) {
        document.getElementById('login_type').value = type;

        // Update Buttons
        const buttons = document.querySelectorAll('.toggle-btn');

        // Remove active state from all buttons
        buttons.forEach(btn => {
            btn.classList.remove('bg-gradient-to-r', 'from-blue-600', 'to-blue-700', 'text-white', 'shadow-md', 'hover:shadow-lg', 'transform', 'hover:scale-105');
            btn.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300', 'dark:bg-slate-700', 'dark:text-gray-200', 'dark:hover:bg-slate-600', 'shadow-sm');
        });

        // Add active state to selected button and update title
        if (type === 'student') {
            buttons[0].classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300', 'dark:bg-slate-700', 'dark:text-gray-200', 'dark:hover:bg-slate-600', 'shadow-sm');
            buttons[0].classList.add('bg-gradient-to-r', 'from-blue-600', 'to-blue-700', 'text-white', 'shadow-md', 'hover:shadow-lg', 'transform', 'hover:scale-105');
            document.getElementById('login-title').innerText = "Student Login";
        } else if (type === 'faculty') {
            buttons[1].classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300', 'dark:bg-slate-700', 'dark:text-gray-200', 'dark:hover:bg-slate-600', 'shadow-sm');
            buttons[1].classList.add('bg-gradient-to-r', 'from-blue-600', 'to-blue-700', 'text-white', 'shadow-md', 'hover:shadow-lg', 'transform', 'hover:scale-105');
            document.getElementById('login-title').innerText = "Faculty Login";
        } else {
            buttons[2].classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300', 'dark:bg-slate-700', 'dark:text-gray-200', 'dark:hover:bg-slate-600', 'shadow-sm');
            buttons[2].classList.add('bg-gradient-to-r', 'from-blue-600', 'to-blue-700', 'text-white', 'shadow-md', 'hover:shadow-lg', 'transform', 'hover:scale-105');
            document.getElementById('login-title').innerText = "Admin Login";
        }
    }

    // Toggle Password Visibility
    function togglePassword(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const toggleIcon = document.getElementById(iconId);

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>

<?php include '../../includes/footer.php'; ?>