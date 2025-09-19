<?php
// layout.php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'FreelanceFlow'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a class="text-2xl font-bold text-indigo-600 hover:text-indigo-700 transition-colors">
                FreelanceFlow
            </a>

            <!-- Conditional Navbar -->
            <?php
            session_start();
            if (isset($_SESSION['role'])) {
                if ($_SESSION['role'] === 'client') {
                    include 'navbar_client.php';
                } elseif ($_SESSION['role'] === 'freelancer') {
                    include 'navbar_freelancer.php';
                } elseif ($_SESSION['role'] === 'fiverr_administrator') {
                    include 'navbar_admin.php';
                }
            }
            ?>

            <!-- Mobile Menu Button -->
            <button id="menu-btn" class="md:hidden text-gray-600 hover:text-indigo-600 focus:outline-none">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
    </header>

    <!-- Main content -->
    <main class="min-h-screen">