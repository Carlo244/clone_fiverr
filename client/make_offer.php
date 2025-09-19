<?php
// client/make_offer.php
$page_title = 'Make an Offer';
include '../includes/layout.php';
include '../includes/classloader.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];
$client_id = $_SESSION['user_id'];

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "You need to log in as a client to make an offer.";
    $_SESSION['status'] = 403;
    header("Location: ../auth/login.php");
    exit;
}

$proposal_id = $_GET['proposal_id'] ?? null;
if (!$proposal_id) {
    $_SESSION['message'] = "Proposal not found.";
    $_SESSION['status'] = 404;
    header("Location: browse_proposals.php");
    exit;
}

// Fetch proposal details
$proposal = $proposalObj->getProposals($proposal_id);
if (!$proposal) {
    $_SESSION['message'] = "Proposal not found.";
    $_SESSION['status'] = 404;
    header("Location: browse_proposals.php");
    exit;
}
?>

<div class="container mx-auto px-4 py-12 max-w-3xl">
    <div class="bg-white rounded-xl shadow-md p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Make an Offer</h1>

        <!-- Proposal Summary -->
        <div class="mb-6 border-b pb-4">
            <h2 class="text-xl font-semibold text-indigo-600"><?= htmlspecialchars($proposal['title']); ?></h2>
            <p class="text-sm text-gray-500">by <?= htmlspecialchars($proposal['username']); ?></p>
            <p class="text-sm text-gray-400">
                <?= htmlspecialchars($proposal['category_name']); ?> →
                <?= htmlspecialchars($proposal['subcategory_name']); ?>
            </p>
            <p class="mt-2 text-gray-700"><?= htmlspecialchars(substr($proposal['description'], 0, 120)); ?>...</p>
            <span class="block mt-2 text-green-600 font-bold">Starting at
                $<?= number_format($proposal['price'], 2); ?></span>
        </div>

        <!-- Offer Form -->
        <form action="../core/handleforms.php" method="POST" class="space-y-5">
            <input type="hidden" name="make_offer" value="make_offer">
            <input type="hidden" name="proposal_id" value="<?= $proposal['proposal_id']; ?>">

            <div>
                <label class="block text-gray-700 font-medium mb-2">Your Offer Price ($)</label>
                <input type="number" name="offered_price" step="0.01" min="1" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Offer Details</label>
                <textarea name="offer_details" rows="5" placeholder="Explain your project details..."
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    required></textarea>
            </div>

            <div class="text-right">
                <button type="submit"
                    class="bg-indigo-600 text-white font-semibold py-3 px-8 rounded-lg shadow hover:bg-indigo-700 transition-colors">
                    Submit Offer
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>

</html>