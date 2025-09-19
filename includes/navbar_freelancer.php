<?php
// navbar_freelancer.php
?>
<nav class="hidden md:flex space-x-6 items-center">
    <a href="freelancer_dashboard.php" class="text-gray-600 hover:text-indigo-600 transition-colors">
        Dashboard
    </a>
    <a href="create_proposal.php" class="text-gray-600 hover:text-indigo-600 transition-colors">
        Create Proposal
    </a>
    <a href="offers_received.php" class="text-gray-600 hover:text-indigo-600 transition-colors">
        Offers Received
        <a href="../core/handleforms.php?logoutUserBtn=1"
            class="bg-red-600 text-white font-medium py-2 px-5 rounded-full shadow hover:bg-red-700 transition-colors">
            Logout
        </a>
</nav>