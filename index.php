<?php include 'includes/header.php'; ?>
<?php require_once 'config/db.php'; ?>


<!-- Enhanced Hero Section -->
<section class="relative bg-gradient-to-br from-blue-600 via-purple-600 to-teal-500 text-white py-24 overflow-hidden">
    <!-- Animated Background Shapes -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute w-96 h-96 bg-white/10 rounded-full blur-3xl -top-20 -left-20 animate-float"></div>
        <div class="absolute w-80 h-80 bg-pink-400/20 rounded-full blur-3xl top-40 right-20 animate-float-delayed">
        </div>
        <div class="absolute w-64 h-64 bg-yellow-400/10 rounded-full blur-2xl bottom-20 left-1/3 animate-float-slow">
        </div>

        <!-- Floating Particles -->
        <div class="particles-container">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
    </div>

    <!-- Grid Pattern Overlay -->
    <div
        class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSAxMCAwIEwgMCAwIDAgMTAiIGZpbGw9Im5vbmUiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS13aWR0aD0iMC41IiBvcGFjaXR5PSIwLjEiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjZ3JpZCkiLz48L3N2Zz4=')] opacity-20">
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Badge -->
            <div
                class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-md px-4 py-2 rounded-full mb-6 animate-fade-in-down border border-white/30">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                <span class="text-sm font-medium">🎓 India's Leading Online University</span>
            </div>

            <!-- Main Heading with Gradient -->
            <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
                <span
                    class="bg-gradient-to-r from-white via-blue-100 to-white bg-clip-text text-transparent animate-gradient-x">
                    Welcome to
                </span>
                <br>
                <span class="relative inline-block">
                    <span
                        class="bg-gradient-to-r from-yellow-200 via-pink-200 to-blue-200 bg-clip-text text-transparent animate-gradient-x">
                        EduSphere
                    </span>
                    <svg class="absolute -bottom-2 left-0 w-full" height="12" viewBox="0 0 200 12" fill="none">
                        <path d="M2 10C60 2, 140 2, 198 10" stroke="url(#gradient)" stroke-width="3"
                            stroke-linecap="round" class="animate-draw-line" />
                        <defs>
                            <linearGradient id="gradient" x1="0%" y1="0%" x2="100%">
                                <stop offset="0%" style="stop-color:#fbbf24;stop-opacity:0.8" />
                                <stop offset="50%" style="stop-color:#ec4899;stop-opacity:0.8" />
                                <stop offset="100%" style="stop-color:#60a5fa;stop-opacity:0.8" />
                            </linearGradient>
                        </defs>
                    </svg>
                </span>
            </h1>

            <!-- Subtitle with Typing Effect -->
            <p class="text-xl md:text-2xl mb-8 opacity-90 max-w-3xl mx-auto animate-fade-in-up delay-300">
                Empowering the next generation of leaders through <span class="font-bold text-yellow-200">modern
                    education</span> and <span class="font-bold text-pink-200">industry-ready skills</span>.
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12 animate-fade-in-up delay-500">
                <a href="pages/courses.php"
                    class="group relative inline-flex items-center justify-center gap-2 bg-white text-blue-600 font-bold py-4 px-8 rounded-full shadow-2xl hover:shadow-white/50 hover:scale-105 transition-all duration-300 overflow-hidden">
                    <!-- Gradient Overlay -->
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-blue-600 to-purple-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-full">
                    </div>

                    <!-- Content -->
                    <span
                        class="relative z-10 flex items-center gap-2 group-hover:text-white transition-colors duration-300">
                        <i class="fas fa-rocket"></i>
                        Explore Courses
                        <span class="ml-1">→</span>
                    </span>
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- User is logged in - redirect to dashboard -->
                    <a href="pages/<?php echo $_SESSION['role']; ?>/dashboard.php"
                        class="relative inline-flex items-center justify-center gap-2 bg-transparent border-2 border-white text-white font-bold py-4 px-8 rounded-full backdrop-blur-sm hover:bg-white hover:text-blue-600 transition-all duration-300 hover:scale-105 shadow-lg">
                        <i class="fas fa-tachometer-alt"></i>
                        Go to Dashboard
                    </a>
                <?php else: ?>
                    <!-- User is not logged in - show registration -->
                    <a href="pages/auth/register.php"
                        class="relative inline-flex items-center justify-center gap-2 bg-transparent border-2 border-white text-white font-bold py-4 px-8 rounded-full backdrop-blur-sm hover:bg-white hover:text-blue-600 transition-all duration-300 hover:scale-105 shadow-lg">
                        <i class="fas fa-user-plus"></i>
                        Start Free Trial
                    </a>
                <?php endif; ?>
            </div>

            <!-- Trust Indicators -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-3xl mx-auto animate-fade-in-up delay-700">
                <div
                    class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl p-4 hover:bg-white/20 transition duration-300">
                    <div class="text-3xl font-bold mb-1">20+</div>
                    <div class="text-sm opacity-80">Courses</div>
                </div>
                <div
                    class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl p-4 hover:bg-white/20 transition duration-300">
                    <div class="text-3xl font-bold mb-1">500+</div>
                    <div class="text-sm opacity-80">Students</div>
                </div>
                <div
                    class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl p-4 hover:bg-white/20 transition duration-300">
                    <div class="text-3xl font-bold mb-1">50+</div>
                    <div class="text-sm opacity-80">Faculty</div>
                </div>
                <div
                    class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl p-4 hover:bg-white/20 transition duration-300">
                    <div class="text-3xl font-bold mb-1">95%</div>
                    <div class="text-sm opacity-80">Success</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave Shape at Bottom -->
    <div class="absolute bottom-0 left-0 w-full">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
            <path
                d="M0,64L48,69.3C96,75,192,85,288,80C384,75,480,53,576,48C672,43,768,53,864,58.7C960,64,1056,64,1152,58.7C1248,53,1344,43,1392,37.3L1440,32L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"
                fill="white" fill-opacity="0.1" class="animate-wave" />
        </svg>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div
            class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 p-8 rounded-xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 text-center group">
            <div class="text-blue-500 text-4xl mb-4 transform group-hover:scale-110 transition duration-300"><i
                    class="fas fa-chalkboard-teacher"></i></div>
            <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-white">Expert Faculty</h3>
            <p class="text-gray-600 dark:text-gray-300">Learn from industry experts and experienced professors.</p>
        </div>
        <div
            class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 p-8 rounded-xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 text-center group">
            <div class="text-teal-500 text-4xl mb-4 transform group-hover:scale-110 transition duration-300"><i
                    class="fas fa-book-open"></i></div>
            <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-white">Modern Curriculum</h3>
            <p class="text-gray-600 dark:text-gray-300">Up-to-date courses designed for the current job market.</p>
        </div>
        <div
            class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 p-8 rounded-xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 text-center group">
            <div class="text-purple-500 text-4xl mb-4 transform group-hover:scale-110 transition duration-300"><i
                    class="fas fa-briefcase"></i></div>
            <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-white">Career Support</h3>
            <p class="text-gray-600 dark:text-gray-300">Get guidance and support to kickstart your career.</p>
        </div>
    </div>
