<?php
session_start();
require_once '../includes/classloader.php';


// ================= USER REGISTRATION =================
if (isset($_POST['insertNewUserBtn'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $contact_number = htmlspecialchars(trim($_POST['contact_number']));
    $role = $_POST['role'] ?? 'client'; // fallback
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Handle file upload for profile picture
    $display_picture = null;
    if (!empty($_FILES['display_picture']['name'])) {
        $targetDir = __DIR__ . "/../uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES['display_picture']['name']);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['display_picture']['tmp_name'], $targetFile)) {
            $display_picture = "uploads/" . $fileName; // relative path for DB
        }
    }

    // Validation
    if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password === $confirm_password) {
            if (!$userObj->usernameExists($username) && !$userObj->emailExists($email)) {
                // Hash password
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                // Register (make sure your User class accepts these params!)
                if ($userObj->registerUser($username, $email, $hashedPassword, $contact_number, $role, $display_picture)) {
                    $_SESSION['message'] = "Account created successfully! Please log in.";
                    $_SESSION['status'] = '200';
                    header("Location: ../login.php");
                    exit;
                } else {
                    $_SESSION['message'] = "An error occurred while creating your account!";
                    $_SESSION['status'] = '400';
                }
            } else {
                $_SESSION['message'] = "Username or email is already taken.";
                $_SESSION['status'] = '400';
            }
        } else {
            $_SESSION['message'] = "Passwords do not match!";
            $_SESSION['status'] = '400';
        }
    } else {
        $_SESSION['message'] = "Please fill in all required fields.";
        $_SESSION['status'] = '400';
    }

    header("Location: ../register.php");
    exit;
}



if (isset($_POST['loginUserBtn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        if ($userObj->loginUser($email, $password)) {
            // Start session (already handled in loginUser, but just in case)
            session_start();

            // Role-based redirect
            if ($_SESSION['role'] === 'client') {
                header("Location: ../client/client_dashboard.php");
            } elseif ($_SESSION['role'] === 'freelancer') {
                header("Location: ../freelance/freelancer_dashboard.php");
            } elseif ($_SESSION['role'] === 'fiverr_administrator') {
                header("Location: ../admin/admin_dashboard.php");
            } else {
                // fallback if role not set correctly
                header("Location: ../index.php");
            }
            exit;

        } else {
            $_SESSION['message'] = "Username/password invalid";
            $_SESSION['status'] = "400";
            header("Location: ../login.php");
            exit;
        }
    } else {
        $_SESSION['message'] = "Please make sure there are no empty input fields";
        $_SESSION['status'] = '400';
        header("Location: ../login.php");
        exit;
    }
}


// ================= USER LOGOUT =================
if (isset($_GET['logoutUserBtn'])) {
    $userObj->logout();
    header("Location: ../index.php");
    exit;
}

// ================= USER UPDATE PROFILE =================
if (isset($_POST['update_profile'])) {
    $user_id = (int) $_POST['user_id'];
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $contact_number = trim($_POST['contact_number']);
    $password = trim($_POST['password']); // optional

    $userObj = new User();
    $response = $userObj->updateProfile($user_id, null, $username, $email, $contact_number, $password);

    $_SESSION['message'] = $response['message'];
    $_SESSION['status'] = $response['success'] ? 200 : 400;

    header("Location: ../client/client_profile.php");
    exit;
}

// ================= CREATE OFFER =================
if (isset($_POST['insertProposalBtn'])) {
    $freelancer_id = $_SESSION['user_id'] ?? null; // <-- map session user to freelancer_id
    if (!$freelancer_id) {
        $_SESSION['message'] = "You must be logged in to post a job.";
        $_SESSION['status'] = "400";
        header("Location: ../pages/login.php");
        exit;
    }

    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $category_id = $_POST['category_id'] ?? null;
    $subcategory_id = $_POST['subcategory_id'] ?? null;
    $price = $_POST['price'] ?? 0;

    // Handle image upload (optional)
    $imagePath = null;
    if (!empty($_FILES['image_url']['name'])) {
        $targetDir = __DIR__ . "/../uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES['image_url']['name']);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['image_url']['tmp_name'], $targetFile)) {
            $imagePath = "uploads/" . $fileName; // relative path for DB
        }
    }

    // Save to DB
    $response = $proposalObj->createProposal(
        $freelancer_id,
        $title,
        $description,
        $category_id,
        $subcategory_id,
        $price,
        $imagePath
    );

    $_SESSION['message'] = $response['message'];
    $_SESSION['status'] = $response['success'] ? "200" : "400";

    header("Location: ../freelance/freelancer_dashboard.php");
    exit;
}


// Handle adding a new category
if (isset($_POST['add_category'])) {
    $categoryName = trim($_POST['category_name']);

    if (!empty($categoryName)) {
        $result = $categories->createCategory($categoryName);

        if ($result) {
            $_SESSION['message'] = "Category added successfully!";
            $_SESSION['status'] = 200;
        } else {
            $_SESSION['message'] = "Failed to add category. It might already exist.";
            $_SESSION['status'] = 400;
        }
    } else {
        $_SESSION['message'] = "Category name cannot be empty.";
        $_SESSION['status'] = 400;
    }

    header("Location: ../admin/admin_dashboard.php");
    exit;
}

// Handle adding a new subcategory
if (isset($_POST['add_subcategory'])) {
    $categoryId = $_POST['category_id'];
    $subcategoryName = trim($_POST['subcategory_name']);

    if (!empty($subcategoryName) && !empty($categoryId)) {
        $result = $categories->createSubcategory($categoryId, $subcategoryName);

        if ($result) {
            $_SESSION['message'] = "Subcategory added successfully!";
            $_SESSION['status'] = 200;
        } else {
            $_SESSION['message'] = "Failed to add subcategory. It might already exist in this category.";
            $_SESSION['status'] = 400;
        }
    } else {
        $_SESSION['message'] = "Please select a category and enter a subcategory name.";
        $_SESSION['status'] = 400;
    }

    header("Location: ../admin/admin_dashboard.php");
    exit;
}


if (isset($_POST['make_offer'])) {
    $proposalId = $_POST['proposal_id'];
    $clientId = $_SESSION['user_id'] ?? null;
    $offerDetails = trim($_POST['offer_details']);
    $offeredPrice = $_POST['offered_price'];

    if (!$clientId) {
        $_SESSION['message'] = "You must be logged in to make an offer.";
        $_SESSION['status'] = 400;
        header("Location: ../pages/login.php");
        exit;
    }

    // Use the Offer class instead of raw SQL
    $response = $offerObj->createOffer($clientId, $proposalId, $offerDetails, $offeredPrice);

    $_SESSION['message'] = $response['message'];
    $_SESSION['status'] = $response['success'] ? 200 : 400;

    header("Location: ../client/browse_proposals.php");
    exit;
}


if (isset($_POST['accept_offer'])) {
    $offer_id = $_POST['offer_id'];
    $response = $offerObj->acceptOffer($offer_id, $_SESSION['user_id']); // implement accept logic
    $_SESSION['message'] = $response['message'];
    $_SESSION['status'] = $response['success'] ? 200 : 400;
    header("Location: freelancer_manage_offer.php?offer_id=" . $offer_id);
    exit;
}

if (isset($_POST['reject_offer'])) {
    $offer_id = $_POST['offer_id'];
    $response = $offerObj->rejectOffer($offer_id, $_SESSION['user_id']); // implement reject logic
    $_SESSION['message'] = $response['message'];
    $_SESSION['status'] = $response['success'] ? 200 : 400;
    header("Location: offers_received.php");
    exit;
}