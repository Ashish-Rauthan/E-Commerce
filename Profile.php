<?php
// All PHP at the top of the file remains exactly the same.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// --- LOGIN CHECK ---
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: Signup.php");
    exit();
}

// --- DATABASE CONNECTION ---
// Make sure this file correctly establishes a $conn variable.
require_once 'db.php'; 

// --- CONFIGURATION ---
$userId = $_SESSION['user_id'];
$message = '';
$message_type = '';
$active_tab = 'account-overview'; // Default active tab
$trackedOrder = null;
$tracking_error = '';

// --- FORM SUBMISSION LOGIC ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type'])) {
    
    // --- NEW: MY DETAILS FORM HANDLER (for phone number) ---
    if ($_POST['form_type'] === 'my_details') {
        $active_tab = 'my-details';
        // Sanitize the phone number input
        $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
        
        $sql_update_user = "UPDATE users SET phone_number = ? WHERE id = ?";
        $stmt_update_user = $conn->prepare($sql_update_user);
        $stmt_update_user->bind_param("si", $phone_number, $userId);

        if ($stmt_update_user->execute()) {
            $_SESSION['message'] = "Your details have been updated successfully!";
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = "Error updating your details. Please try again.";
            $_SESSION['message_type'] = 'error';
        }
        $stmt_update_user->close();
        
        // Redirect to prevent form resubmission
        header("Location: Profile.php?tab=my-details");
        exit();
    }

    // --- CHANGE PASSWORD FORM ---
    if ($_POST['form_type'] === 'change_password') {
        $active_tab = 'change-password';
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

        $sql_pass = "SELECT password FROM users WHERE id = ?";
        $stmt_pass = $conn->prepare($sql_pass);
        $stmt_pass->bind_param("i", $userId);
        $stmt_pass->execute();
        $result = $stmt_pass->get_result();
        $user = $result->fetch_assoc();
        $stmt_pass->close();

        if ($user && password_verify($currentPassword, $user['password'])) {
            if ($newPassword === $confirmPassword) {
                if (strlen($newPassword) >= 8) {
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $sql_update_pass = "UPDATE users SET password = ? WHERE id = ?";
                    $stmt_update_pass = $conn->prepare($sql_update_pass);
                    $stmt_update_pass->bind_param("si", $hashedPassword, $userId);
                    
                    if ($stmt_update_pass->execute()) {
                        $message = "Your password has been changed successfully!";
                        $message_type = 'success';
                    } else {
                        $message = "An error occurred while updating your password.";
                        $message_type = 'error';
                    }
                    $stmt_update_pass->close();
                } else {
                    $message = "New password must be at least 8 characters long.";
                    $message_type = 'error';
                }
            } else {
                $message = "New passwords do not match. Please try again.";
                $message_type = 'error';
            }
        } else {
            $message = "Incorrect current password. Please try again.";
            $message_type = 'error';
        }
    }

    // --- ADDRESS FORM (ADD/EDIT) ---
    if ($_POST['form_type'] === 'address_details') {
        $address_id = !empty($_POST['address_id']) ? $_POST['address_id'] : null;
        $address1 = mysqli_real_escape_string($conn, $_POST['address1']);
        $address2 = mysqli_real_escape_string($conn, $_POST['address2']);
        $city = mysqli_real_escape_string($conn, $_POST['city']);
        $state = mysqli_real_escape_string($conn, $_POST['state']);
        $zip_code = mysqli_real_escape_string($conn, $_POST['zip_code']);
        $country = mysqli_real_escape_string($conn, $_POST['country']);

        if ($address_id) { // Update existing address
            $sql = "UPDATE addresses SET address_line_1 = ?, address_line_2 = ?, city = ?, state = ?, zip_code = ?, country = ? WHERE id = ? AND user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssii", $address1, $address2, $city, $state, $zip_code, $country, $address_id, $userId);
        } else { // Insert new address
            $sql = "INSERT INTO addresses (user_id, address_line_1, address_line_2, city, state, zip_code, country) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("issssss", $userId, $address1, $address2, $city, $state, $zip_code, $country);
        }

        if ($stmt->execute()) {
            $_SESSION['message'] = $address_id ? "Address updated successfully!" : "New address added successfully!";
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = "An error occurred. Please try again.";
            $_SESSION['message_type'] = 'error';
        }
        $stmt->close();

        header("Location: Profile.php?tab=address-book");
        exit();
    }
    
    // --- ADDRESS DELETION ---
    if ($_POST['form_type'] === 'delete_address' && isset($_POST['address_id'])) {
        $address_id = $_POST['address_id'];
        
        $sql = "DELETE FROM addresses WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $address_id, $userId);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Address deleted successfully!";
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = "Error deleting address. Please try again.";
            $_SESSION['message_type'] = 'error';
        }
        $stmt->close();
        
        header("Location: Profile.php?tab=address-book");
        exit();
    }
    