</section>

<!-- Statistics Counter Section -->
<section class="py-16 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="transform hover:scale-110 transition duration-300">
                <div class="text-5xl font-bold mb-2" data-target="20">0</div>
                <p class="text-lg opacity-90">Courses Offered</p>
            </div>
            <div class="transform hover:scale-110 transition duration-300">
                <div class="text-5xl font-bold mb-2" data-target="500">0</div>
                <p class="text-lg opacity-90">Students Enrolled</p>
            </div>
            <div class="transform hover:scale-110 transition duration-300">
                <div class="text-5xl font-bold mb-2" data-target="50">0</div>
                <p class="text-lg opacity-90">Expert Faculty</p>
            </div>
            <div class="transform hover:scale-110 transition duration-300">
                <div class="text-5xl font-bold mb-2" data-target="95">0</div>
                <p class="text-lg opacity-90">Success Rate %</p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-16 bg-white dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 text-gray-800 dark:text-white">Why Choose EduSphere?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div
                class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 p-6 rounded-xl shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-center group">
                <div
                    class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 transition duration-300">
                    <i class="fas fa-award text-blue-600 dark:text-blue-300 text-2xl group-hover:text-white"></i>
                </div>
                <h3 class="text-lg font-bold mb-2 text-gray-800 dark:text-white">Accredited Programs</h3>
                <p class="text-gray-600 dark:text-gray-300 text-sm">All our programs are nationally accredited and
                    recognized worldwide.</p>
            </div>
            <div
                class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 p-6 rounded-xl shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-center group">
                <div
                    class="w-16 h-16 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-green-600 transition duration-300">
                    <i class="fas fa-clock text-green-600 dark:text-green-300 text-2xl group-hover:text-white"></i>
                </div>
                <h3 class="text-lg font-bold mb-2 text-gray-800 dark:text-white">Flexible Learning</h3>
                <p class="text-gray-600 dark:text-gray-300 text-sm">Study at your own pace with online and hybrid
                    learning options.</p>
            </div>
            <div
                class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 p-6 rounded-xl shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-center group">
                <div
                    class="w-16 h-16 bg-purple-100 dark:bg-purple-900 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-600 transition duration-300">
                    <i
                        class="fas fa-graduation-cap text-purple-600 dark:text-purple-300 text-2xl group-hover:text-white"></i>
                </div>
                <h3 class="text-lg font-bold mb-2 text-gray-800 dark:text-white">Career Placement</h3>
                <p class="text-gray-600 dark:text-gray-300 text-sm">95% placement rate with top companies through our
                    career center.</p>
            </div>
            <div
                class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 p-6 rounded-xl shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-center group">
                <div
                    class="w-16 h-16 bg-yellow-100 dark:bg-yellow-900 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-yellow-600 transition duration-300">
                    <i
                        class="fas fa-dollar-sign text-yellow-600 dark:text-yellow-300 text-2xl group-hover:text-white"></i>
                </div>
                <h3 class="text-lg font-bold mb-2 text-gray-800 dark:text-white">Affordable Tuition</h3>
                <p class="text-gray-600 dark:text-gray-300 text-sm">Competitive fees with scholarships and financial aid
                    available.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Courses -->
