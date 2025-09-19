<?php
// client_manage_offer.php
$page_title = 'Manage Offer';
include '../includes/layout.php';
include '../includes/classloader.php';

// Ensure only clients can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header("Location: ../login.php");
    exit;
}

$client_id = $_SESSION['user_id'];

// Validate offer_id
if (!isset($_GET['offer_id'])) {
    header("Location: client_dashboard.php");
    exit;
}

$offer_id = (int) $_GET['offer_id'];
$offersClass = new Offer();
$offer = $offersClass->getOfferById($offer_id, $client_id);

if (!$offer) {
    $_SESSION['message'] = "Offer not found or you don’t have permission.";
    $_SESSION['status'] = 400;
    header("Location: client_dashboard.php");
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_offer'])) {
        $offer_details = trim($_POST['offer_details']);
        $offered_price = $_POST['offered_price'];

        $update = $offersClass->updateOffer($offer_id, $client_id, $offer_details, $offered_price);
        $_SESSION['message'] = $update['message'];
        $_SESSION['status'] = $update['success'] ? 200 : 400;
        header("Location: client_dashboard.php");
        exit;
    }

    if (isset($_POST['delete_offer'])) {
        $delete = $offersClass->deleteOffer($offer_id, $client_id);
        $_SESSION['message'] = $delete['message'];
        $_SESSION['status'] = $delete['success'] ? 200 : 400;
        header("Location: client_dashboard.php");
        exit;
    }
}
?>

<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Manage Offer</h1>

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-indigo-600">
                <?= htmlspecialchars($offer['proposal_title']); ?>
            </h2>
            <p class="text-gray-500 text-sm">
                Offered to: <?= htmlspecialchars($offer['freelancer_name']); ?> |
                On <?= date("F d, Y", strtotime($offer['offer_date'])); ?>
            </p>
        </div>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Offer Details</label>
                <textarea name="offer_details" rows="4"
                    class="w-full border rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    required><?= htmlspecialchars($offer['offer_details']); ?></textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Offered Price ($)</label>
                <input type="number" name="offered_price" step="0.01" min="1"
                    value="<?= htmlspecialchars($offer['offered_price']); ?>"
                    class="w-full border rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    required>
            </div>

            <div class="flex justify-between items-center mt-6">
                <button type="submit" name="update_offer"
                    class="bg-blue-500 text-white font-semibold py-2 px-6 rounded-lg shadow-md hover:bg-blue-600 transition-colors">
                    Update Offer
                </button>
                <button type="submit" name="delete_offer"
                    class="bg-red-500 text-white font-semibold py-2 px-6 rounded-lg shadow-md hover:bg-red-600 transition-colors"
                    onclick="return confirm('Are you sure you want to delete this offer?');">
                    Delete Offer
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>

</html>