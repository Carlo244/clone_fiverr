<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'fiverr_administrator'): ?>
    <!-- Navbar for Fiverr Administrator -->
    <nav class="hidden md:flex space-x-6 items-center">
        <a href="../admin/admin_dashboard.php" class="text-gray-700 hover:text-indigo-600 font-medium">Dashboard</a>

        <a href="../admin/manage_categories.php" class="text-gray-700 hover:text-indigo-600 font-medium">Manage
            Categories</a>

        <a href="../admin/manage_subcategories.php" class="text-gray-700 hover:text-indigo-600 font-medium">Manage
            Subcategories</a>

        <a href="../client/browse_proposals.php" class="text-gray-700 hover:text-indigo-600 font-medium">Browse
            Proposals</a>

        <a href="../client/my_offers.php" class="text-gray-700 hover:text-indigo-600 font-medium">My Offers</a>

        <a href="../core/handleforms.php?logoutUserBtn=1"
            class="bg-red-600 text-white font-medium py-2 px-5 rounded-full shadow hover:bg-red-700 transition-colors">
            Logout
        </a>
    </nav>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200 px-4 pb-4 space-y-2">
        <a href="../admin/admin_dashboard.php" class="block text-gray-700 hover:text-indigo-600">Dashboard</a>
        <a href="../admin/manage_categories.php" class="block text-gray-700 hover:text-indigo-600">Manage Categories</a>
        <a href="../admin/manage_subcategories.php" class="block text-gray-700 hover:text-indigo-600">Manage
            Subcategories</a>
        <a href="../client/browse_proposals.php" class="block text-gray-700 hover:text-indigo-600">Browse Proposals</a>
        <a href="../client/my_offers.php" class="block text-gray-700 hover:text-indigo-600">My Offers</a>
        <a href="../core/handleforms.php?action=logout" class="block text-red-600 font-medium">Logout</a>
    </div>
<?php endif; ?>