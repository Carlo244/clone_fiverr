<?php
// client/view_proposal.php
$page_title = 'View Proposal';
include '../includes/layout.php';
include '../includes/classloader.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];
$client_id = $_SESSION['user_id'];

// Get proposal id
$proposal_id = $_GET['id'] ?? null;
if (!$proposal_id) {
    $_SESSION['message'] = "Proposal not found.";
    $_SESSION['status'] = "400";
    header("Location: browse_proposals.php");
    exit;
}

// Fetch proposal details
$proposal = $proposalObj->getProposals($proposal_id);

if (!$proposal) {
    $_SESSION['message'] = "Proposal not found.";
    $_SESSION['status'] = "400";
    header("Location: browse_proposals.php");
    exit;
}
?>

<div class="container mx-auto px-4 py-12 max-w-4xl">
    <div class="bg-white rounded-xl shadow-md p-8">
        <div class="flex flex-col md:flex-row items-start gap-6">
            <!-- Image -->
            <div class="flex-shrink-0 w-full md:w-1/3">
                <img src="<?= !empty($proposal['image_url']) ? '../' . $proposal['image_url'] : 'https://via.placeholder.com/400'; ?>"
                    alt="Proposal Image" class="w-full h-64 object-cover rounded-lg shadow">
            </div>

            <!-- Proposal Info -->
            <div class="flex-1">
                <h1 class="text-3xl font-bold text-indigo-600 mb-2">
                    <?= htmlspecialchars($proposal['title']); ?>
                </h1>
                <p class="text-sm text-gray-500 mb-1">
                    Posted by <span class="font-semibold"><?= htmlspecialchars($proposal['username']); ?></span>
                </p>
                <p class="text-xs text-gray-400 mb-4">
                    <?= htmlspecialchars($proposal['category_name']); ?> →
                    <?= htmlspecialchars($proposal['subcategory_name']); ?>
                </p>

                <p class="text-gray-700 leading-relaxed mb-6">
                    <?= nl2br(htmlspecialchars($proposal['description'])); ?>
                </p>

                <div class="text-right">
                    <span class="text-2xl font-bold text-green-600">
                        $<?= number_format($proposal['price'], 2); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="mt-8 text-center">
            <a href="make_offer.php?proposal_id=<?= $proposal['proposal_id']; ?>"
                class="inline-block bg-indigo-600 text-white font-semibold py-3 px-8 rounded-lg shadow hover:bg-indigo-700 transition-colors">
                Make an Offer
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>

</html>