<?php
// admin_dashboard.php
$page_title = 'Administrator Dashboard';
include '../includes/layout.php';
include '../includes/classloader.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'fiverr_administrator') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];
$adminId = $_SESSION['user_id'];

$message = $_SESSION['message'] ?? '';
$status = $_SESSION['status'] ?? '';
unset($_SESSION['message']);
unset($_SESSION['status']);

$rawCategories = $categories->getCategoriesWithSubcategories();
$allCategories = [];

// Group them
foreach ($rawCategories as $row) {
    $catId = $row['category_id'];

    if (!isset($allCategories[$catId])) {
        $allCategories[$catId] = [
            'category_id' => $catId,
            'category_name' => $row['category_name'],
            'subcategories' => []
        ];
    }

    if (!empty($row['subcategory_id'])) {
        $allCategories[$catId]['subcategories'][] = [
            'subcategory_id' => $row['subcategory_id'],
            'subcategory_name' => $row['subcategory_name']
        ];
    }
}

// reset keys for foreach loop
$allCategories = array_values($allCategories);
?>



<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Welcome, Admin <?php echo htmlspecialchars($username); ?>!</h1>
    </div>

    <?php if ($message): ?>
        <div class="rounded-xl shadow-md p-4 mb-6
        <?php echo $status == '200' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
            <p><?php echo htmlspecialchars($message); ?></p>
        </div>
    <?php endif; ?>

    <!-- Category Management -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Manage Categories</h2>

        <!-- Add Category -->
        <form method="POST" action="../core/handleforms.php" class="flex space-x-4 mb-6">
            <input type="hidden" name="add_category" value="add_category">
            <input type="text" name="category_name" placeholder="New Category Name" required
                class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
            <button type="submit"
                class="bg-indigo-600 text-white px-6 py-2 rounded-lg shadow hover:bg-indigo-700 transition">
                + Add Category
            </button>
        </form>

        <!-- Add Subcategory -->
        <form method="POST" action="../core/handleforms.php" class="flex space-x-4 mb-6">
            <input type="hidden" name="add_subcategory" value="add_subcategory">
            <select name="category_id" required
                class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                <option value="">Select Category</option>
                <?php foreach ($allCategories as $cat): ?>
                    <option value="<?php echo $cat['category_id']; ?>">
                        <?php echo htmlspecialchars($cat['category_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="subcategory_name" placeholder="New Subcategory Name" required
                class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
            <button type="submit"
                class="bg-green-600 text-white px-6 py-2 rounded-lg shadow hover:bg-green-700 transition">
                + Add Subcategory
            </button>
        </form>

        <!-- Display Categories & Subcategories -->
        <div>
            <?php if (!empty($allCategories)): ?>
                <ul class="space-y-4">
                    <?php foreach ($allCategories as $cat): ?>
                        <li class="border-b pb-2">
                            <h3 class="text-lg font-semibold text-indigo-600">
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </h3>
                            <?php if (!empty($cat['subcategories'])): ?>
                                <ul class="ml-6 list-disc text-gray-600">
                                    <?php foreach ($cat['subcategories'] as $sub): ?>
                                        <li><?php echo htmlspecialchars($sub['subcategory_name']); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p class="ml-6 text-gray-500 text-sm">No subcategories yet.</p>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-gray-500">No categories created yet.</p>
            <?php endif; ?>
        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
</body>

</html>