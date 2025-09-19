<?php
// login.php
// A simple login page with a form.
$page_title = 'Log In';
include 'includes/layout.php';
?>

<div class="container mx-auto px-4 py-16 max-w-md">
    <div class="bg-white rounded-xl shadow-md p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Log In</h1>
        <form action="core/handleforms.php" method="POST">
            <input type="hidden" name="loginUserBtn" value="1">
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-semibold mb-2">Email Address</label>
                <input type="email" id="email" name="email"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                    placeholder="yourname@example.com">
            </div>
            <div class="mb-6">
                <label for="password" class="block text-gray-700 font-semibold mb-2">Password</label>
                <input type="password" id="password" name="password"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                    placeholder="••••••••">
            </div>
            <button type="submit"
                class="w-full bg-indigo-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md hover:bg-indigo-700 transition-colors">
                Log In
            </button>
        </form>
        <p class="mt-6 text-center text-gray-600">
            Don't have an account? <a href="register.php" class="text-indigo-600 hover:underline">Register here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>

</html>