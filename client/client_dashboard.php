<?php
// client_dashboard.php
$page_title = 'Client Dashboard';
include '../includes/layout.php';
include '../includes/classloader.php';


// Ensure only clients can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];
$client_id = $_SESSION['user_id'];

// Session messages
$message = $_SESSION['message'] ?? '';
$status = $_SESSION['status'] ?? '';
unset($_SESSION['message'], $_SESSION['status']);

$offersClass = new Offer();
$offers = $offersClass->getOffersByClient($client_id);
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Hello, <?php echo htmlspecialchars($username); ?>!</h1>
        <a href="client_browse_proposals.php"
            class="bg-green-500 text-white font-semibold py-2 px-6 rounded-full shadow-md hover:bg-green-600 transition-colors">
            Browse Proposals
        </a>
    </div>

    <?php if ($message): ?>
        <div class="rounded-xl shadow-md p-4 mb-6
        <?php echo $status == '200' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
            <p><?php echo htmlspecialchars($message); ?></p>
        </div>
    <?php endif; ?>

    <!-- My Offers Section -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">My Offers</h2>

        <?php if (empty($offers)): ?>
            <p class="text-gray-500">You haven’t sent any offers yet. Start by browsing proposals.</p>
        <?php else: ?>
            <?php foreach ($offers as $offer): ?>
                <div class="border-b border-gray-200 py-4 last:border-b-0">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-indigo-600">
                                <?php echo htmlspecialchars($offer['proposal_title']); ?>
                            </h3>
                            <p class="text-gray-500 text-sm mt-1">
                                Offered to: <?php echo htmlspecialchars($offer['freelancer_name']); ?> |
                                On <?php echo date("F d, Y", strtotime($offer['offer_date'])); ?>
                            </p>
                            <p class="mt-2 text-gray-700 text-sm"><?php echo htmlspecialchars($offer['offer_details']); ?></p>
                        </div>
                        <div class="text-right">
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                $<?php echo number_format($offer['offered_price'], 2); ?>
                            </span>
                            <a href="client_manage_offer.php?offer_id=<?php echo $offer['offer_id']; ?>"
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