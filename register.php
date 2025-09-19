<?php

$page_title = 'Register';
include 'includes/layout.php';
include 'includes/classloader.php';

$message = $_SESSION['message'] ?? '';
$status = $_SESSION['status'] ?? '';
unset($_SESSION['message']);
unset($_SESSION['status']);
?>

<div class="container mx-auto px-4 py-16 max-w-md">
    <div class="bg-white rounded-xl shadow-md p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Create Your Account</h1>

        <?php if ($message): ?>
            <div class="rounded-xl shadow-md p-4 mb-6
            <?php echo $status == '200' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                <p><?php echo htmlspecialchars($message); ?></p>
            </div>
        <?php endif; ?>

        <form action="core/handleforms.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="insertNewUserBtn" value="1">
            <div class="mb-4">
                <label for="role" class="block text-gray-700 font-semibold mb-2">I am a...</label>
                <select id="role" name="role"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors">
                    <option value="client">Client</option>
                    <option value="freelancer">Freelancer</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="username" class="block text-gray-700 font-semibold mb-2">Username</label>
                <input type="text" id="username" name="username"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                    placeholder="your_username">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-semibold mb-2">Email Address</label>
                <input type="email" id="email" name="email"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                    placeholder="yourname@example.com">
            </div>
            <div class="mb-4">
                <label for="contact_number" class="block text-gray-700 font-semibold mb-2">Contact Number</label>
                <input type="text" id="contact_number" name="contact_number"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                    placeholder="+63 9xx xxx xxxx">
            </div>
            <div class="mb-4">
                <label for="display_picture" class="block text-gray-700 font-semibold mb-2">Profile Picture</label>
                <input type="file" id="display_picture" name="display_picture"
                    class="w-full text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
            <div class="mb-4">
                <label for="password" class="block text-gray-700 font-semibold mb-2">Password</label>
                <input type="password" id="password" name="password"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                    placeholder="••••••••">
            </div>
            <div class="mb-6">
                <label for="confirm_password" class="block text-gray-700 font-semibold mb-2">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                    placeholder="••••••••">
            </div>
            <button type="submit"
                class="w-full bg-indigo-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md hover:bg-indigo-700 transition-colors">
                Register
            </button>
        </form>
        <p class="mt-6 text-center text-gray-600">
            Already have an account? <a href="login.php" class="text-indigo-600 hover:underline">Log in here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>

</html>