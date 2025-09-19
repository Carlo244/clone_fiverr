<?php
$page_title = 'Post a New Job';
include '../includes/layout.php';
include '../includes/classloader.php';

// Load categories with subcategories from DB
$allCategories = $categories->getCategoriesWithSubcategories();

// Restructure data into grouped array for easy display
$categoriesGrouped = [];
if (!empty($allCategories)) {
    foreach ($allCategories as $row) {
        $catId = $row['category_id'];
        if (!isset($categoriesGrouped[$catId])) {
            $categoriesGrouped[$catId] = [
                'category_id' => $catId,
                'category_name' => $row['category_name'],
                'subcategories' => []
            ];
        }
        if (!empty($row['subcategory_id'])) {
            $categoriesGrouped[$catId]['subcategories'][] = [
                'subcategory_id' => $row['subcategory_id'],
                'subcategory_name' => $row['subcategory_name']
            ];
        }
    }
}
?>

<div class="container mx-auto px-4 py-16 max-w-2xl">
    <div class="bg-white rounded-xl shadow-md p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Post a New Job</h1>
        <form action="../core/handleforms.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="insertProposalBtn" value="1">

            <!-- Title -->
            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-semibold mb-2">Job Title</label>
                <input type="text" id="title" name="title"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                    placeholder="e.g., UI/UX Designer for a Mobile App" required>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-semibold mb-2">Job Description</label>
                <textarea id="description" name="description" rows="6"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                    placeholder="Provide a detailed description of the job..." required></textarea>
            </div>

            <!-- Category and Subcategory -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="category_id" class="block text-gray-700 font-semibold mb-2">Category</label>
                    <select id="category_id" name="category_id"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                        required>
                        <option value="">Select a Category</option>
                        <?php foreach ($categoriesGrouped as $cat): ?>
                            <option value="<?php echo $cat['category_id']; ?>">
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="subcategory_id" class="block text-gray-700 font-semibold mb-2">Subcategory</label>
                    <select id="subcategory_id" name="subcategory_id"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                        required>
                        <option value="">Select a Subcategory</option>
                        <!-- We'll load subcategories via JS when category changes -->
                    </select>
                </div>
            </div>

            <!-- Price and Image -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="price" class="block text-gray-700 font-semibold mb-2">Budget ($)</label>
                    <input type="number" step="0.01" id="price" name="price"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                        placeholder="e.g., 500.00" required>
                </div>
                <div>
                    <label for="image_url" class="block text-gray-700 font-semibold mb-2">Project Image
                        (Optional)</label>
                    <input type="file" id="image_url" name="image_url"
                        class="w-full text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md hover:bg-indigo-700 transition-colors">
                Post Job
            </button>
        </form>
    </div>
</div>

<script>
    // Load subcategories dynamically based on category selection
    const categories = <?php echo json_encode($categoriesGrouped); ?>;
    document.getElementById('category_id').addEventListener('change', function () {
        const catId = this.value;
        const subSelect = document.getElementById('subcategory_id');
        subSelect.innerHTML = '<option value="">Select a Subcategory</option>';
        if (categories[catId] && categories[catId].subcategories.length > 0) {
            categories[catId].subcategories.forEach(sub => {
                let opt = document.createElement('option');
                opt.value = sub.subcategory_id;
                opt.textContent = sub.subcategory_name;
                subSelect.appendChild(opt);
            });
        }
    });
</script>

<?php include '../includes/footer.php'; ?>
</body>

</html>