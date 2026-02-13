<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';

// Define Base URL manually for XAMPP environment if not already defined
if (!isset($base_url)) {
    $base_url = "/dashboard/EduSphere";
}

// Get current page for active nav highlighting
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSphere - Learn & Grow</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#4a90e2',
                        secondary: '#50e3c2',
                        dark: '#1a202c',
                        light: '#f7fafc'
                    }
                }
            }
        }
    </script>
    <!-- Custom CSS (for animations/overrides) -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    <!-- Responsive Typography -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/responsive-text.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body
    class="bg-gradient-to-br from-gray-50 to-blue-50 dark:from-slate-950 dark:via-indigo-950 dark:to-slate-900 text-gray-800 dark:text-gray-100 transition-colors duration-300 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav
        class="backdrop-blur-md bg-white/70 dark:bg-slate-950/90 sticky top-0 z-50 border-b border-gray-200/50 dark:border-slate-700/50 shadow-sm dark:shadow-blue-900/20 transition-colors duration-300">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="<?php echo $base_url; ?>/index.php" class="flex items-center space-x-3 group">
                    <!-- SVG Logo Icon -->
                    <div class="relative w-10 h-10">
                        <svg viewBox="0 0 100 100" class="w-full h-full">
                            <!-- Gradient Definitions -->
                            <defs>
                                <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#3B82F6;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#8B5CF6;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <!-- Globe/Sphere -->
                            <circle cx="50" cy="55" r="35" fill="url(#logoGradient)" opacity="0.2" />
                            <circle cx="50" cy="55" r="35" fill="none" stroke="url(#logoGradient)" stroke-width="3" />
                            <!-- Globe Lines -->
                            <ellipse cx="50" cy="55" rx="35" ry="15" fill="none" stroke="url(#logoGradient)"
                                stroke-width="2" opacity="0.6" />
                            <ellipse cx="50" cy="55" rx="15" ry="35" fill="none" stroke="url(#logoGradient)"
                                stroke-width="2" opacity="0.6" />
                            <line x1="50" y1="20" x2="50" y2="90" stroke="url(#logoGradient)" stroke-width="2"
                                opacity="0.6" />
                            <!-- Graduation Cap -->
                            <polygon points="50,15 70,25 50,35 30,25" fill="url(#logoGradient)" />
                            <rect x="48" y="35" width="4" height="15" fill="url(#logoGradient)" />
                            <circle cx="50" cy="52" r="3" fill="url(#logoGradient)" />
                        </svg>
                    </div>
                    <!-- Brand Text -->
                    <span
                        class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-400 dark:to-purple-400 bg-clip-text text-transparent font-sans tracking-wide group-hover:scale-105 transition-transform duration-300">
                        EduSphere
                    </span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?php echo $base_url; ?>/index.php"
                        class="<?php echo ($current_page == 'index.php') ? 'text-blue-600 dark:text-blue-400 font-bold border-b-2 border-blue-600 dark:border-blue-400' : 'hover:text-blue-600 dark:hover:text-blue-400'; ?> font-medium transition">Home</a>
                    <a href="<?php echo $base_url; ?>/pages/courses.php"
                        class="<?php echo ($current_page == 'courses.php' || $current_page == 'course_details.php') ? 'text-blue-600 dark:text-blue-400 font-bold border-b-2 border-blue-600 dark:border-blue-400' : 'hover:text-blue-600 dark:hover:text-blue-400'; ?> font-medium transition">Courses</a>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] == 'admin'): ?>
                            <a href="<?php echo $base_url; ?>/pages/admin/dashboard.php"
                                class="<?php echo ($current_page == 'dashboard.php' && $current_dir == 'admin') ? 'text-blue-600 dark:text-blue-400 font-bold border-b-2 border-blue-600 dark:border-blue-400' : 'hover:text-blue-600 dark:hover:text-blue-400'; ?> font-medium transition">Dashboard</a>

                            <!-- Quick Actions Dropdown -->
                            <div class="relative group">
                                <button
                                    class="flex items-center hover:text-blue-600 dark:hover:text-blue-400 font-medium transition focus:outline-none">
                                    Quick Actions <i class="fas fa-chevron-down ml-1 text-xs"></i>
                                </button>
                                <div
                                    class="absolute right-0 mt-0 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-100 dark:border-gray-700 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 transform origin-top-right">
                                    <div class="py-1">
                                        <a href="<?php echo $base_url; ?>/pages/admin/courses.php"
                                            class="block px-4 py-2 text-sm <?php echo ($current_page == 'courses.php' && $current_dir == 'admin') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400'; ?> flex items-center">
                                            <i class="fas fa-book mr-2"></i> Manage Courses
                                        </a>
                                        <a href="<?php echo $base_url; ?>/pages/admin/applications.php"
                                            class="block px-4 py-2 text-sm <?php echo ($current_page == 'applications.php') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400'; ?> flex items-center">
                                            <i class="fas fa-file-alt mr-2"></i> Applications
                                        </a>
                                        <a href="<?php echo $base_url; ?>/pages/admin/users.php"
                                            class="block px-4 py-2 text-sm <?php echo ($current_page == 'users.php') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400'; ?> flex items-center">
                                            <i class="fas fa-users mr-2"></i> Users
                                        </a>
                                        <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>
                                        <a href="<?php echo $base_url; ?>/pages/admin/payments.php"
                                            class="block px-4 py-2 text-sm <?php echo ($current_page == 'payments.php') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400'; ?> flex items-center">
                                            <i class="fas fa-credit-card mr-2"></i> Payments
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php elseif ($_SESSION['role'] == 'faculty'): ?>
                            <a href="<?php echo $base_url; ?>/pages/faculty/dashboard.php"
                                class="<?php echo ($current_page == 'dashboard.php' && $current_dir == 'faculty') ? 'text-blue-600 dark:text-blue-400 font-bold border-b-2 border-blue-600 dark:border-blue-400' : 'hover:text-blue-600 dark:hover:text-blue-400'; ?> font-medium transition">Dashboard</a>
                        <?php else: ?>
                            <a href="<?php echo $base_url; ?>/pages/student/dashboard.php"
                                class="<?php echo ($current_page == 'dashboard.php' && $current_dir == 'student') ? 'text-blue-600 dark:text-blue-400 font-bold border-b-2 border-blue-600 dark:border-blue-400' : 'hover:text-blue-600 dark:hover:text-blue-400'; ?> font-medium transition">Dashboard</a>
                            <a href="<?php echo $base_url; ?>/pages/student/profile.php"
                                class="<?php echo ($current_page == 'profile.php' && $current_dir == 'student') ? 'text-blue-600 dark:text-blue-400 font-bold border-b-2 border-blue-600 dark:border-blue-400' : 'hover:text-blue-600 dark:hover:text-blue-400'; ?> font-medium transition">Profile</a>
                        <?php endif; ?>
                        <a href="<?php echo $base_url; ?>/pages/auth/logout.php"
                            class="group relative inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gradient-to-r from-red-500 to-pink-600 text-white font-semibold shadow-md hover:shadow-lg hover:from-red-600 hover:to-pink-700 transition-all duration-300 transform hover:scale-105 overflow-hidden">
                            <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-20 transition-opacity">
                            </div>
                            <i class="fas fa-sign-out-alt text-sm relative z-10"></i>
                            <span class="relative z-10 responsive-button">Logout</span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo $base_url; ?>/pages/auth/login.php"
                            class="group relative inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gradient-to-r from-green-500 to-teal-600 text-white font-semibold shadow-md hover:shadow-lg hover:from-green-600 hover:to-teal-700 transition-all duration-300 transform hover:scale-105 overflow-hidden">
                            <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-20 transition-opacity">
                            </div>
                            <i class="fas fa-sign-in-alt text-sm relative z-10"></i>
                            <span class="relative z-10 responsive-button">Login</span>
                        </a>
                        <a href="<?php echo $base_url; ?>/pages/auth/register.php"
                            class="group relative inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold shadow-md hover:shadow-lg hover:from-blue-700 hover:to-purple-700 transition-all duration-300 transform hover:scale-105 overflow-hidden">
                            <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-20 transition-opacity">
                            </div>
                            <i class="fas fa-user-plus text-sm relative z-10"></i>
                            <span class="relative z-10 responsive-button">Register</span>
                        </a>
                    <?php endif; ?>

                    <!-- Dark Mode Toggle -->
                    <button id="theme-toggle" onclick="toggleDarkMode()"
                        class="text-xl p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition focus:outline-none">
                        🌙
                    </button>
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden flex flex-col space-y-1.5 focus:outline-none p-2" id="mobile-menu-btn">
                    <span class="w-6 h-0.5 bg-gray-600 dark:bg-gray-300"></span>
                    <span class="w-6 h-0.5 bg-gray-600 dark:bg-gray-300"></span>
                    <span class="w-6 h-0.5 bg-gray-600 dark:bg-gray-300"></span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu (Hidden by default) -->
        <div class="md:hidden hidden bg-white dark:bg-gray-800 border-t dark:border-gray-700 transition-all duration-300 ease-in-out"
            id="mobile-menu">
            <div class="flex flex-col px-4 py-4 space-y-4">
                <a href="<?php echo $base_url; ?>/index.php"
                    class="hover:text-blue-600 dark:hover:text-blue-400 font-medium">Home</a>
                <a href="<?php echo $base_url; ?>/pages/courses.php"
                    class="hover:text-blue-600 dark:hover:text-blue-400 font-medium">Courses</a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <a href="<?php echo $base_url; ?>/pages/admin/dashboard.php"
                            class="hover:text-blue-600 dark:hover:text-blue-400 font-medium">Dashboard</a>
                        <a href="<?php echo $base_url; ?>/pages/admin/courses.php"
                            class="hover:text-blue-600 dark:hover:text-blue-400 font-medium">Manage Courses</a>
                        <a href="<?php echo $base_url; ?>/pages/admin/users.php"
                            class="hover:text-blue-600 dark:hover:text-blue-400 font-medium">Manage Users</a>
                        <a href="<?php echo $base_url; ?>/pages/admin/payments.php"
                            class="hover:text-blue-600 dark:hover:text-blue-400 font-medium">Payments</a>
                    <?php elseif ($_SESSION['role'] == 'faculty'): ?>
                        <a href="<?php echo $base_url; ?>/pages/faculty/dashboard.php"
                            class="hover:text-blue-600 dark:hover:text-blue-400 font-medium">Dashboard</a>
                        <a href="<?php echo $base_url; ?>/pages/faculty/profile.php"
                            class="hover:text-blue-600 dark:hover:text-blue-400 font-medium">Profile</a>
                    <?php else: ?>
                        <a href="<?php echo $base_url; ?>/pages/student/dashboard.php"
                            class="hover:text-blue-600 dark:hover:text-blue-400 font-medium">Dashboard</a>
                        <a href="<?php echo $base_url; ?>/pages/student/profile.php"
                            class="hover:text-blue-600 dark:hover:text-blue-400 font-medium">Profile</a>
                    <?php endif; ?>
                    <a href="<?php echo $base_url; ?>/pages/auth/logout.php"
                        class="group relative w-full text-center inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-gradient-to-r from-red-500 to-pink-600 text-white font-semibold shadow-md hover:shadow-lg hover:from-red-600 hover:to-pink-700 transition-all duration-300 transform hover:scale-105 overflow-hidden">
                        <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-20 transition-opacity"></div>
                        <i class="fas fa-sign-out-alt text-sm relative z-10"></i>
                        <span class="relative z-10">Logout</span>
                    </a>
                <?php else: ?>
                    <a href="<?php echo $base_url; ?>/pages/auth/login.php"
                        class="group relative w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-gradient-to-r from-green-500 to-teal-600 text-white font-semibold shadow-md hover:shadow-lg hover:from-green-600 hover:to-teal-700 transition-all duration-300 transform hover:scale-105 overflow-hidden">
                        <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-20 transition-opacity"></div>
                        <i class="fas fa-sign-in-alt text-sm relative z-10"></i>
                        <span class="relative z-10">Login</span>
                    </a>
                    <a href="<?php echo $base_url; ?>/pages/auth/register.php"
                        class="group relative w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold shadow-md hover:shadow-lg hover:from-blue-700 hover:to-purple-700 transition-all duration-300 transform hover:scale-105 overflow-hidden">
                        <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-20 transition-opacity"></div>
                        <i class="fas fa-user-plus text-sm relative z-10"></i>
                        <span class="relative z-10">Register</span>
                    </a>
                <?php endif; ?>
                <button onclick="toggleDarkMode()"
                    class="text-left font-medium flex items-center gap-2 hover:text-blue-600 dark:hover:text-blue-400">
                    <span>🌓 Toggle Theme</span>
                </button>
            </div>
        </div>
    </nav>
    <main class="min-h-screen">