<?php
// freelancer/offers_received.php
$page_title = 'Offers Received';
include '../includes/layout.php';
include '../includes/classloader.php';

// Ensure only freelancers can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../login.php");
    exit;
}

$freelancer_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Session messages
$message = $_SESSION['message'] ?? '';
$status = $_SESSION['status'] ?? '';
unset($_SESSION['message'], $_SESSION['status']);

// Initialize Offer class
$offerObj = new Offer();

// Fetch all offers received for freelancer's proposals
$offers = $offerObj->getOffersReceivedByFreelancer($freelancer_id);
?>

<div class="container mx-auto px-4 py-8">
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Hello, <?= htmlspecialchars($username); ?>!</h1>
        <a href="freelancer_dashboard.php"
            class="bg-green-500 text-white font-semibold py-2 px-6 rounded-full shadow-md hover:bg-green-600 transition-colors">
            Dashboard
        </a>
    </div>

    <?php if ($message): ?>
        <div class="rounded-xl shadow-md p-4 mb-6
            <?= $status == 200 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
            <p><?= htmlspecialchars($message); ?></p>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Offers Received</h2>

        <?php if (empty($offers)): ?>
            <p class="text-gray-500">You haven’t received any offers yet. Promote your proposals to get offers!</p>
        <?php else: ?>
            <?php foreach ($offers as $offer): ?>
                <div class="border-b border-gray-200 py-4 last:border-b-0">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-indigo-600">
                                <?= htmlspecialchars($offer['proposal_title']); ?>
                            </h3>
                            <p class="text-gray-500 text-sm mt-1">
                                Offered by: <?= htmlspecialchars($offer['client_name']); ?> |
                                On <?= date("F d, Y", strtotime($offer['offer_date'])); ?>
                            </p>
                            <p class="mt-2 text-gray-700 text-sm"><?= htmlspecialchars($offer['offer_details']); ?></p>
                        </div>
                        <div class="text-right">
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                $<?= number_format($offer['offered_price'], 2); ?>
                            </span>
                            <a href="freelancer_manage_offer.php?offer_id=<?= $offer['offer_id']; ?>"
                                class="ml-4 text-sm text-indigo-500 hover:underline">Manage</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>

</html>