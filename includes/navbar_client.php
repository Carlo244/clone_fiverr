<?php
// navbar_client.php
include_once __DIR__ . '/../includes/classloader.php';

$catObj = new Categories();
$categories = $catObj->getAllWithSubcategories();
?>

<nav class="hidden md:flex space-x-6 items-center">
    <!-- Categories Dropdown -->
    <div class="relative group">
        <button class="text-gray-600 hover:text-indigo-600 transition-colors font-medium">
            Categories
        </button>
        <div
            class="absolute left-0 mt-2 w-56 bg-white border rounded-lg shadow-lg opacity-0 group-hover:opacity-100 invisible group-hover:visible transition-all duration-200 z-50">
            <?php foreach ($categories as $cat): ?>
                <div class="relative group/sub">
                    <a href="browse_proposals.php?category=<?= $cat['id'] ?>"
                        class="block px-4 py-2 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 font-semibold">
                        <?= htmlspecialchars($cat['name']) ?>
                    </a>
                    <?php if (!empty($cat['subcategories'])): ?>
                        <!-- Subcategories Dropdown -->
                        <div
                            class="absolute left-full top-0 mt-0 w-56 bg-white border rounded-lg shadow-lg opacity-0 group-hover/sub:opacity-100 invisible group-hover/sub:visible transition-all duration-200 z-50">
                            <?php foreach ($cat['subcategories'] as $sub): ?>
                                <a href="browse_proposals.php?subcategory=<?= $sub['id'] ?>"
                                    class="block px-4 py-2 text-gray-600 hover:bg-indigo-50 hover:text-indigo-600">
                                    <?= htmlspecialchars($sub['name']) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <a href="client_dashboard.php" class="text-gray-600 hover:text-indigo-600 transition-colors">
        Dashboard
    </a>
    <a href="browse_proposals.php" class="text-gray-600 hover:text-indigo-600 transition-colors">
        Browse Proposals
    </a>
    <a href="client_profile.php" class="text-gray-600 hover:text-indigo-600 transition-colors">
        Profile
    </a>
    <a href="../core/handleforms.php?logoutUserBtn=1"
        class="bg-red-600 text-white font-medium py-2 px-5 rounded-full shadow hover:bg-red-700 transition-colors">
        Logout
    </a>
</nav>