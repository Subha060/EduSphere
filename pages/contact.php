<?php include '../includes/header.php'; ?>
<?php require_once '../config/db.php'; ?>

<?php
$msg = "";
$msg_type = "";

// Handle AJAX Request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');

    // Verify CSRF
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF Token.']);
        exit;
    }

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $message])) {
                echo json_encode(['status' => 'success', 'message' => 'Thank you! Your message has been sent.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to send message. Please try again.']);
            }
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Please fill all fields.']);
    }
    exit; // Stop further execution for AJAX
}
?>

<div class="container mx-auto px-4 py-16 min-h-screen">
    <h1 class="text-4xl font-bold text-center mb-4 text-gray-800 dark:text-white">Contact Us</h1>
    <p class="text-center mb-12 text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Have questions? We'd love to hear
        from you. Fill out the form below and we'll get back to you as soon as possible.</p>

    <div class="max-w-xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 transition-colors duration-300">
        <div id="alert-container"></div>

        <form id="contact-form" method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Your Name</label>
                <input type="text" name="name" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address</label>
                <input type="email" name="email" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Message</label>
                <textarea name="message" rows="5" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition"></textarea>
            </div>

            <button type="submit" id="submit-btn"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-md flex items-center justify-center">
                <span>Send Message</span>
                <i class="fas fa-paper-plane ml-2"></i>
            </button>
        </form>
    </div>
</div>

<script>
    document.getElementById('contact-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const form = this;
        const btn = document.getElementById('submit-btn');
        const alertContainer = document.getElementById('alert-container');
        const originalBtnContent = btn.innerHTML;

        // Loading State
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

        const formData = new FormData(form);

        fetch('contact.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                let alertClass = data.status === 'success'
                    ? 'bg-green-100 text-green-700 border-green-400'
                    : 'bg-red-100 text-red-700 border-red-400';

                alertContainer.innerHTML = `
            <div class="mb-6 px-4 py-3 rounded border ${alertClass}" role="alert">
                <span class="block sm:inline">${data.message}</span>
            </div>
        `;

                if (data.status === 'success') {
                    form.reset();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alertContainer.innerHTML = `
            <div class="mb-6 px-4 py-3 rounded border bg-red-100 text-red-700 border-red-400" role="alert">
                <span class="block sm:inline">An unexpected error occurred.</span>
            </div>
        `;
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalBtnContent;
            });
    });
</script>

<?php include '../includes/footer.php'; ?>