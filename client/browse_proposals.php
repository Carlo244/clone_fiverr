<?php
// client/browse_proposals.php
$page_title = 'Browse Proposal';
include '../includes/layout.php';
include '../includes/classloader.php';

// Initialize Proposal object
$proposalObj = new Proposal();

// Fetch all proposals
$proposals = $proposalObj->getProposals();


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header("Location: ../login.php");
    exit;
}

$categoryId = $_GET['category'] ?? null;
$subcategoryId = $_GET['subcategory'] ?? null;

$proposalObj = new Proposal();

if ($subcategoryId) {
    $proposals = $proposalObj->getProposalsBySubcategory($subcategoryId);
} elseif ($categoryId) {
    $proposals = $proposalObj->getProposalsByCategory($categoryId);
}

$username = $_SESSION['username'];
$client_id = $_SESSION['user_id'];
?>

<div class="container mx-auto px-4 py-8">
    <div class="mb-6 text-center">
        <h1 class="text-3xl font-bold text-gray-800">Browse Proposal</h1>
        <p class="text-gray-500 mt-2">Find the perfect service to get your project done.</p>
    </div>

    <!-- Service Listings -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if (!empty($proposals)): ?>
            <?php foreach ($proposals as $proposal): ?>
                <a href="view_proposal.php?id=<?= $proposal['proposal_id']; ?>"
                    class="block bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">

                    <div class="flex items-center mb-4">
                        <img src="<?= !empty($proposal['image_url']) ? '../' . $proposal['image_url'] : 'https://via.placeholder.com/80'; ?>"
                            alt="Service Image" class="w-20 h-20 object-cover rounded-lg mr-4">
                        <div>
                            <h3 class="text-xl font-bold text-indigo-600">
                                <?= htmlspecialchars($proposal['title']); ?>
                            </h3>
                            <p class="text-sm text-gray-500">
                                Posted by <?= htmlspecialchars($proposal['username']); ?>
                            </p>
                            <p class="text-xs text-gray-400">
                                <?= htmlspecialchars($proposal['category_name']); ?> →
                                <?= htmlspecialchars($proposal['subcategory_name']); ?>
                            </p>
                        </div>
                    </div>

                    <p class="text-gray-600 text-sm line-clamp-3">
                        <?= htmlspecialchars(substr($proposal['description'], 0, 100)); ?>...
                    </p>

                    <div class="mt-4 text-right">
                        <span class="text-lg font-bold text-green-600">
                            Starting from $<?= number_format($proposal['price'], 2); ?>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-gray-500 col-span-3">No services found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>

</html>