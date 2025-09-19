<?php
// freelancer_manage_offer.php
$page_title = 'Manage Offer';
include '../includes/layout.php';
include '../includes/classloader.php';

// Ensure only freelancers can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../login.php");
    exit;
}

$freelancer_id = $_SESSION['user_id'];

// Validate offer_id
if (!isset($_GET['offer_id'])) {
    header("Location: offers_received.php");
    exit;
}

$offer_id = (int) $_GET['offer_id'];
$offerObj = new Offer();

// Fetch the offer ensuring it belongs to a proposal of this freelancer
$offer = $offerObj->getOfferForFreelancer($offer_id, $freelancer_id);

if (!$offer) {
    $_SESSION['message'] = "Offer not found or you don’t have permission.";
    $_SESSION['status'] = 400;
    header("Location: offers_received.php");
    exit;
}

// Session messages
$message = $_SESSION['message'] ?? '';
$status = $_SESSION['status'] ?? '';
unset($_SESSION['message'], $_SESSION['status']);
?>

<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Manage Offer</h1>

        <?php if ($message): ?>
            <div class="rounded-xl shadow-md p-4 mb-6
                <?= $status == 200 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                <p><?= htmlspecialchars($message); ?></p>
            </div>
        <?php endif; ?>

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-indigo-600">
                <?= htmlspecialchars($offer['proposal_title']); ?>
            </h2>
            <p class="text-gray-500 text-sm">
                Offered by: <?= htmlspecialchars($offer['client_name']); ?> |
                On <?= date("F d, Y", strtotime($offer['offer_date'])); ?>
            </p>
            <p class="mt-2 text-gray-700 text-sm"><?= htmlspecialchars($offer['offer_details']); ?></p>
            <p class="mt-2 text-gray-800 font-semibold">
                Offered Price: $<?= number_format($offer['offered_price'], 2); ?>
            </p>
        </div>

        <form action="../core/handleforms.php" method="POST" class="space-y-4">
            <input type="hidden" name="offer_id" value="<?= $offer['offer_id']; ?>">

            <div class="flex space-x-4">
                <button type="submit" name="accept_offer"
                    class="bg-green-500 text-white font-semibold py-2 px-6 rounded-lg shadow-md hover:bg-green-600 transition-colors">
                    Accept Offer
                </button>

                <button type="submit" name="reject_offer"
                    class="bg-red-500 text-white font-semibold py-2 px-6 rounded-lg shadow-md hover:bg-red-600 transition-colors"
                    onclick="return confirm('Are you sure you want to reject this offer?');">
                    Reject Offer
                </button>

                <a href="offers_received.php"
                    class="bg-gray-500 text-white font-semibold py-2 px-6 rounded-lg shadow-md hover:bg-gray-600 transition-colors">
                    Back
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>

</html>