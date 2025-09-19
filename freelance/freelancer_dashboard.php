<?php
$page_title = 'Freelancer Dashboard';
include '../includes/layout.php';
include '../includes/classloader.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];
$freelancer_id = $_SESSION['user_id'];

// Fetch proposals from DB
$proposalsObj = new Proposal();
$myProposals = $proposalsObj->getByFreelancer($freelancer_id);

$message = $_SESSION['message'] ?? '';
$status = $_SESSION['status'] ?? '';
unset($_SESSION['message']);
unset($_SESSION['status']);
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Hello, <?php echo htmlspecialchars($username); ?>!</h1>
        <a href="freelancer_post_job.php"
            class="bg-green-500 text-white font-semibold py-2 px-6 rounded-full shadow-md hover:bg-green-600 transition-colors">
            Post a New Service
        </a>
    </div>

    <?php if ($message): ?>
        <div class="rounded-xl shadow-md p-4 mb-6
        <?php echo $status == '200' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
            <p><?php echo htmlspecialchars($message); ?></p>
        </div>
    <?php endif; ?>

    <!-- Proposal Summary Section -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">My Services</h2>
        <?php if (!empty($myProposals)): ?>
            <?php foreach ($myProposals as $proposal): ?>
                <div class="border-b border-gray-200 py-4 last:border-b-0">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-indigo-600">
                                <?php echo htmlspecialchars($proposal['title']); ?>
                            </h3>
                            <p class="text-gray-500 text-sm mt-1">
                                <?php echo htmlspecialchars($proposal['category_name']); ?> /
                                <?php echo htmlspecialchars($proposal['subcategory_name']); ?>
                                • Posted on <?php echo date('F d, Y', strtotime($proposal['created_at'])); ?>
                            </p>
                        </div>
                        <div>
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                <?php echo $proposal['offer_count']; ?> Offers
                            </span>
                            <a href="freelancer_manage_job.php?id=<?php echo $proposal['proposal_id']; ?>"
                                class="ml-4 text-sm text-indigo-500 hover:underline">
                                Manage
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-10">
                <p class="text-gray-500 text-lg">🚀 No proposals yet.
                    Start by posting your first service!</p>
                <a href="freelancer_post_job.php"
                    class="inline-block mt-4 bg-indigo-600 text-white font-medium py-2 px-6 rounded-full shadow hover:bg-indigo-700 transition-colors">
                    + Post a New Service
                </a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include '../includes/footer.php'; ?>