<section class="py-16 bg-gray-50 dark:bg-gray-800 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 text-gray-800 dark:text-white">Featured Courses</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php
            // Fetch 3 featured courses (or just latest)
            $stmt = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC LIMIT 3");
            while ($course = $stmt->fetch()):
                ?>
                <div
                    class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 rounded-xl shadow-xl overflow-hidden hover:shadow-2xl hover:scale-105 transition-all duration-300 group">
                    <?php if ($course['thumbnail']): ?>
                        <div class="overflow-hidden">
                            <img src="<?php echo htmlspecialchars($course['thumbnail']); ?>"
                                alt="<?php echo htmlspecialchars($course['title']); ?>"
                                class="w-full h-48 object-cover transform group-hover:scale-110 transition duration-500">
                        </div>
                    <?php else: ?>
                        <div class="w-full h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500">No
                            Image</div>
                    <?php endif; ?>
                    <div class="p-6">
                        <h3
                            class="text-xl font-bold mb-2 text-gray-800 dark:text-white group-hover:text-blue-600 transition">
                            <?php echo htmlspecialchars($course['title']); ?>
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">
                            <?php echo substr(htmlspecialchars($course['description']), 0, 100); ?>...
                        </p>
                        <a href="pages/course_details.php?id=<?php echo $course['id']; ?>"
                            class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition shadow-md hover:shadow-lg">View
                            Details</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-12">
            <a href="pages/courses.php"
                class="inline-block border-2 border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-bold py-2 px-6 rounded transition duration-300">View
                All Courses</a>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-16 bg-white dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4 text-center max-w-3xl">
        <h2 class="text-3xl font-bold mb-6 text-gray-800 dark:text-white">About EduSphere</h2>
        <p class="text-lg text-gray-600 dark:text-gray-300 leading-relaxed">
            EduSphere is a premier institution dedicated to fostering academic excellence and holistic development.
            With state-of-the-art facilities and a curriculum designed for the future, we empower students to achieve
            their dreams. Our campus is a vibrant community of learners and innovators.
        </p>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-16 bg-blue-50 dark:bg-gray-800 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 text-gray-800 dark:text-white">Student Success Stories</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div
                class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 p-8 rounded-xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 text-center">
                <p class="text-gray-600 dark:text-gray-300 italic mb-4">"The computer science program at EduSphere gave
                    me the practical skills I needed to land my dream job at a top tech company."</p>
                <h4 class="text-blue-600 font-bold">Sarah Jenkins</h4>
                <small class="text-gray-500">B.Tech, Class of 2023</small>
            </div>
            <div
                class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 p-8 rounded-xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 text-center">
                <p class="text-gray-600 dark:text-gray-300 italic mb-4">"The faculty here are incredibly supportive.
                    They truly care about student success and go the extra mile."</p>
                <h4 class="text-blue-600 font-bold">Michael Chen</h4>
                <small class="text-gray-500">MBA, Class of 2024</small>
            </div>
            <div
                class="bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 dark:border-gray-700/30 p-8 rounded-xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 text-center">
                <p class="text-gray-600 dark:text-gray-300 italic mb-4">"A wonderful campus with great facilities. I've
                    made lifelong friends and learned so much."</p>
                <h4 class="text-blue-600 font-bold">Priya Patel</h4>
                <small class="text-gray-500">B.Sc Physics, Class of 2025</small>
            </div>
        </div>
    </div>
