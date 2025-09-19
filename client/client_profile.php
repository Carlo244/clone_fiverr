<?php
// client_profile.php
$page_title = 'My Profile';
include '../includes/layout.php';
include '../includes/classloader.php';

// Ensure only clients can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header("Location: ../login.php");
    exit;
}

$client_id = $_SESSION['user_id'];
$userObj = new User();

// Fetch client info
$client = $userObj->getUsers($client_id);

if (!$client) {
    $_SESSION['message'] = "Profile not found.";
    $_SESSION['status'] = 400;
    header("Location: client_dashboard.php");
    exit;
}

// Session messages
$message = $_SESSION['message'] ?? '';
$status = $_SESSION['status'] ?? '';
unset($_SESSION['message'], $_SESSION['status']);
?>

<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">My Profile</h1>

        <?php if ($message): ?>
            <div class="rounded-xl shadow-md p-4 mb-6
            <?php echo $status == 200 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                <p><?php echo htmlspecialchars($message); ?></p>
            </div>
        <?php endif; ?>

        <form action="../core/handleforms.php" method="POST" class="space-y-4">
            <input type="hidden" name="user_id" value="<?= htmlspecialchars($client['user_id']); ?>">

            <div>
                <label class="block text-gray-700 font-medium mb-2">Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($client['username']); ?>"
                    class="w-full border rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($client['email']); ?>"
                    class="w-full border rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    required>
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Contact Number</label>
                <input type="text" name="contact_number"
                    value="<?= htmlspecialchars($client['contact_number'] ?? ''); ?>"
                    class="w-full border rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Password (leave blank to keep current)</label>
                <input type="password" name="password"
                    class="w-full border rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            <div class="flex justify-end mt-6">
                <button type="submit" name="update_profile"
                    class="bg-blue-500 text-white font-semibold py-2 px-6 rounded-lg shadow-md hover:bg-blue-600 transition-colors">
                    Update Profile
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>

</html>