// --- ORDER TRACKING FORM ---
if ($_POST['form_type'] === 'track_order' && !empty($_POST['order_id'])) {
    $active_tab = 'need-help';
    $order_id_to_track = mysqli_real_escape_string($conn, $_POST['order_id']);

    // --- FIX: Changed 'order_date' to 'created_at' ---
    $sql_track = "SELECT id AS order_id, created_at AS order_date, amount, status FROM orders WHERE id = ? AND user_id = ?";
    $stmt_track = $conn->prepare($sql_track);
    // The bind_param should be "si" if order_id_to_track is a string from the form, and userId is an int.
    // If order_id_to_track is treated as an integer, it should be "ii". Let's assume it's an integer.
    $stmt_track->bind_param("ii", $order_id_to_track, $userId);
    $stmt_track->execute();
    $result_track = $stmt_track->get_result();

    if ($result_track->num_rows > 0) {
        $trackedOrder = $result_track->fetch_assoc();
    } else {
        $tracking_error = "Order not found. Please check the ID and try again.";
    }
    $stmt_track->close();
}
}

if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['message'], $_SESSION['message_type']);
}

if (isset($_GET['tab'])) {
    $active_tab = $_GET['tab'];
}


// --- DATA FETCHING LOGIC ---
// 1. Fetch User Profile Data
// --- MODIFIED: Fetch phone_number as well ---
$sql_user = "SELECT username, email, phone_number FROM users WHERE id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $userId);
$stmt_user->execute();
$userData = $stmt_user->get_result()->fetch_assoc();
$stmt_user->close();

$email = $userData['email'] ?? '';
$username = $userData['username'] ?? 'User';
$phone_number = $userData['phone_number'] ?? ''; // --- NEW ---
$displayName = $username;
$avatarSrc = "https://placehold.co/50x50/333/FFF?text=" . strtoupper(substr($displayName, 0, 2));

// 2. Fetch RECENT Order for the overview
$recentOrder = null;
// --- FIX: Changed all instances of 'o.order_date' to 'o.created_at' ---
$sql_order = "SELECT o.id AS order_id, o.created_at AS order_date, o.amount, o.status, p.name AS product_name, p.image_url AS product_image
            FROM orders o
            LEFT JOIN order_items oi ON o.id = oi.order_id
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE o.user_id = ? ORDER BY o.created_at DESC, o.id DESC LIMIT 1";
$stmt_order = $conn->prepare($sql_order);
if($stmt_order){
    $stmt_order->bind_param("i", $userId);
    $stmt_order->execute();
    $result_order = $stmt_order->get_result();
    if ($result_order->num_rows > 0) {
        $recentOrder = $result_order->fetch_assoc();
    }
    $stmt_order->close();
}


// 3. FETCH ALL ORDERS FOR 'MY ORDERS' TAB
$allOrders = [];
// --- FIX: Corrected column names and removed non-existent ones ---
$sql_all_orders = "SELECT id AS order_id, created_at AS order_date, amount, status 
                   FROM orders 
                   WHERE user_id = ? 
                   ORDER BY created_at DESC, id DESC";

$stmt_all_orders = $conn->prepare($sql_all_orders);
if ($stmt_all_orders) {
    $stmt_all_orders->bind_param("i", $userId);
    $stmt_all_orders->execute();
    $result_all_orders = $stmt_all_orders->get_result();
    
    while ($order = $result_all_orders->fetch_assoc()) {
        $allOrders[] = $order;
    }
    $stmt_all_orders->close();
}

// 4. FETCH ADDRESSES
$addresses = [];
$sql_addresses = "SELECT * FROM addresses WHERE user_id = ? ORDER BY id DESC";
$stmt_addresses = $conn->prepare($sql_addresses);
$stmt_addresses->bind_param("i", $userId);
$stmt_addresses->execute();
$result_addresses = $stmt_addresses->get_result();
while($row = $result_addresses->fetch_assoc()) {
    $addresses[] = $row;
}
$stmt_addresses->close();