</section>


<!-- Enhanced Call to Action Section -->
<section class="relative py-24 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0">
        <!-- Animated Gradient Mesh -->
        <div class="absolute inset-0 opacity-30">
            <div
                class="absolute top-0 -left-4 w-96 h-96 bg-yellow-300 rounded-full mix-blend-multiply filter blur-3xl animate-blob">
            </div>
            <div
                class="absolute top-0 -right-4 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000">
            </div>
            <div
                class="absolute -bottom-8 left-20 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000">
            </div>
        </div>

        <!-- Geometric Shapes -->
        <div class="absolute top-10 left-10 w-20 h-20 border-2 border-white/20 rounded-lg rotate-12 animate-spin-slow">
        </div>
        <div class="absolute bottom-20 right-20 w-16 h-16 border-2 border-white/20 rounded-full animate-bounce-slow">
        </div>
        <div
            class="absolute top-1/2 right-10 w-12 h-12 bg-white/10 backdrop-blur-sm rounded-lg rotate-45 animate-float">
        </div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-5xl mx-auto">
            <!-- Badge -->
            <div class="text-center mb-6">
                <span
                    class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-md px-5 py-2 rounded-full text-sm font-semibold border border-white/30 shadow-lg animate-fade-in-up">
                    <span class="relative flex h-3 w-3">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    Limited Time Offer - Enroll Today!
                </span>
            </div>

            <!-- Main Heading -->
            <h2 class="text-4xl md:text-6xl font-bold text-center mb-6 animate-fade-in-up delay-200">
                <span class="block bg-gradient-to-r from-white via-yellow-100 to-white bg-clip-text text-transparent">
                    Ready to Transform
                </span>
                <span class="block mt-2">Your Future?</span>
            </h2>

            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-center mb-12 opacity-90 max-w-3xl mx-auto animate-fade-in-up delay-300">
                Join <span class="font-bold text-yellow-200">thousands of students</span> who have already started their
                journey to success.
            </p>

            <!-- Feature Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12 animate-fade-in-up delay-400">
                <div
                    class="group bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6 hover:bg-white/20 transition-all duration-300 hover:scale-105 hover:-translate-y-2">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center mb-4 group-hover:rotate-12 transition-transform duration-300">
                        <i class="fas fa-certificate text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Certified Courses</h3>
                    <p class="text-white/80 text-sm">Industry-recognized certificates upon completion</p>
                </div>

                <div
                    class="group bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6 hover:bg-white/20 transition-all duration-300 hover:scale-105 hover:-translate-y-2">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-green-400 to-teal-500 rounded-xl flex items-center justify-center mb-4 group-hover:rotate-12 transition-transform duration-300">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Expert Mentors</h3>
                    <p class="text-white/80 text-sm">Learn from industry professionals</p>
                </div>

                <div
                    class="group bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6 hover:bg-white/20 transition-all duration-300 hover:scale-105 hover:-translate-y-2">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-purple-400 to-pink-500 rounded-xl flex items-center justify-center mb-4 group-hover:rotate-12 transition-transform duration-300">
                        <i class="fas fa-infinity text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Lifetime Access</h3>
                    <p class="text-white/80 text-sm">Learn at your own pace, anytime</p>
                </div>
            </div>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up delay-500">
                <a href="pages/courses.php"
                    class="group relative inline-flex items-center justify-center gap-3 bg-white text-purple-600 font-bold py-4 px-10 rounded-full shadow-2xl hover:shadow-white/50 transition-all duration-300 hover:scale-110 overflow-hidden">
                    <span
                        class="absolute inset-0 bg-gradient-to-r from-yellow-400 via-orange-500 to-pink-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-full"></span>
                    <span class="relative z-10 flex items-center gap-3 group-hover:text-white transition-colors">
                        <i class="fas fa-graduation-cap text-xl"></i>
                        Browse Courses
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </a>

                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="pages/auth/register.php"
                        class="group inline-flex items-center justify-center gap-3 bg-white/10 backdrop-blur-md border-2 border-white text-white font-bold py-4 px-10 rounded-full hover:bg-white hover:text-purple-600 transition-all duration-300 hover:scale-110 shadow-lg">
                        <i class="fas fa-rocket"></i>
                        Register Now
                        <i class="fas fa-arrow-right"></i>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Trust Badge -->
            <div class="text-center mt-12 animate-fade-in-up delay-600">
                <p class="text-white/80 text-sm mb-3">Trusted by leading institutions</p>
                <div class="flex justify-center items-center gap-6 flex-wrap">
                    <div class="flex items-center gap-2 text-white/70">
                        <i class="fas fa-check-circle text-green-400"></i>
                        <span class="text-sm">100% Secure</span>
                    </div>
                    <div class="flex items-center gap-2 text-white/70">
                        <i class="fas fa-shield-alt text-blue-400"></i>
                        <span class="text-sm">Verified Courses</span>
                    </div>
                    <div class="flex items-center gap-2 text-white/70">
                        <i class="fas fa-award text-yellow-400"></i>
                        <span class="text-sm">Award Winning</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Wave -->
    <div class="absolute bottom-0 left-0 w-full">
        <svg viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
            <path d="M0,50 C320,100 420,0 740,50 C1060,100 1120,0 1440,50 L1440,100 L0,100 Z" fill="white"
                opacity="0.1" />
        </svg>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-16 bg-gray-50 dark:bg-gray-800 transition-colors duration-300">
    <div class="container mx-auto px-4 max-w-3xl text-center">
        <h2 class="text-3xl font-bold mb-4 text-gray-800 dark:text-white">Stay Updated</h2>
        <p class="text-gray-600 dark:text-gray-300 mb-8">Subscribe to our newsletter for the latest courses, events, and
            educational resources.</p>
        <form class="flex flex-col sm:flex-row gap-4 justify-center" onsubmit="handleNewsletter(event)">
            <input type="email" required placeholder="Enter your email"
                class="flex-1 max-w-md px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-full transition shadow-md hover:shadow-lg transform hover:scale-105">
                Subscribe
            </button>
        </form>
    </div>
</section>

<!-- Enhanced Animation Styles -->
<style>
    /* Floating animations for background shapes */
    @keyframes float {

        0%,
        100% {
            transform: translate(0, 0) rotate(0deg);
        }

        33% {
            transform: translate(30px, -30px) rotate(5deg);
        }

        66% {
            transform: translate(-20px, 20px) rotate(-5deg);
        }
    }

    @keyframes float-delayed {

        0%,
        100% {
            transform: translate(0, 0) rotate(0deg);
        }

        33% {
            transform: translate(-40px, 30px) rotate(-8deg);
        }

        66% {
            transform: translate(20px, -20px) rotate(8deg);
        }
    }

    @keyframes float-slow {

        0%,
        100% {
            transform: translate(0, 0) scale(1);
        }

        50% {
            transform: translate(15px, -15px) scale(1.1);
        }
    }

    .animate-float {
        animation: float 20s ease-in-out infinite;
    }

    .animate-float-delayed {
        animation: float-delayed 25s ease-in-out infinite;
    }

    .animate-float-slow {
        animation: float-slow 30s ease-in-out infinite;
    }

    /* Particles */
    .particles-container {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: white;
        border-radius: 50%;
        opacity: 0.6;
        animation: particleFloat 10s ease-in-out infinite;
    }

    .particle:nth-child(1) {
        left: 10%;
        animation-delay: 0s;
    }

    .particle:nth-child(2) {
        left: 20%;
        animation-delay: 1s;
    }

    .particle:nth-child(3) {
        left: 30%;
        animation-delay: 2s;
    }

    .particle:nth-child(4) {
        left: 40%;
        animation-delay: 0.5s;
    }

    .particle:nth-child(5) {
        left: 60%;
        animation-delay: 1.5s;
    }

    .particle:nth-child(6) {
        left: 70%;
        animation-delay: 2.5s;
    }

    .particle:nth-child(7) {
        left: 80%;
        animation-delay: 0.8s;
    }

    .particle:nth-child(8) {
        left: 90%;
        animation-delay: 1.8s;
    }

    @keyframes particleFloat {
        0% {
            transform: translateY(100vh) scale(0);
            opacity: 0;
        }

        10% {
            opacity: 0.6;
        }

        90% {
            opacity: 0.6;
        }

        100% {
            transform: translateY(-100vh) scale(1);
            opacity: 0;
        }
    }

    /* Gradient Animation */
    @keyframes gradient-x {

        0%,
        100% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }
    }

    .animate-gradient-x {
        background-size: 200% 200%;
        animation: gradient-x 3s ease infinite;
    }

    /* Line Drawing Animation */
    @keyframes draw-line {
        from {
            stroke-dasharray: 0 200;
        }

        to {
            stroke-dasharray: 200 200;
        }
    }

    .animate-draw-line {
        stroke-dasharray: 0 200;
        animation: draw-line 2s ease-out forwards;
        animation-delay: 0.5s;
    }

    /* Wave Animation */
    @keyframes wave {
        0% {
            transform: translateX(0);
        }

        50% {
            transform: translateX(-25px);
        }

        100% {
            transform: translateX(0);
        }
    }

    .animate-wave {
        animation: wave 8s linear infinite;
    }

    /* Improved fade-in animations */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in-down {
        animation: fadeInDown 0.8s ease-out;
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.8s ease-out forwards;
        opacity: 0;
    }

    .delay-200 {
        animation-delay: 0.2s;
    }

    .delay-300 {
        animation-delay: 0.3s;
    }

    .delay-500 {
        animation-delay: 0.5s;
    }

    .delay-700 {
        animation-delay: 0.7s;
    }

    /* Blob Animation */
    @keyframes blob {

        0%,
        100% {
            transform: translate(0, 0) scale(1);
        }

        25% {
            transform: translate(20px, -50px) scale(1.1);
        }

        50% {
            transform: translate(-20px, 20px) scale(0.9);
        }

        75% {
            transform: translate(50px, 50px) scale(1.05);
        }
    }

    .animate-blob {
        animation: blob 7s ease-in-out infinite;
    }

    .animation-delay-2000 {
        animation-delay: 2s;
    }

    .animation-delay-4000 {
        animation-delay: 4s;
    }

    /* Slow Spin Animation */
    @keyframes spin-slow {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    .animate-spin-slow {
        animation: spin-slow 20s linear infinite;
    }

    /* Slow Bounce Animation */
    @keyframes bounce-slow {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-20px);
        }
    }

    .animate-bounce-slow {
        animation: bounce-slow 3s ease-in-out infinite;
    }
</style>

<script>
    // Counter Animation
    function animateCounter(element) {
        const target = parseInt(element.getAttribute('data-target'));
        let current = 0;
        const increment = target / 60; // 60 frames for smooth animation
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target.toString().includes('%') ? target + '%' : target;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current);
            }
        }, 30);
    }

    // Trigger counter animation when scrolled into view
    const observerCounter = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && entry.target.textContent === '0') {
                animateCounter(entry.target);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('[data-target]').forEach(counter => {
        observerCounter.observe(counter);
    });

    // Newsletter Form Handler
    function handleNewsletter(e) {
        e.preventDefault();
        const email = e.target.querySelector('input[type="email"]').value;
        alert(`Thank you for subscribing! We'll send updates to ${email}`);
        e.target.reset();
    }
</script>

<?php include 'includes/footer.php'; ?>