$mostRecentAddress = !empty($addresses) ? $addresses[0] : null;

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interactive Account Page</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
    /* ALL CSS IS UNCHANGED */
    @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');

    :root {
        /* --- New Light & Professional Color Palette --- */
        --primary-color: #007bff;
        --primary-color-dark: #0056b3;
        --background-light: #f8f9fa;
        
        --text-dark: #2c3e50;
        --text-muted: #6c757d;
        --light-color: #ffffff;
        --border-color: #dee2e6;
        
        --success-bg: #e9f7ef;
        --success-text: #1d643b;
        --danger-bg: #fbebed;
        --danger-text: #9e2121;
        
        --heading-font: 'Oswald', sans-serif;
        --body-font: 'Roboto', sans-serif;
        --card-radius: 12px;
    }

    /* --- Gentle, Light Animated Background --- */
    @keyframes light-gradient-animation {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    body {
        font-family: var(--body-font);
        margin: 0;
        color: var(--text-dark);
        /* Soft cream and light sky blue */
        background: linear-gradient(-45deg, #fef9e7, #e0f7fa, #f1f8e9, #fde2e4);
        background-size: 400% 400%;
        animation: light-gradient-animation 30s ease infinite;
    }

    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: #f1f1f1; }
    ::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #aaa; }

    /* --- Main Layout --- */
    .account-container {
        display: flex;
        max-width: 1300px;
        margin: 40px auto;
        background: var(--light-color);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        border-radius: var(--card-radius);
        height: calc(100vh - 80px);
        overflow: hidden;
        position: relative; /* Added for positioning mobile elements */
    }

    /* --- Sidebar Styling --- */
    .sidebar {
        position: relative; 
        width: 280px;
        min-width: 280px;
        border-right: 1px solid var(--border-color);
        background: var(--background-light);
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease-in-out; /* Added for slide animation */
    }
    
    .sidebar .user-profile {
         /* Creates space at the top for the back button */
        padding: 36px 25px 15px 25px; 
        
        /* Use flexbox to control the layout */
         display: flex;
        flex-direction: row; 
        align-items: center;   /* Vertically align avatar and text */
        justify-content: center; /* Center the whole block */
    
        border-bottom: 1px solid var(--border-color);
        flex-shrink: 0;
    }

    .sidebar .user-profile .avatar {
         margin-right: 15px; /* Add space between avatar and name */
        width: 50px;       /* Smaller width */
        height: 50px;      /* smaller height */
        border-radius: 50%;
        border: 2px solid var(--primary-color);
    }
    
    .sidebar .user-profile .user-name strong {
        font-size: 18px;
        color: var(--text-dark);
        font-weight: 600;
    }
    
    .sidebar .account-nav {
        flex-grow: 1;
        overflow-y: auto;
        padding: 15px 0;
    }
    
    .sidebar .account-nav ul { list-style: none; padding: 0; margin: 0; }
    
    .sidebar .account-nav li a {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 16px 25px;
        text-decoration: none;
        color: var(--text-muted);
        font-size: 16px;
        font-weight: 500;
        position: relative;
        border-left: 4px solid transparent;
        transition: all 0.3s ease;
        cursor: pointer; /* Correct cursor on hover */
    }
    
    .sidebar .account-nav li a::before {
        font-family: "Font Awesome 5 Free"; font-weight: 900;
        font-size: 16px; width: 20px; text-align: center;
    }
    
    a[data-target="account-overview"]::before { content: '\f009'; }
    a[data-target="my-orders"]::before { content: '\f466'; }
    a[data-target="my-details"]::before { content: '\f007'; }
    a[data-target="change-password"]::before { content: '\f084'; }
    a[data-target="address-book"]::before { content: '\f279'; }
    a[data-target="need-help"]::before { content: '\f128'; }
    a[href="logout.php"]::before { content: '\f2f5'; }
    
    .sidebar .account-nav li a:hover,
    .sidebar .account-nav li.active a {
        background-color: #e9ecef;
        color: var(--text-dark);
    }
    
    .sidebar .account-nav li.active a {
        border-left-color: var(--primary-color);
        font-weight: 700;
    }
    
    /* --- Content Area & Cards --- */
    .content-area {
        flex-grow: 1;
        padding: 20px 40px 40px 40px;
        overflow-y: auto;
    }
    .content-section { display: none; }
    .content-section.active { display: block; animation: fadeIn 0.5s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    .content-area h1 {
        font-family: var(--heading-font);
        font-size: 32px;
        text-transform: uppercase;
        margin-bottom: 35px;
        color: var(--text-dark);
    }
    .data-card {
        border: 1px solid var(--border-color);
        padding: 30px;
        margin-bottom: 25px;
        background: var(--light-color);
        border-radius: var(--card-radius);
    }
    .data-card h4 {
        margin-top: 0; margin-bottom: 25px; font-family: var(--heading-font);
        font-size: 22px; color: var(--text-dark);
        border-bottom: 1px solid var(--border-color); padding-bottom: 15px;
    }

    /* --- PERFECT FORM ALIGNMENT --- */
    .form-group {
        display: flex;
        flex-wrap: wrap; /* Allows label to stack on small screens if needed */
        align-items: center;
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        font-weight: 500;
        font-size: 14px;
        color: var(--text-dark);
        min-width: 200px; /* Forces all labels to have the same width */
        padding-right: 20px; /* Space between label and input */
    }
    .form-group input {
        flex: 1; /* Input takes up remaining space */
        min-width: 250px; /* Prevents input from getting too small */
        width: auto;
        padding: 12px 15px;
        border: 1px solid var(--border-color);
        border-radius: 5px;
        font-size: 15px;
        transition: border-color 0.3s, box-shadow 0.3s;
    }
    .form-group input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
    }
    .form-group input:disabled, .form-group input:read-only {
        background-color: #e9ecef;
        cursor: not-allowed;
    }
    .form-row { display: flex; gap: 20px; }
    .form-row .form-group { flex: 1; }
    /* --- END FORM ALIGNMENT --- */
    
    .btn {
        padding: 12px 28px; font-weight: bold; text-transform: uppercase;
        color: var(--light-color); border: none; cursor: pointer;
        margin-top: 10px; border-radius: 5px;
        background-color: var(--primary-color);
        transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .btn:hover { background-color: var(--primary-color-dark); transform: translateY(-2px); }
    .btn-secondary { background-color: var(--text-muted); }
    .btn-secondary:hover { background-color: #5a6268; }

    /* --- Final Polish --- */
    .feedback-message { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
    .feedback-message.success { background-color: var(--success-bg); border: 1px solid var(--success-bg); color: var(--success-text); }
    .feedback-message.error { background-color: var(--danger-bg); border: 1px solid var(--danger-bg); color: var(--danger-text); }
    .address-card-actions .btn-link { color: var(--primary-color); }
    .address-card-actions .btn-link-danger { color: #dc3545; }
    
    /* --- Top-Left Go Back Button --- */
    .go-back-button {
         position: absolute;
        top: 3px;            /* Shifted upward (was 25px) */
        left: 3px;
        width: 32px;          /* Made smaller (was 40px) */
        height: 32px;         /* Made smaller (was 40px) */
        background-color: transparent;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: var(--text-muted);
        font-size: 16px;      /* Adjusted font size for new button size */
        box-shadow: none;
        transition: all 0.3s ease;
        z-index: 10;
    }
    
    .go-back-button::before {
        content: '\f060'; /* Font Awesome back arrow icon */
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
    }
    
    .go-back-button:hover {
        background-color: #e9ecef; /* Add a subtle background on hover for feedback */
        color: var(--primary-color);
        transform: scale(1.1);
    }
    
    /******************************************/
    /*   NEW: Hamburger Menu Styles           */
    /******************************************/

    .mobile-nav-toggle {
        display: none; /* Hidden on desktop */
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 1001; /* On top of everything */
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 50%;
        width: 40px;
        height: 40px;
        cursor: pointer;
        padding: 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .mobile-nav-toggle .hamburger-icon {
        width: 20px;
        height: 2px;
        background: var(--text-dark);
        display: block;
        margin: auto;
        position: relative;
    }

    .mobile-nav-toggle .hamburger-icon::before,
    .mobile-nav-toggle .hamburger-icon::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 2px;
        background: var(--text-dark);
        left: 0;
    }

    .mobile-nav-toggle .hamburger-icon::before { top: -6px; }
    .mobile-nav-toggle .hamburger-icon::after { top: 6px; }

    .sidebar-overlay {
        display: none; /* Hidden by default */
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999; /* Below sidebar, above content */
    }

    .sidebar-overlay.is-active {
        display: block;
    }

    
    /******************************************/
    /*   Media Queries for Responsiveness     */
    /******************************************/

    /* For Tablets and smaller desktops */
    @media (max-width: 992px) {
        .account-container {
            /* No longer stacking, let content take full width */
            height: 100vh;
            margin: 0;
            max-width: 100%;
            border-radius: 0;
            box-shadow: none;
        }

        .sidebar {
            position: fixed; /* Take sidebar out of document flow */
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            transform: translateX(-100%); /* Hide it off-screen */
            border-right: 1px solid var(--border-color);
        }

        .sidebar.is-open {
            transform: translateX(0); /* Slide it in */
            box-shadow: 5px 0 15px rgba(0,0,0,0.1);
        }

        /* Hide the original back button on mobile, hamburger replaces it */
        .sidebar .go-back-button {
            display: none;
        }

        .mobile-nav-toggle {
            display: block; /* Show the hamburger button */
        }

        .content-area {
            padding-left: 15px;
            padding-right: 15px;
            padding-top: 70px; /* Add padding to top to avoid content being hidden by hamburger */
        }
    }

    /* For smaller tablets and mobile phones */
    @media (max-width: 768px) {
        body {
            /* Use a simpler background on mobile to save resources and improve clarity */
            background: var(--light-color); 
            animation: none;
        }

        .content-area h1 {
            font-size: 24px; /* Smaller main heading */
            margin-bottom: 25px;
        }

        .data-card {
            padding: 20px; /* Reduce card padding */
        }
        .data-card h4 {
            font-size: 18px; /* Smaller card heading */
        }

        /* Stack form labels on top of inputs for easier use on mobile */
        .form-group {
            flex-direction: column;
            align-items: flex-start; /* Align label to the left */
            gap: 8px; /* Add some space between label and input */
        }
        .form-group label {
            min-width: auto; /* Remove fixed width constraint */
            padding-right: 0;
        }
        .form-group input {
            width: 94%; /* Make input take full width */
            min-width: 0;
        }

        /* Stack form columns on mobile */
        .form-row {
            flex-direction: column;
            gap: 0; /* form-group already has margin-bottom */
        }

        /* Make buttons full-width for easier tapping */
        .btn {
            width: 100%;
            text-align: center;
        }
        
        #address-form .btn-secondary {
            margin-top: 10px; 
        }

        .address-card {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
    }
    </style>
    
</head>
<body>

    <!-- Hamburger Menu button and overlay -->
    <button class="mobile-nav-toggle">
        <span class="hamburger-icon"></span>
    </button>
    <div class="sidebar-overlay"></div>

    <div class="account-container">
        <aside class="sidebar">
             <a href="javascript:history.back()" class="go-back-button" title="Go Back"></a>
            <div class="user-profile">
                <img src="<?php echo htmlspecialchars($avatarSrc); ?>" alt="User Avatar" class="avatar">
                <div class="user-name">Hi, <br><strong><?php echo htmlspecialchars($displayName); ?></strong></div>
            </div>
            <nav class="account-nav">
                <ul>
                    <li class="active"><a data-target="account-overview">Account overview</a></li>
                    <li><a data-target="my-orders">My orders</a></li>
                    <li><a data-target="my-details">My Profile</a></li>
                    <li><a data-target="change-password">Change password</a></li>
                    <li><a data-target="address-book">My Address</a></li>
                    <li><a data-target="need-help">Need Help?</a></li>
                    <li><a href="logout.php">Sign out</a></li>
                </ul>
            </nav>
        </aside>

        <main class="content-area">
            
            <div id="account-overview" class="content-section">
                <h1>Account Overview</h1>
                <div class="data-card">
                    <h4>Hello, <?php echo htmlspecialchars($displayName); ?>!</h4>
                    <p>From your account dashboard you can view your recent orders, manage your shipping and billing addresses, and edit your password and account details.</p>
                </div>
                <div class="data-card">
                    <h4>Recent Order</h4>
                    <?php if ($recentOrder): ?>
                        <div style="border: none; padding: 0;">
                            <div class="overview-order-header">
                                <div><p><strong>Order:</strong> #<?php echo htmlspecialchars($recentOrder['order_id']); ?></p><p><strong>Date:</strong> <?php echo date("d F Y", strtotime($recentOrder['order_date'])); ?></p></div>
                                <div><p><strong>Total:</strong> $<?php echo htmlspecialchars($recentOrder['amount']); ?></p><p><strong>Status:</strong> <?php echo htmlspecialchars($recentOrder['status']); ?></p></div>
                            </div>
                            <div class="overview-order-body">
                                <img src="<?php echo htmlspecialchars($recentOrder['product_image'] ?? 'https://placehold.co/80x100/EFEFEF/333?text=Item'); ?>" alt="Product Image">
                                <div><p><strong><?php echo htmlspecialchars($recentOrder['product_name']); ?></strong></p><p><em>(And possibly other items)</em></p></div>
                            </div>
                        </div>
                    <?php else: ?>
                        <p>You have not placed any orders yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div id="my-orders" class="content-section">
                <h1>My Orders</h1>
                <?php if (!empty($allOrders)): ?>
                    <?php foreach ($allOrders as $order): ?>
                        <div class="data-card order-list-card">
                            <div class="overview-order-header">
                                 <div>
                                    <p><strong>Order:</strong> #<?php echo htmlspecialchars($order['order_id']); ?></p>
                                    <p><strong>Date:</strong> <?php echo date("d F Y", strtotime($order['order_date'])); ?></p>
                                     <p><strong>Ordered By:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                                </div>
                                 <div>
                                    <p><strong>Total:</strong> $<?php echo htmlspecialchars(number_format($order['amount'], 2)); ?></p>
                                    <p><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></p>
                                </div>
                            </div>
                            <div class="overview-order-body">
                                <div style="flex-grow: 1;">
                                    <h5 style="margin-top:0; margin-bottom: 10px; font-family: var(--heading-font); font-weight:700;">Product Details</h5>
                                    <div style="line-height: 1.6;">
                                        <?php echo !empty($order['product_details']) ? nl2br(htmlspecialchars($order['product_details'])) : 'No product details are available for this order.'; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="data-card"><p>You have not placed any orders yet.</p></div>
                <?php endif; ?>
            </div>

            <!-- My Profile Section -->
            <div id="my-details" class="content-section">
                <h1>My Profile</h1>
                <div class="data-card">
                    <h4>Account Details</h4>
                     <!-- --- MODIFIED: Added form to handle phone number update --- -->
                    <?php if ($active_tab === 'my-details' && !empty($message)): ?>
                        <div class="feedback-message <?php echo htmlspecialchars($message_type); ?>"><?php echo htmlspecialchars($message); ?></div>
                    <?php endif; ?>
                    <form action="Profile.php" method="POST">
                        <input type="hidden" name="form_type" value="my_details">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" value="<?php echo htmlspecialchars($username); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" disabled>
                        </div>
                        <!-- --- NEW: Phone Number Field --- -->
                        <div class="form-group">
                            <label for="phone_number">Phone Number</label>
                            <input type="tel" id="phone_number" name="phone_number" 
    value="<?php echo htmlspecialchars($phone_number); ?>" 
    placeholder="10-digit phone number"
    maxlength="10" 
    pattern="\d{10}" 
    title="Please enter exactly 10 digits (optional).">
                        </div>
                        <button type="submit" class="btn">Save Changes</button>
                    </form>
                </div>
                <div class="data-card">
                    <h4>Recently Used Address</h4>
                    <?php if ($mostRecentAddress): ?>
                        <div class="address-card-details">
                            <p><strong><?php echo htmlspecialchars($mostRecentAddress['address_line_1']); ?></strong></p>
                            <?php if(!empty($mostRecentAddress['address_line_2'])): ?><p><?php echo htmlspecialchars($mostRecentAddress['address_line_2']); ?></p><?php endif; ?>
                            <p><?php echo htmlspecialchars($mostRecentAddress['city']); ?>, <?php echo htmlspecialchars($mostRecentAddress['state']); ?> <?php echo htmlspecialchars($mostRecentAddress['zip_code']); ?></p>
                            <p><?php echo htmlspecialchars($mostRecentAddress['country']); ?></p>
                        </div>
                        <button type="button" class="btn btn-secondary" id="manage-addresses-btn">Manage Addresses</button>
                    <?php else: ?>
                        <p>You have no saved addresses.</p>
                        <button type="button" class="btn" id="add-first-address-btn">Add an Address</button>
                    <?php endif; ?>
                </div>
            </div>

            <div id="change-password" class="content-section">
                <h1>Change Password</h1>
                <div class="data-card">
                    <?php if ($active_tab === 'change-password' && !empty($message)): ?>
                        <div class="feedback-message <?php echo htmlspecialchars($message_type); ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>
                    <form action="Profile.php" method="POST">
                        <input type="hidden" name="form_type" value="change_password">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" required minlength="8">
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn">Change Password</button>
                    </form>
                </div>
            </div>
            
            <div id="address-book" class="content-section">
                <h1>My Address Book</h1>
                <?php if ($active_tab === 'address-book' && !empty($message)): ?>
                    <div class="feedback-message <?php echo htmlspecialchars($message_type); ?>"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                <?php if (!empty($addresses)): ?>
                    <h4 style="margin-top: 0; margin-bottom: 15px;">Your Saved Addresses</h4>
                    <?php foreach ($addresses as $addr): ?>
                        <div class="data-card" id="address-<?php echo $addr['id']; ?>"
                             data-address1="<?php echo htmlspecialchars($addr['address_line_1']); ?>" data-address2="<?php echo htmlspecialchars($addr['address_line_2']); ?>"
                             data-city="<?php echo htmlspecialchars($addr['city']); ?>" data-state="<?php echo htmlspecialchars($addr['state']); ?>"
                             data-zip="<?php echo htmlspecialchars($addr['zip_code']); ?>" data-country="<?php echo htmlspecialchars($addr['country']); ?>">
                            <div class="address-card">
                                <div class="address-card-details">
                                    <p><strong><?php echo htmlspecialchars($addr['address_line_1']); ?></strong></p>
                                    <?php if(!empty($addr['address_line_2'])): ?><p><?php echo htmlspecialchars($addr['address_line_2']); ?></p><?php endif; ?>
                                    <p><?php echo htmlspecialchars($addr['city']); ?>, <?php echo htmlspecialchars($addr['state']); ?> <?php echo htmlspecialchars($addr['zip_code']); ?></p>
                                    <p><?php echo htmlspecialchars($addr['country']); ?></p>
                                </div>
                                <div class="address-card-actions">
                                    <button class="btn-link edit-address-btn" data-id="<?php echo $addr['id']; ?>">Edit</button>
                                    <form action="Profile.php" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this address?');">
                                        <input type="hidden" name="form_type" value="delete_address">
                                        <input type="hidden" name="address_id" value="<?php echo $addr['id']; ?>">
                                        <button type="submit" class="btn-link btn-link-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <div class="data-card" id="address-form-card">
                    <h4 id="address-form-title">Add a New Address</h4>
                    <form id="address-form" action="Profile.php" method="POST">
                        <input type="hidden" name="form_type" value="address_details">
                        <input type="hidden" name="address_id" id="address_id">
                        <div class="form-group"><label for="address1">Address Line 1</label><input type="text" id="address1" name="address1" required></div>
                        <div class="form-group"><label for="address2">Address Line 2 (Optional)</label><input type="text" id="address2" name="address2"></div>
                        <div class="form-row">
                             <!-- --- MODIFIED: Added pattern for validation --- -->
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" required pattern="[a-zA-Z\s\-]*" title="Please enter letters and spaces only.">
                            </div>
                            <div class="form-group">
                                <label for="state">State / Province</label>
                                <input type="text" id="state" name="state" required pattern="[a-zA-Z\s\-]*" title="Please enter letters and spaces only.">
                            </div>
                        </div>
                        <div class="form-row">
                             <!-- --- MODIFIED: Added pattern and changed type for validation --- -->
                            <div class="form-group">
                                <label for="zip_code">ZIP / Postal Code</label>
                                <input type="tel" id="zip_code" name="zip_code" 
    required 
    maxlength="6"
    pattern="\d{6}" 
    title="Please enter exactly 6 digits.">
                            </div>
                            <div class="form-group">
                                <label for="country">Country</label>
                                <input type="text" id="country" name="country" required pattern="[a-zA-Z\s\-]*" title="Please enter letters and spaces only.">
                            </div>
                        </div>
                        <button type="submit" class="btn" id="address-submit-btn">Save Address</button>
                        <button type="button" class="btn btn-secondary" id="cancel-edit-btn" style="display: none;">Cancel Edit</button>
                    </form>
                </div>
            </div>

            <div id="need-help" class="content-section">
                <h1>Need Help?</h1>
                <div class="data-card">
                    <h4>Track Your Order</h4>
                    <p>Enter your order ID below to see its current status.</p>
                    <form action="Profile.php" method="POST">
                        <input type="hidden" name="form_type" value="track_order">
                        <div class="form-group">
                            <label for="track_order_id">Order ID</label>
                            <input type="text" id="track_order_id" name="order_id" required placeholder="e.g., 12345">
                        </div>
                        <button type="submit" class="btn">Track Order</button>
                    </form>
                    <?php if ($active_tab === 'need-help'): ?>
                        <?php if ($trackedOrder): ?>
                            <div class="feedback-message success" style="margin-top: 20px;">
                                <strong>Order Found!</strong><br>
                                <p style="margin: 10px 0 0;"><strong>Order ID:</strong> #<?php echo htmlspecialchars($trackedOrder['order_id']); ?></p>
                                <p style="margin: 5px 0 0;"><strong>Order Date:</strong> <?php echo date("d F Y", strtotime($trackedOrder['order_date'])); ?></p>
                                <p style="margin: 5px 0 0;"><strong>Total:</strong> $<?php echo htmlspecialchars($trackedOrder['amount']); ?></p>
                                <p style="margin: 5px 0 0;"><strong>Status:</strong> <?php echo htmlspecialchars($trackedOrder['status']); ?></p>
                            </div>
                        <?php elseif (!empty($tracking_error)): ?>
                            <div class="feedback-message error" style="margin-top: 20px;">
                                <?php echo htmlspecialchars($tracking_error); ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div class="data-card">
                    <h4>Other Help Topics</h4>
                    <div class="help-suggestion">
                        <p><strong>Having trouble with a return?</strong></p>
                        <p>Visit our <a href="/returns-policy">Returns & Exchanges</a> page for detailed instructions and to initiate a return request.</p>
                    </div>
                    <div class="help-suggestion">
                        <p><strong>Questions about a product?</strong></p>
                        <p>Our customer service team is here to help. <a href="/Contact.php">Contact Us</a> with your questions and we'll get back to you as soon as possible.</p>
                    </div>
                </div>
            </div>

        </main>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- SCRIPT FOR TABS ---
    const navLinks = document.querySelectorAll('.account-nav a[data-target]');
    
    function switchTab(targetId) {
        document.querySelector('.account-nav li.active')?.classList.remove('active');
        document.querySelector('.content-section.active')?.classList.remove('active');
        const newActiveLink = document.querySelector(`.account-nav a[data-target='${targetId}']`);
        if (newActiveLink) {
            newActiveLink.parentElement.classList.add('active');
            const newContent = document.getElementById(targetId);
            if (newContent) {
                newContent.classList.add('active');
            }
        }
    }

    navLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const url = new URL(window.location);
            url.searchParams.set('tab', this.getAttribute('data-target'));
            switchTab(this.getAttribute('data-target'));
        });
    });

    let activeTab = '<?php echo $active_tab; ?>';
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    if (tabParam) {
        activeTab = tabParam;
    }
    switchTab(activeTab);

    // --- ADDRESS BOOK SCRIPT ---
    const addressForm = document.getElementById('address-form');
    const formTitle = document.getElementById('address-form-title');
    const addressIdInput = document.getElementById('address_id');
    const submitBtn = document.getElementById('address-submit-btn');
    const cancelBtn = document.getElementById('cancel-edit-btn');
    
    document.querySelectorAll('.edit-address-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const card = document.getElementById('address-' + id);
            
            addressIdInput.value = id;
            document.getElementById('address1').value = card.dataset.address1;
            document.getElementById('address2').value = card.dataset.address2;
            document.getElementById('city').value = card.dataset.city;
            document.getElementById('state').value = card.dataset.state;
            document.getElementById('zip_code').value = card.dataset.zip;
            document.getElementById('country').value = card.dataset.country;
            
            formTitle.textContent = 'Edit Address';
            submitBtn.textContent = 'Update Address';
            cancelBtn.style.display = 'inline-block';
            
            document.getElementById('address-form-card').scrollIntoView({ behavior: 'smooth' });
        });
    });

    if(cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            addressForm.reset();
            addressIdInput.value = '';
            formTitle.textContent = 'Add a New Address';
            submitBtn.textContent = 'Save Address';
            cancelBtn.style.display = 'none';
        });
    }
    
    // --- SCRIPT FOR BUTTONS IN 'MY PROFILE' ---
    const manageAddressesBtn = document.getElementById('manage-addresses-btn');
    if (manageAddressesBtn) {
        manageAddressesBtn.addEventListener('click', function() {
            switchTab('address-book');
        });
    }

    const addFirstAddressBtn = document.getElementById('add-first-address-btn');
    if (addFirstAddressBtn) {
        addFirstAddressBtn.addEventListener('click', function() {
            switchTab('address-book');
            document.getElementById('address-form-card').scrollIntoView({ behavior: 'smooth' });
        });
    }

    // --- Hamburger Menu Script ---
    const mobileNavToggle = document.querySelector('.mobile-nav-toggle');
    const sidebar = document.querySelector('.sidebar');
    const sidebarOverlay = document.querySelector('.sidebar-overlay');
    const sidebarLinks = document.querySelectorAll('.sidebar .account-nav a');

    const openSidebar = () => {
        sidebar.classList.add('is-open');
        sidebarOverlay.classList.add('is-active');
    };

    const closeSidebar = () => {
        sidebar.classList.remove('is-open');
        sidebarOverlay.classList.remove('is-active');
    };

    if (mobileNavToggle) {
        mobileNavToggle.addEventListener('click', openSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }
    
    sidebarLinks.forEach(link => {
        link.addEventListener('click', closeSidebar);
    });

    /************************************************************/
    /*   NEW: Live Input Validation for Address Form            */
    /************************************************************/
    const zipInput = document.getElementById('zip_code');
    const cityInput = document.getElementById('city');
    const stateInput = document.getElementById('state');
    const countryInput = document.getElementById('country');

    // Listener for ZIP Code (allow only numbers)
    if (zipInput) {
        zipInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }

    // Function to handle text-only fields
    const enforceTextOnly = function() {
        // Allow letters, spaces, and hyphens
        this.value = this.value.replace(/[^a-zA-Z\s\-]/g, '');
    };

    if (cityInput) cityInput.addEventListener('input', enforceTextOnly);
    if (stateInput) stateInput.addEventListener('input', enforceTextOnly);
    if (countryInput) countryInput.addEventListener('input', enforceTextOnly);

});
</script>

</body>
</html>