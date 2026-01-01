<?php
// ALWAYS start the session on every page that uses session variables.
session_start();

// ===================================================================
// === THIS IS THE CRITICAL SECURITY CHECK - THE "ADMIN GATE" ===
// ===================================================================
if (!isset($_SESSION['user_status']) || $_SESSION['user_status'] != 1 || !isset($_SESSION['user_id'])) {
    header("Location: logout.php"); 
    exit(); 
}

// ===================================================================
// === ENHANCED PHP BLOCK WITH CACHE-BUSTING LOGIC (THIS IS THE FIX) ===
// ===================================================================
$adminUsername = htmlspecialchars($_SESSION['username'] ?? 'Admin');
$defaultPic = 'images/admin.jpg';
$profilePicPath = $_SESSION['profile_pic'] ?? $defaultPic;

if (file_exists($profilePicPath) && is_file($profilePicPath)) {
    $cacheBuster = '?' . filemtime($profilePicPath);
    $adminProfilePic = htmlspecialchars($profilePicPath . $cacheBuster);
} else {
    $adminProfilePic = htmlspecialchars($defaultPic);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        /* --- Google Fonts Import --- */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        /* --- CSS Variables (Root) --- */
        :root {
            --hue: 210;
            --primary-color: hsl(var(--hue), 50%, 45%);
            --primary-light: hsl(var(--hue), 50%, 95%);
            --sidebar-bg: linear-gradient(180deg, hsl(var(--hue), 45%, 28%), hsl(var(--hue), 45%, 22%));
            --accent-color: hsl(195, 85%, 45%);
            --accent-hover: hsl(195, 85%, 40%);
            --background-color: #f0f2f5;
            --card-bg-color: #ffffff;
            --text-color: #333;
            --light-text-color: #f0f2f5;
            --border-color: #e0e0e0;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --danger-color: #e74c3c;
            --success-color: #2ecc71;
            --border-radius: 12px;
            --transition-speed: 0.3s;
        }

        [data-theme="dark"] {
            --hue: 210;
            --primary-color: hsl(var(--hue), 30%, 55%);
            --primary-light: hsl(var(--hue), 20%, 25%);
            --sidebar-bg: linear-gradient(180deg, hsl(var(--hue), 15%, 18%), hsl(var(--hue), 15%, 15%));
            --accent-color: hsl(195, 75%, 55%);
            --accent-hover: hsl(195, 75%, 50%);
            --background-color: hsl(var(--hue), 15%, 12%);
            --card-bg-color: hsl(var(--hue), 15%, 20%);
            --text-color: #f0f2f5;
            --light-text-color: #f0f2f5;
            --border-color: hsl(var(--hue), 15%, 30%);
            --shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .remove-preview-btn {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }
        /* --- ALL YOUR ORIGINAL CSS STYLES ARE PRESERVED HERE --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        ::selection { background-color: var(--accent-color); color: white; }
        body { display: flex; background-color: var(--background-color); color: var(--text-color); transition: background-color var(--transition-speed) ease, color var(--transition-speed) ease; }
        .sidebar { width: 260px; background: var(--sidebar-bg); color: var(--light-text-color); display: flex; flex-direction: column; padding: 20px; height: 100vh; position: fixed; left: 0; top: 0; transition: all var(--transition-speed) ease; z-index: 100; }
        .sidebar-header { display: flex; align-items: center; margin-top: 12px; margin-bottom: 20px; padding: 10px 0; }
        .sidebar-header img { width: 50px; height: 50px; border-radius: 50%; margin-right: 15px; object-fit: cover; border: 3px solid var(--accent-color); }
        .sidebar-header h2 { font-size: 20px; font-weight: 600; }
        .sidebar-nav { flex-grow: 1; }
        .sidebar-nav ul { list-style: none; padding: 0; }
        .sidebar-nav li { margin-bottom: 5px; position: relative; }
        .sidebar-nav a, #logoutBtn { color: var(--light-text-color); text-decoration: none; display: flex; align-items: center; padding: 14px 20px; border-radius: var(--border-radius); font-weight: 500; transition: all var(--transition-speed) ease; }
        .sidebar-nav a i, #logoutBtn i { margin-right: 15px; width: 20px; text-align: center; font-size: 1.1em; }
        .sidebar-nav a:hover { background-color: hsla(0, 0%, 100%, 0.1); }
        .sidebar-nav a.active { background-color: var(--accent-color); color: white; font-weight: 600; }
        #logoutBtn { color: var(--danger-color); background: transparent; cursor: pointer; margin-top: 20px; font-weight: 600; }
        #logoutBtn:hover { background-color: var(--danger-color); color: white; }
        .main-content { flex-grow: 1; margin-left: 260px; padding: 30px 40px; transition: margin-left var(--transition-speed) ease; }
        .main-content-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-actions { display: flex; align-items: center; gap: 20px; }
        .search-container { position: relative; display: none; }
        .search-container input { padding: 10px 15px 10px 40px; border-radius: 20px; border: 1px solid var(--border-color); background-color: var(--card-bg-color); color: var(--text-color); width: 250px; transition: all var(--transition-speed) ease; }
        .search-container input:focus { border-color: var(--accent-color); box-shadow: 0 0 0 3px hsla(var(--hue), 50%, 45%, 0.2); }
        .search-container i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa; }
        .theme-switch-wrapper { display: flex; align-items: center; }
        .theme-switch { display: inline-block; height: 24px; position: relative; width: 48px; }
        .theme-switch input { display: none; }
        .slider { background-color: #ccc; bottom: 0; cursor: pointer; left: 0; position: absolute; right: 0; top: 0; transition: .4s; border-radius: 24px; }
        .slider:before { background-color: #fff; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; position: absolute; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: var(--accent-color); }
        input:checked + .slider:before { transform: translateX(24px); }
        .page-content { display: none; }
        .page-content.active { display: block; animation: fadeIn 0.6s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        .dashboard-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; margin-bottom: 30px; }
        .card { background: var(--card-bg-color); padding: 25px; border-radius: var(--border-radius); box-shadow: var(--shadow); display: flex; align-items: center; transition: transform var(--transition-speed) ease, box-shadow var(--transition-speed) ease; position: relative; overflow: hidden; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12); }
        .card i { font-size: 30px; margin-right: 20px; padding: 20px; border-radius: 50%; color: #fff; z-index: 1; }
        .card .card-info h3 { font-size: 2em; font-weight: 700; }
        .card .card-info p { color: #888; }
        .fa-rupee-sign { background: linear-gradient(45deg, #2ecc71, #27ae60); }
        .fa-shopping-cart { background: linear-gradient(45deg, #3498db, #2980b9); }
        .fa-users { background: linear-gradient(45deg, #9b59b6, #8e44ad); }
        .fa-sync-alt { background: linear-gradient(45deg, #f1c40f, #f39c12); }
        .table-container { background-color: var(--card-bg-color); padding: 25px; border-radius: var(--border-radius); box-shadow: var(--shadow); overflow-x: auto; }
        .table-container h2 { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid var(--border-color); vertical-align: middle; }
        th { font-weight: 600; color: #777; font-size: 0.9em; text-transform: uppercase; letter-spacing: 0.5px; }
        tbody tr:hover { background-color: var(--primary-light); }
        .action-icons i { cursor: pointer; margin-right: 18px; font-size: 18px; color: #888; transition: color var(--transition-speed) ease; }
        .action-icons .fa-edit:hover, .action-icons .fa-eye:hover { color: var(--accent-hover); }
        .action-icons .fa-trash-alt:hover { color: var(--danger-color); }
        .product-image, .customer-image { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
        .btn { background-color: var(--accent-color); color: #fff; padding: 12px 22px; border: none; border-radius: 8px; cursor: pointer; transition: all var(--transition-speed) ease; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-weight: 500; }
        .btn:hover { background-color: var(--accent-hover); transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .btn:disabled { background-color: #ccc; cursor: not-allowed; }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(5px); }
        .modal-content { background-color: var(--card-bg-color); margin: 5% auto; padding: 35px; border: none; width: 90%; max-width: 700px; border-radius: var(--border-radius); animation: slideIn 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94); position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.2); max-height: 90vh; overflow-y: auto; }
        @keyframes slideIn { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .close-btn { color: #aaa; position: absolute; top: 15px; right: 25px; font-size: 28px; font-weight: bold; cursor: pointer; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border-color); background-color: var(--background-color); color: var(--text-color); }
        .instructions { font-size: 0.8rem; color: #6b7280; margin-top: 4px; }
        #imagePreviewContainer { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px; border: 1px dashed var(--border-color); padding: 10px; border-radius: 8px; min-height: 120px; align-items: center; }
        .image-preview-item { position: relative; width: 100px; height: 100px; }
        .preview-image { width: 100%; height: 100%; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color); }
        .primary-selector { position: absolute; top: 5px; left: 5px; }
        .image-preview-wrapper { position: relative; width: 100px; height: 100px; margin-top: 10px; }
        .remove-image-btn { position: absolute; top: -5px; right: -5px; background: var(--danger-color); color: white; border: none; border-radius: 50%; width: 24px; height: 24px; font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; display: none; }
        #toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; }
        .toast { padding: 15px 20px; margin-bottom: 10px; color: white; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); font-weight: 500; display: flex; align-items: center; gap: 10px; transform: translateX(120%); animation: slideInToast 0.5s forwards, fadeOutToast 0.5s 4.5s forwards; }
        .toast.success { background-color: var(--success-color); }
        .toast.error { background-color: var(--danger-color); }
        @keyframes slideInToast { to { transform: translateX(0); } }
        @keyframes fadeOutToast { from { opacity: 1; } to { opacity: 0; transform: translateX(120%); } }
        .settings-layout { display: flex; align-items: flex-start; gap: 40px; flex-wrap: wrap; }
        .profile-pic-container { position: relative; cursor: pointer; flex-shrink: 0; }
        #settingsAdminPic { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid var(--accent-color); }
        .view-pic-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); color: white; display: flex; justify-content: center; align-items: center; border-radius: 50%; opacity: 0; transition: opacity 0.3s ease; }
        .profile-pic-container:hover .view-pic-overlay { opacity: 1; }
        #settingsForm { flex-grow: 1; min-width: 300px; }
        .go-back-button { position: absolute; top: 3px; left: 3px; width: 32px; height: 32px; background-color: transparent; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; color: var(--light-text-color); font-size: 18px; transition: all 0.3s ease; z-index: 10; }
        .go-back-button::before { content: '\f060'; font-family: "Font Awesome 6 Free"; font-weight: 900; }
        .go-back-button:hover { background-color: var(--accent-color); }

        /* --- [ADDITION] NEW CSS FOR BANNER ASSETS PAGE --- */
        .banner-assets-layout { display: grid; grid-template-columns: 350px 1fr; gap: 30px; align-items: flex-start; }
        #bannerAssetsGrid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
        .asset-card { background-color: var(--background-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 15px; position: relative; transition: all var(--transition-speed) ease; }
        .asset-card:hover { box-shadow: var(--shadow); transform: translateY(-4px); }
        .asset-preview { width: 100%; height: 150px; background-color: var(--primary-light); border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .asset-preview img, .asset-preview video { width: 100%; height: 100%; object-fit: cover; }
        .asset-info p { font-size: 0.9em; word-break: break-all; margin-bottom: 5px; }
        .asset-info p strong { color: var(--text-color); }
        .asset-info .file-path { font-size: 0.8em; color: #888; }
        .delete-asset-btn { position: absolute; top: 8px; right: 8px; background-color: var(--danger-color); color: white; border: none; border-radius: 50%; width: 28px; height: 28px; cursor: pointer; display: flex; align-items: center; justify-content: center; opacity: 0.8; transition: all var(--transition-speed) ease; }
        .delete-asset-btn:hover { opacity: 1; transform: scale(1.1); }
        .status-badge { 
    padding: 5px 12px; 
    border-radius: 20px; 
    font-size: 0.8em; 
    font-weight: 600; 
    text-transform: uppercase; 
}
.status-badge.pending { 
    background: hsla(45, 100%, 50%, 0.15); 
    color: hsl(45, 100%, 40%); 
}
[data-theme="dark"] .status-badge.pending { 
    background: hsla(45, 100%, 80%, 0.15); 
    color: hsl(45, 100%, 80%); 
}
/* This will make the table rows feel interactive later */
tbody tr.clickable { 
    cursor: pointer; 
}

.order-details-layout {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 25px;
  align-items: flex-start;
}
.details-card, .preview-card {
  background: var(--background-color);
  border: 1px solid var(--border-color);
  border-radius: var(--border-radius);
  padding: 25px;
}
.details-card h3 {
    margin-top: 0;
    border-bottom: 1px solid var(--border-color);
    padding-bottom: 15px;
    margin-bottom: 20px;
    font-size: 1.2em;
}
.detail-item {
    margin-bottom: 15px;
    font-size: 0.95em;
    display: flex;
}
.detail-item strong {
    display: inline-block;
    width: 120px;
    color: #888;
    flex-shrink: 0;
}
.preview-card img {
    width: 100%;
    border-radius: 8px;
    border: 1px solid var(--border-color);
    margin-bottom: 15px;
}
.preview-card .download-actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.details-card h3.section-title {
    font-size: 1.1em;
    margin-top: 30px;
    padding-bottom: 12px;
}
.text-decal-list {
    padding-left: 0;
    list-style: none;
    margin: 0;
}
.text-decal-item {
    background-color: var(--primary-light);
    border: 1px solid var(--border-color);
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 1.2em;
    white-space: pre-wrap;
    line-height: 1.4;
}
.btn-secondary {
    background-color: #6c757d;
}
.btn-secondary:hover {
    background-color: #5a6268;
}

/* Make the modal wider for the detail view */
#orderDetailsModal .modal-content {
    max-width: 900px;
}

/* --- 1. Tablet View (e.g., iPads, medium screens) --- */
@media (max-width: 1024px) {
    .sidebar {
        width: 240px;
    }
    .main-content {
        margin-left: 240px;
        padding: 25px;
    }
    .dashboard-cards {
        gap: 20px;
    }
    .banner-assets-layout {
        /* Stack the form and grid on tablets */
        grid-template-columns: 1fr;
    }
    .settings-layout {
        gap: 30px;
    }
}


/* --- 2. Mobile View (e.g., iPhones, Android phones) --- */
@media (max-width: 768px) {
    body {
        /* Allow main content to scroll independently of the fixed sidebar */
        display: block; 
    }

    /* --- Sidebar becomes an off-canvas menu --- */
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        height: 100%;
        transform: translateX(-100%); /* Hidden by default */
        transition: transform 0.3s ease-in-out;
        z-index: 2000; /* Ensure it's on top of everything */
    }
    
    /* This class will be toggled by JavaScript to show the menu */
    .sidebar.sidebar-visible {
        transform: translateX(0);
    }
    
    /* --- Hamburger Menu Button --- */
   .menu-toggle {
        display: block !important;
        background: transparent;
        border: none;
        font-size: 24px;
        color: var(--text-color);
        cursor: pointer;
        padding: 5px;
        /* No position, no z-index, no left/top needed */
    }
    /* An overlay for when the menu is open */
    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1999;
        display: none; /* Hidden by default */
    }
    .sidebar-overlay.active {
        display: block;
    }

    /* --- Main Content Adjustments --- */
    .main-content {
        margin-left: 0;
        padding: 20px 15px;
    }
    .main-content-header {
        display: flex;
        align-items: center; /* Vertically aligns everything */
        justify-content: space-between; /* Pushes the left and right groups to the ends */
        margin-bottom: 25px;
    }
    .header-title-group {
        display: flex;
        align-items: center;
        gap: 1.5vmin; /* Use vmin for a responsive gap, or a fixed px value like 10px */
    }
    .main-content-header h1 {
        margin: 0;
        font-size: 1.5rem;
    }
    .header-actions {
       /* No special styles needed */
    }

    /* --- Layout Stacking --- */
    .dashboard-cards {
        /* Will naturally become a single column, just adjust gap */
        gap: 15px;
    }
    .settings-layout {
        /* Stack profile pic and form vertically */
        flex-direction: column;
        align-items: center;
    }

    /* --- Modal Adjustments --- */
    .modal-content {
        width: 95%;
        margin: 5% auto;
        padding: 25px;
        max-height: 85vh;
    }
    #orderDetailsModal .modal-content {
        /* Stack the details and preview cards */
        grid-template-columns: 1fr;
    }
    
    /* --- Form Adjustments --- */
    /* This targets the inline-styled flex containers in your product form */
    #productForm div[style*="display: flex"] {
        flex-direction: column;
        gap: 0 !important; /* Reset gap for stacking */
    }
}

/* Initially hide the hamburger menu on desktop */
.menu-toggle {
    display: none;
}

    </style>
</head>
<body data-theme="light">

    <div id="toast-container"></div>
    
    <div class="sidebar">
        <a href="javascript:history.back()" class="go-back-button" title="Go Back"></a>
        <div class="sidebar-header">
            <img src="<?php echo $adminProfilePic; ?>" alt="Admin Photo" id="adminProfilePic">
            <h2 id="adminName"><?php echo $adminUsername; ?></h2>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="#" class="nav-link active" data-page="dashboard"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="#" class="nav-link" data-page="products"><i class="fas fa-box-open"></i> Products</a></li>
                <li><a href="#" class="nav-link" data-page="orders"><i class="fas fa-clipboard-list"></i> Orders</a></li>
    
                    <li><a href="#" class="nav-link" data-page="promocodes"><i class="fas fa-tags"></i> Promo Codes</a></li>
                <!-- [ADDITION] NEW SIDEBAR LINK -->
                <li><a href="#" class="nav-link" data-page="banner-assets"><i class="fas fa-images"></i> Banner Assets</a></li>
                <li><a href="#" class="nav-link" data-page="newsletter"><i class="fas fa-newspaper"></i> Newsletter</a></li>
                <li><a href="#" class="nav-link" data-page="templates"><i class="fas fa-layer-group"></i> Templates</a></li>
                <li><a href="#" class="nav-link" data-page="settings"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="https://lightpink-dragonfly-628120.hostingersite.com/index.php" target="_blank" class="nav-link external-link"><i class="fas fa-globe"></i> Go to Website</a></li>
            </ul>
        </nav>
        <div><a href="logout.php" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</a></div>
    </div>

    <div class="main-content">
        <header class="main-content-header">
            <button class="menu-toggle" id="menu-toggle-btn" aria-label="Open Menu">
                <i class="fas fa-bars"></i>
            </button>
            <h1 id="page-title">Dashboard</h1>
            
            <div class="header-actions">
                <div class="search-container" id="productSearchContainer"><i class="fas fa-search"></i><input type="text" id="productSearch" placeholder="Search products..."></div>
                <div class="search-container" id="orderSearchContainer"><i class="fas fa-search"></i><input type="text" id="orderSearch" placeholder="Search orders..."></div>
                <button class="btn" id="addProductBtn" style="display: none;"><i class="fas fa-plus"></i> Add Product</button>
                
                <button class="btn" id="addPromoCodeBtn" style="display: none;"><i class="fas fa-plus"></i> Add Promo Code</button>
                
                 <a href="template_editor.php" target="_blank" class="btn" id="addTemplateBtn" style="display: none;"><i class="fas fa-plus"></i> Add Template</a>
                <div class="theme-switch-wrapper">
                    <label class="theme-switch" for="theme-checkbox"><input type="checkbox" id="theme-checkbox" /><div class="slider"></div></label>
                </div>
            </div>
        </header>

        <div id="dashboard" class="page-content active">
             <!-- ALL YOUR ORIGINAL DASHBOARD HTML IS PRESERVED HERE -->
            <div class="dashboard-cards">
                <div class="card"><i class="fas fa-rupee-sign"></i><div class="card-info"><h3 id="totalRevenueStat" data-target="0">0</h3><p>Total Revenue</p></div></div>
                <div class="card"><i class="fas fa-shopping-cart"></i><div class="card-info"><h3 id="totalOrdersStat" data-target="0">0</h3><p>Total Orders</p></div></div>
                <div class="card"><i class="fas fa-users"></i><div class="card-info"><h3 id="newCustomersStat" data-target="0">0</h3><p>Total Customers</p></div></div>
                <div class="card"><i class="fas fa-sync-alt"></i><div class="card-info"><h3 id="pendingOrdersStat" data-target="0">0</h3><p>Pending Orders</p></div></div>
            </div>
            <div class="table-container">
                <h2>Recent Transactions</h2>
                <table>
                    <thead><tr><th>Order ID</th><th>Customer</th><th>Date</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody id="recentTransactionsTbody"></tbody>
                </table>
            </div>
        </div>
        <div id="products" class="page-content">
            <div class="table-container">
                <h2>Manage Products</h2>
                <table id="productTable"><thead><tr><th>Image</th><th>Product Name</th><th>Category</th><th>Price</th><th>Actions</th></tr></thead><tbody></tbody></table>
            </div>
        </div>
        <div id="orders" class="page-content">
    <!-- Container for REGULAR orders -->
    <div class="table-container">
        <h2>All Orders</h2>
        <table id="ordersTable">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <!-- CORRECTED LINE BELOW -->
            <tbody id="ordersTableBody"></tbody> 
        </table>
    </div>

    <!-- NEW: Container for CUSTOM orders -->
    
</div>
<div id="newsletter" class="page-content">
    <div class="table-container">
        <h2>Send Newsletter</h2>
        <form id="newsletterForm">
            <div class="form-group">
                <label for="newsletterProduct">Select Product to Feature</label>
                <select id="newsletterProduct" name="product_id" required>
                    <option value="" disabled selected>-- Select a Product --</option>
                    <!-- Products will be loaded here -->
                </select>
            </div>
            <div class="form-group">
                <label for="newsletterSubject">Email Subject</label>
                <input type="text" id="newsletterSubject" name="subject" required placeholder="Enter email subject">
            </div>
            <div class="form-group">
                <label for="newsletterMessage">Additional Message (Optional)</label>
                <textarea id="newsletterMessage" name="message" rows="4" placeholder="Add a custom message to your newsletter"></textarea>
            </div>
            <div class="form-group">
                <label>Recipients</label>
                <div>
                    <input type="checkbox" id="sendToUsers" name="recipients[]" value="users" checked>
                    <label for="sendToUsers">All Users</label>
                </div>
                <div>
                    <input type="checkbox" id="sendToSubscribers" name="recipients[]" value="subscribers" checked>
                    <label for="sendToSubscribers">Newsletter Subscribers</label>
                </div>
            </div>
            <button type="submit" class="btn" id="sendNewsletterBtn"><i class="fas fa-paper-plane"></i> Send Newsletter</button>
        </form>
    </div>
</div>




<!-- NEW PROMO CODES PAGE CONTENT -->
        <div id="promocodes" class="page-content">
            <div class="table-container">
                <h2>Manage Promo Codes</h2>
                <table id="promoCodeTable">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Discount (%)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="promoCodeTableBody"></tbody>
                </table>
            </div>
        </div>



       
        <div id="templates" class="page-content">
            <div class="table-container">
                <h2>Manage Templates</h2>
                <table id="templatesTable">
                    <thead><tr><th></th> <th>Preview</th><th>Template Name</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <!-- [ADDITION] NEW PAGE CONTENT FOR BANNER ASSETS -->
        <div id="banner-assets" class="page-content">
            <div class="banner-assets-layout">
                <div class="table-container">
                    <h2>Add New Asset</h2>
                    <form id="bannerAssetForm" enctype="multipart/form-data">
                       <div class="form-group">
    <label for="assetKey">Banner Slot (Unique Identifier)</label>
    <select id="assetKey" name="asset_key" required>
        <option value="" disabled selected>-- Select a Banner Location --</option>
        
        <!-- === Main Hero Banner Slots === -->
        <!-- Add or change these to match your website design -->
        <option value="basics_right_1">basics_right_1</option>
        <option value="basics_right_2">basics_right_2</option>
        <option value="basics_center">basics_center</option>
        <option value="basics_left_1">basics_left_1</option>
        <option value="basics_left_2">basics_left_2</option>

        <!-- === Promotional Banners === -->
        <option value="wardrobe_img_1">wardrobe_img_1</option>
        <option value="wardrobe_img_2">wardrobe_img_2</option>

        <option value="wardrobe_img_3">wardrobe_img_3</option>
        <option value="wardrobe_img_4">wardrobe_img_4</option>
        <option value="wardrobe_img_5">wardrobe_img_5</option>
        <option value="wardrobe_img_6">wardrobe_img_6</option>
        
        <!-- === Other Slots === -->
        <option value="bulk_order_video">bulk_order_video</option>
       
    </select>
</div>
                        <div class="form-group">
                            <label for="assetFile">Asset File (Image or Video)</label>
                            <input type="file" id="assetFile" name="assetFile" accept="image/*,video/*" required>
                        </div>
                        <div class="form-group">
                            <label for="altText">Alt Text (for images)</label>
                            <input type="text" id="altText" name="alt_text" placeholder="Describe the image">
                        </div>
                         <div class="form-group">
                            <label for="description">Description (optional)</label>
                            <textarea id="description" name="description" rows="3" placeholder="Internal note..."></textarea>
                        </div>
                        <button type="submit" class="btn" id="addAssetBtn">Upload Asset</button>
                    </form>
                </div>
                <div class="table-container">
                    <h2>Existing Banner Assets</h2>
                    <div id="bannerAssetsGrid">
                        <!-- Asset cards will be dynamically inserted here -->
                    </div>
                </div>
            </div>
        </div>
        
        <div id="settings" class="page-content">
            <div class="table-container">
                <h2>Settings</h2>
                <div class="settings-layout">
                    <div class="profile-pic-container">
                        <img src="<?php echo $adminProfilePic; ?>" alt="Admin Profile" id="settingsAdminPic">
                        <div class="view-pic-overlay">View Picture</div>
                    </div>
                    <form id="settingsForm">
                        <div class="form-group">
                            <label for="adminNameInput">Admin Name</label>
                            <input type="text" id="adminNameInput" name="adminName" value="<?php echo $adminUsername; ?>" required>
                        </div>
                        <div class="form-group">
                           <label for="adminProfilePicInput">Change Profile Picture</label>
                           <input type="file" id="adminProfilePicInput" name="profilePic" accept="image/*">
                        </div>
                        <button type="submit" class="btn">Save Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ALL YOUR ORIGINAL MODAL HTML IS PRESERVED HERE -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2 id="modalTitle">Add New Product</h2>
            <form id="productForm" enctype="multipart/form-data">
                <input type="hidden" id="editProductId" name="editProductId">
                <div class="form-group"><label for="productName">Product Name</label><input type="text" id="productName" name="productName" required></div>
                <div class="form-group"><label for="productCategory">Category</label><select id="productCategory" name="productCategory" required><option value="Men">Men</option><option value="Women">Women</option><option value="Unisex" selected>Unisex</option></select></div>
                
                <!-- START: MODIFICATION FOR DISCOUNT -->
                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label for="productPrice">Price (₹)</label>
                        <input type="number" id="productPrice" name="productPrice" min="0" max="500000" step="1" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="productDiscount">Discount (%)</label>
                        <input type="number" id="productDiscount" name="productDiscount" min="0" max="100" value="0" step="1">
                    </div>
                </div>
                <!-- END: MODIFICATION FOR DISCOUNT -->

                <div class="form-group"><label for="productSection">Display Section on Homepage</label><select id="productSection" name="productSection" required><option value="main_grid" selected>Main Product Grid</option><option value="new_arrivals">New Arrivals Carousel</option><option value="latest_trend">Latest Trend Carousel</option><option value="best_seller">Best Seller Carousel</option><option value="avenger_edition">Avenger Edition Carousel</option><option value="anime_edition">Anime Edition Carousel</option><option value="none">Don't display on homepage</option></select></div>
                <div class="form-group"><label for="productDescription">Description</label><textarea id="productDescription" name="productDescription" rows="4"></textarea></div>
                <div style="display: flex; gap: 20px;"><div class="form-group" style="flex: 1;"><label for="productFabric">Fabric</label><input type="text" id="productFabric" name="productFabric"></div><div class="form-group" style="flex: 1;"><label for="productGsm">GSM (e.g., 180)</label><input type="number" id="productGsm" name="productGsm"></div></div>
                <div style="display: flex; gap: 20px;"><div class="form-group" style="flex: 1;"><label for="productFit">Fit</label><input type="text" id="productFit" name="productFit"></div><div class="form-group" style="flex: 1;"><label for="productSleeve">Sleeve</label><input type="text" id="productSleeve" name="productSleeve"></div></div>
                <div style="display: flex; gap: 20px;"><div class="form-group" style="flex: 1;"><label for="productNeck">Neck</label><input type="text" id="productNeck" name="productNeck"></div><div class="form-group" style="flex: 1;"><label for="productOrigin">Country of Origin</label><input type="text" id="productOrigin" name="productOrigin"></div></div>
                <div class="form-group"><label for="productCare">Care Instructions</label><textarea id="productCare" name="productCare" rows="3"></textarea></div>
                <div class="form-group">
                    <label for="productImageFile">Product Images (Max 4). Required for new products.</label>
                    <input type="file" id="productImageFile" name="productImageFile[]" accept="image/*" multiple>
                    <div id="imagePreviewContainer"></div>
                </div>
                <div class="form-group">
                    <label>Parallax Hover Thumbnail (Optional)</label>
                    <p class="instructions">
                        For the pop-out hover effect. <strong>Tip:</strong> Use a background image around 600x800px and optimize it.
                    </p>
                    <div style="display: flex; gap: 20px; margin-top: 10px;">
                        <div style="flex: 1;">
                            <label for="parallaxBgImage">Background Image</label>
                            <input type="file" id="parallaxBgImage" name="parallaxBgImage" accept="image/*">
                            <input type="hidden" name="removeParallaxBg" id="removeParallaxBg" value="0">
                            <div class="image-preview-wrapper">
                                <button type="button" class="remove-image-btn" id="removeParallaxBgBtn" title="Remove Background Image">&times;</button>
                                <div id="parallaxBgPreview"></div>
                            </div>
                        </div>
                        <div style="flex: 1;">
                            <label for="parallaxFgImage">Foreground Image (Pop-out)</label>
                            <input type="file" id="parallaxFgImage" name="parallaxFgImage" accept="image/png, image/webp">
                            <input type="hidden" name="removeParallaxFg" id="removeParallaxFg" value="0">
                            <div class="image-preview-wrapper">
                                 <button type="button" class="remove-image-btn" id="removeParallaxFgBtn" title="Remove Foreground Image">&times;</button>
                                <div id="parallaxFgPreview"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn" id="formSubmitBtn">Add Product</button>
            </form>
        </div>
    </div>
    
    
    
    <!-- NEW PROMO CODE MODAL -->
    <div id="promoCodeModal" class="modal">
        <div class="modal-content" style="max-width: 500px;">
            <span class="close-btn">&times;</span>
            <h2 id="promoCodeModalTitle">Add New Promo Code</h2>
            <form id="promoCodeForm">
                <input type="hidden" id="editPromoCodeId" name="editPromoCodeId">
                <div class="form-group">
                    <label for="promoCodeInput">Promo Code</label>
                    <input type="text" id="promoCodeInput" name="promo_code" required placeholder="e.g., SUMMER25">
                </div>
                <div class="form-group">
                    <label for="promoCodeDiscount">Discount (%)</label>
                    <input type="number" id="promoCodeDiscount" name="discount_percentage" min="1" max="100" step="1" required>
                </div>
                <button type="submit" class="btn" id="promoCodeFormSubmitBtn">Add Code</button>
            </form>
        </div>
    </div>

    
    
    
    <div id="orderDetailsModal" class="modal"><div class="modal-content"><span class="close-btn">&times;</span><h2>Order Details</h2><div id="orderDetailsContent"></div></div></div>
    <div id="viewImageModal" class="modal"><span class="close-btn">&times;</span><img class="modal-content-image" id="largeProfilePic"></div>

<script>
   document.addEventListener('DOMContentLoaded', function() {
        // --- 1. DOM ELEMENT SELECTORS ---
        const navLinks = document.querySelectorAll('.nav-link');
        const pages = document.querySelectorAll('.page-content');
        const pageTitle = document.getElementById('page-title');
        const logoutBtn = document.getElementById('logoutBtn');
        const allModals = document.querySelectorAll('.modal');
        const closeButtons = document.querySelectorAll('.close-btn');
        const addProductBtn = document.getElementById('addProductBtn');
        const productModal = document.getElementById('productModal');
        const productForm = document.getElementById('productForm');
        const productTableBody = document.getElementById('productTable').getElementsByTagName('tbody')[0];
        const productImageFile = document.getElementById('productImageFile');
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        const modalTitle = document.getElementById('modalTitle');
        const formSubmitBtn = document.getElementById('formSubmitBtn');
        const ordersTableBody = document.getElementById('ordersTable').getElementsByTagName('tbody')[0];
        const orderDetailsModal = document.getElementById('orderDetailsModal');
        const orderDetailsContent = document.getElementById('orderDetailsContent');

        const themeCheckbox = document.getElementById('theme-checkbox');
        const productSearchInput = document.getElementById('productSearch');
        const orderSearchInput = document.getElementById('orderSearch');
       
        const templatesTableBody = document.getElementById('templatesTable').getElementsByTagName('tbody')[0];
        new Sortable(templatesTableBody, {
        handle: '.drag-handle',
        animation: 150,
        onEnd: function (evt) {
            
            const rows = Array.from(templatesTableBody.querySelectorAll('tr'));
            const orderedIds = rows.map(row => row.getAttribute('data-id'));
            const formData = new FormData();
            formData.append('action', 'updateTemplateOrder');
            orderedIds.forEach(id => formData.append('order[]', id));
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') {
                    showToast('Template order saved!', 'success');
                } else {
                    throw new Error(result.message);
                }
            })
            .catch(error => {
                console.error('Error updating template order:', error);
                showToast('Could not save the new order.', 'error');
            });
        }
    });
        const searchContainers = { products: document.getElementById('productSearchContainer'), orders: document.getElementById('orderSearchContainer'), };
        const totalRevenueStatEl = document.getElementById('totalRevenueStat');
        const totalOrdersStatEl = document.getElementById('totalOrdersStat');
        const newCustomersStatEl = document.getElementById('newCustomersStat');
        const pendingOrdersStatEl = document.getElementById('pendingOrdersStat');
        const recentTransactionsTbody = document.getElementById('recentTransactionsTbody');
        const editProductIdInput = document.getElementById('editProductId');
        const parallaxBgInput = document.getElementById('parallaxBgImage');
        const parallaxFgInput = document.getElementById('parallaxFgImage');
        const parallaxBgPreview = document.getElementById('parallaxBgPreview');
        const parallaxFgPreview = document.getElementById('parallaxFgPreview');
        const removeParallaxBgBtn = document.getElementById('removeParallaxBgBtn');
        const removeParallaxFgBtn = document.getElementById('removeParallaxFgBtn');
        const removeParallaxBgInput = document.getElementById('removeParallaxBg');
        const removeParallaxFgInput = document.getElementById('removeParallaxFg');
        const addTemplateBtn = document.getElementById('addTemplateBtn');
        
        // [ADDITION] New selectors for banner assets page
        const bannerAssetsGrid = document.getElementById('bannerAssetsGrid');
        const bannerAssetForm = document.getElementById('bannerAssetForm');
        const addAssetBtn = document.getElementById('addAssetBtn');
        
        // ========== START: PROMO CODE SELECTORS ==========
        const addPromoCodeBtn = document.getElementById('addPromoCodeBtn');
        const promoCodeModal = document.getElementById('promoCodeModal');
        const promoCodeForm = document.getElementById('promoCodeForm');
        const promoCodeTableBody = document.getElementById('promoCodeTableBody');
        const promoCodeModalTitle = document.getElementById('promoCodeModalTitle');
        const editPromoCodeIdInput = document.getElementById('editPromoCodeId');
        const promoCodeFormSubmitBtn = document.getElementById('promoCodeFormSubmitBtn');
        // ========== END: PROMO CODE SELECTORS ==========
        
        //here
       // The div where we'll show the orders
        let allOrders = []; // A single array to hold ALL orders
        const CUSTOM_ORDER_API_URL = "https://lightpink-dragonfly-628120.hostingersite.com/";
        // --- 2. CORE & UTILITY FUNCTIONS (Your original, complete functions) ---
        const closeModal = () => allModals.forEach(modal => modal.style.display = "none");
        
        async function loadAndDisplayOrders()  {
            if (allOrders.length > 0) {
        return; 
    }

    const ordersTableBody = document.getElementById('ordersTableBody');
    showTableSkeleton(ordersTableBody, 6); // Show loading state (6 columns)

    try {
        // 2. Fetch data ONLY from your custom orders endpoint
        const response = await fetch(`${CUSTOM_ORDER_API_URL}model_back.php?action=getAdminOrders`);
        if (!response.ok) {
            throw new Error(`Server error: ${response.status}`);
        }
        
        // 3. Store the data in our global variable
        allOrders = await response.json();

        // 4. Call the function to render the data into the table
        renderOrders(allOrders);

    } catch (error) {
        console.error('Error fetching orders:', error);
        ordersTableBody.innerHTML = '<tr><td colspan="6" style="text-align:center; color: var(--danger-color);">Error loading orders.</td></tr>';
    }
}

    // Add this inside your DOMContentLoaded event listener
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-preview-btn')) {
            const imageId = e.target.getAttribute('data-image-id');
            e.target.closest('.image-preview-item').remove();
            
            // Mark this image for deletion when form is submitted
            const deleteInput = document.createElement('input');
            deleteInput.type = 'hidden';
            deleteInput.name = 'deleteImages[]';
            deleteInput.value = imageId;
            productForm.appendChild(deleteInput);
        }
    });

// --- NEW: Function to render the fetched data into the table ---
function renderOrders(ordersData) {
    const ordersTableBody = document.getElementById('ordersTableBody');
    ordersTableBody.innerHTML = ''; // Clear skeleton or old data

    if (ordersData.length === 0) {
        ordersTableBody.innerHTML = '<tr><td colspan="6" style="text-align:center;">No orders found.</td></tr>';
        return;
    }

    ordersData.forEach(order => {
        const row = document.createElement('tr');
        // Add data-attributes to identify the order and its type later
        row.setAttribute('data-id', order.model_Id);
        row.setAttribute('data-type', 'Custom'); // We know these are all Custom

        row.innerHTML = `
           <td>#${order.model_Id}</td>
    <td>${order.user_name}</td>
    <td>${new Date(order.created_at).toLocaleDateString('en-GB')}</td>
    <td>₹${parseFloat(order.price).toLocaleString('en-IN', { minimumFractionDigits: 2 })}</td>
    <td><span class="status-badge pending">Pending</span></td>
    <td class="action-icons">
        <!-- CORRECTED: Added data-action="view" -->
        <i class="fas fa-eye" data-action="view" title="View Details"></i>
        
        <!-- CORRECTED: Added the delete icon with data-action="delete" -->
        <i class="fas fa-trash-alt" data-action="delete" title="Delete Order"></i>
    </td>`;
        
        ordersTableBody.appendChild(row);
    });
        }
        
    function renderCustomOrderDetail(order) {
    if (!order) return `<p>Error: Order data could not be found.</p>`;

    let textDetailsHtml = '';
    let hasTextDecals = false;
    try {
        const modelData = JSON.parse(order.model);
        const textDecals = modelData.decals.filter(decal => decal.type === 'Text' && decal.source);
        
        if (textDecals.length > 0) {
            hasTextDecals = true;
            textDetailsHtml = `
                <h3 class="section-title">Text Content</h3>
                <ul class="text-decal-list">
                    ${textDecals.map(decal => {
                        const style = decal.textStyle || {};
                        const fontFamily = style.fontFamily || 'Arial';
                        const color = style.color || '#000000';
                        return `<li class="text-decal-item" style="font-family: '${fontFamily}', sans-serif; color: ${color};">${decal.source}</li>`;
                    }).join('')}
                </ul>`;
        } else {
             textDetailsHtml = `<h3 class="section-title">Text Content</h3><p>No text items were included in this design.</p>`;
        }
    } catch (e) {
        console.error("Could not parse model JSON for order #" + order.model_Id, e);
        textDetailsHtml = `<h3 class="section-title">Text Content</h3><p style="color: var(--danger-color);">Could not read the design data.</p>`;
    }

    const price = parseFloat(order.price).toLocaleString('en-IN', { minimumFractionDigits: 2 });
    const formattedDate = new Date(order.created_at).toLocaleString('en-GB', { dateStyle: 'long', timeStyle: 'short' });

    return `
        <div class="order-details-layout">
            <div class="details-card">
                <h3>Order Details</h3>
                <div class="detail-item"><strong>Customer:</strong> ${order.user_name}</div>
                <div class="detail-item"><strong>User ID:</strong> ${order.user_Id}</div>
                <div class="detail-item"><strong>Order Date:</strong> ${formattedDate}</div>
                <div class="detail-item"><strong>Price:</strong> ₹${price}</div>
                <div class="detail-item"><strong>Size:</strong> ${order.size}</div>
                ${textDetailsHtml}
            </div>
            <div class="preview-card">
                <h3>Assets</h3>
                <img src="${CUSTOM_ORDER_API_URL}${order.photo_path}" alt="Design Preview">
                <div class="download-actions">
                    <button class="btn" id="download-images-btn" data-order-id="${order.model_Id}"><i class="fas fa-images"></i> Download Images</button>
                    ${hasTextDecals ? `<button class="btn btn-secondary" id="download-text-btn" data-order-id="${order.model_Id}"><i class="fas fa-file-alt"></i> Download Text (.txt)</button>` : ''}
                    <a href="${CUSTOM_ORDER_API_URL}${order.model_path}" class="btn" download><i class="fas fa-cube"></i> Download 3D Model (.glb)</a>
                </div>
            </div>
        </div>`;
}

/**
 * Handles downloading all image decals from a custom order.
 * @param {string} orderId The ID of the order.
 */
async function handleDownloadImages(orderId) {
    const order = allOrders.find(o => o.model_Id == orderId);
    if (!order || !order.model) return showToast("Error: Could not find order data.", "error");

    try {
        const modelData = JSON.parse(order.model);
        const imageUrls = (modelData.decals || [])
            .filter(decal => (decal.type === 'Image' || decal.type === 'Custom') && decal.source)
            .map(decal => decal.source);

        if (imageUrls.length === 0) return showToast("No downloadable images were found.", "error");

        showToast(`Found ${imageUrls.length} image(s). Download(s) starting...`, "success");

        for (const url of imageUrls) {
            try {
                const response = await fetch(url);
                if (!response.ok) throw new Error(`Server responded with status ${response.status}`);
                const blob = await response.blob();
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = window.URL.createObjectURL(blob);
                a.download = `order_${orderId}_${url.split('/').pop()}`;
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(a.href);
                document.body.removeChild(a);
            } catch (fetchError) {
                console.error(`Could not download image from ${url}:`, fetchError);
            }
        }
    } catch (e) {
        showToast("Error: Design data seems corrupted.", "error");
    }
}

/**
 * Handles creating and downloading a .txt file of all text decals.
 * @param {string} orderId The ID of the order.
 */
function handleDownloadText(orderId) {
    const order = allOrders.find(o => o.model_Id == orderId);
    if (!order || !order.model) return showToast("Error: Could not find order data.", "error");

    try {
        const modelData = JSON.parse(order.model);
        const textDecals = modelData.decals.filter(decal => decal.type === 'Text' && decal.source);
        if (textDecals.length === 0) return showToast("No text items to download.", "error");

        const textContent = textDecals.map((decal, index) => {
            const style = decal.textStyle || {};
            return `--- Item ${index + 1} ---\nText: "${decal.source}"\nFont: ${style.fontFamily || 'Default'}\nColor: ${style.color || 'Default'}\n`;
        }).join('\n');

        const blob = new Blob([textContent], { type: 'text/plain;charset=utf-8' });
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = window.URL.createObjectURL(blob);
        a.download = `order_${orderId}_text.txt`;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(a.href);
        document.body.removeChild(a);
    } catch (e) {
        showToast("An error occurred while preparing the text file.", "error");
    }
}


    
    const menuToggleBtn = document.getElementById('menu-toggle-btn');
const sidebar = document.querySelector('.sidebar');

// Create an overlay div
const overlay = document.createElement('div');
overlay.className = 'sidebar-overlay';
document.body.appendChild(overlay);

menuToggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('sidebar-visible');
    overlay.classList.toggle('active');
});

overlay.addEventListener('click', () => {
    sidebar.classList.remove('sidebar-visible');
    overlay.classList.remove('active');
});

        
        //end

        function showToast(message, type = 'success') {
            const toastContainer = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-times-circle'}"></i> ${message}`;
            toastContainer.appendChild(toast);
            setTimeout(() => toast.remove(), 5000);
        }

        function showTableSkeleton(tableBody, columns, rows = 5) {
            let skeletonHTML = '';
            for (let i = 0; i < rows; i++) {
                skeletonHTML += '<tr>';
                for (let j = 0; j < columns; j++) {
                    skeletonHTML += `<td><div class="skeleton ${j === 0 ? 'skeleton-avatar' : 'skeleton-text'}"></div></td>`;
                }
                skeletonHTML += '</tr>';
            }
            tableBody.innerHTML = skeletonHTML;
        }
        
        function animateCountUp() {
            const counters = document.querySelectorAll('.dashboard-cards h3[data-target]');
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                counter.innerText = '0';
                const updateCount = () => {
                    const count = +counter.innerText.replace(/,/g, '');
                    const increment = Math.max(1, target / 150);
                    if (count < target) {
                        const newCount = Math.min(target, Math.ceil(count + increment));
                        counter.innerText = newCount.toLocaleString('en-IN');
                        requestAnimationFrame(updateCount);
                    } else {
                        counter.innerText = parseFloat(target).toLocaleString('en-IN', {
                            maximumFractionDigits: 2,
                            minimumFractionDigits: (target % 1 !== 0) ? 2 : 0
                        });
                    }
                };
                updateCount();
            });
        }

        // --- 3. DATA FETCHING & DISPLAY FUNCTIONS ---
        async function fetchAndDisplayDashboardData() {
            showTableSkeleton(recentTransactionsTbody, 5, 5);
            try {
                const [statsResponse, transactionsResponse] = await Promise.all([
                    fetch('api.php?action=fetchDashboardStats'),
                    fetch('api.php?action=fetchRecentTransactions')
                ]);
                const statsResult = await statsResponse.json();
                
                if (statsResult.status === 'success') {
                    const stats = statsResult.stats;
                    totalRevenueStatEl.setAttribute('data-target', stats.totalRevenue);
                    totalOrdersStatEl.setAttribute('data-target', stats.totalOrders);
                    newCustomersStatEl.setAttribute('data-target', stats.newCustomers);
                    pendingOrdersStatEl.setAttribute('data-target', stats.pendingOrders);
                    animateCountUp();
                } else {
                    showToast(statsResult.message || 'Could not load dashboard stats.', 'error');
                }
                const transactions = await transactionsResponse.json();
                console.log(transactions);
                recentTransactionsTbody.innerHTML = '';
                if (transactions.length === 0) {
                    recentTransactionsTbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">No recent transactions found.</td></tr>';
                } else {
                    transactions.forEach(tx => {
                        const row = document.createElement('tr');
                        const orderId = `#ORD${String(tx.id).padStart(3, '0')}`;
                        const amount = `₹${parseFloat(tx.amount).toLocaleString('en-IN', { minimumFractionDigits: 2 })}`;
                        const date = new Date(tx.order_date).toLocaleDateString('en-GB');
                        row.innerHTML = `<td>${orderId}</td><td>${tx.customer_name}</td><td>${date}</td><td>${amount}</td><td>${tx.status}</td>`;
                        recentTransactionsTbody.appendChild(row);
                    });
                }
            } catch (error) {
                console.error('Error fetching dashboard data:', error);
                showToast('A server error occurred while loading dashboard data.', 'error');
                recentTransactionsTbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Error loading transactions.</td></tr>';
            }
        }

        async function fetchAndDisplayProducts() {
            showTableSkeleton(productTableBody, 5);
            try {
                const response = await fetch('api.php?action=fetchProducts');
                const products = await response.json();
                productTableBody.innerHTML = '';
                if (products.length === 0) {
                    productTableBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">No products found. Add one!</td></tr>';
                } else {
                    products.forEach(product => productTableBody.appendChild(createProductRow(product)));
                }
            } catch (error) {
                console.error('Error fetching products:', error);
                productTableBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Error loading products.</td></tr>';
            }
        }

        function createProductRow(product) {
            const row = document.createElement('tr');
            row.setAttribute('data-id', product.id);
            const primaryImage = product.image_path || 'images/placeholder.png';
            
            let priceHTML;
            const price = parseFloat(product.price);
            const discount = parseInt(product.discount, 10);

            if (discount > 0) {
                const discountedPrice = price - (price * discount / 100);
                priceHTML = `
                    <span style="text-decoration: line-through; color: #888;">₹${price.toLocaleString('en-IN', { minimumFractionDigits: 2 })}</span><br>
                    <strong style="color: var(--success-color);">₹${discountedPrice.toLocaleString('en-IN', { minimumFractionDigits: 2 })}</strong>
                `;
            } else {
                priceHTML = `₹${price.toLocaleString('en-IN', { minimumFractionDigits: 2 })}`;
            }

            row.innerHTML = `
                <td><img src="${primaryImage}" alt="${product.name}" class="product-image"></td>
                <td data-searchable>${product.name}</td>
                <td data-searchable>${product.category}</td>
                <td>${priceHTML}</td>
                <td class="action-icons">
                    <i class="fas fa-edit" title="Edit Product"></i>
                    <i class="fas fa-trash-alt" title="Delete Product"></i>
                </td>`;
            return row;
        }

       async function fetchAndDisplayPromoCodes() {
    showTableSkeleton(promoCodeTableBody, 3);
    try {
        // FIX 1: Corrected the action name to 'fetchPromoCodes'
        const response = await fetch('promo_codeAPI.php?action=fetchPromoCodes');
        const result = await response.json(); // Get the whole object

        promoCodeTableBody.innerHTML = ''; 

        // FIX 2: Check the status and get the array from inside the result object
        if (result.status === 'success') {
            const promoCodes = result.promo_codes; // This is the actual array
            if (promoCodes.length === 0) {
                promoCodeTableBody.innerHTML = '<tr><td colspan="3" style="text-align:center;">No promo codes found. Add one!</td></tr>';
            } else {
                promoCodes.forEach(code => promoCodeTableBody.appendChild(createPromoCodeRow(code)));
            }
        } else {
            throw new Error(result.message || 'Failed to fetch promo codes from API.');
        }
    } catch (error) {
        console.error('Error fetching promo codes:', error);
        promoCodeTableBody.innerHTML = `<tr><td colspan="3" style="text-align:center; color: var(--danger-color);">${error.message}</td></tr>`;
    }
}

        function createPromoCodeRow(promoCode) {
            const row = document.createElement('tr');
            row.setAttribute('data-id', promoCode.id);
            row.innerHTML = `
                <td>${promoCode.promo_code}</td>
                <td>${promoCode.discount_percentage}%</td>
                <td class="action-icons">
                    <i class="fas fa-edit" title="Edit Promo Code"></i>
                    <i class="fas fa-trash-alt" title="Delete Promo Code"></i>
                </td>`;
            return row;
        }
        // ========== END: PROMO CODE FETCH AND DISPLAY LOGIC ==========
        
        async function fetchAndDisplayTemplates() {
            showTableSkeleton(templatesTableBody, 4);
            try {
                const response = await fetch('api.php?action=fetchAllTemplatesForAdmin');
                const templates = await response.json();
                templatesTableBody.innerHTML = '';
                if (templates.length === 0) {
                    templatesTableBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">No templates created yet.</td></tr>';
                } else {
                    templates.forEach(template => templatesTableBody.appendChild(createTemplateRow(template)));
                }
            } catch (error) {
                console.error('Error fetching templates:', error);
                templatesTableBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Error loading templates.</td></tr>';
            }
        }

        function createTemplateRow(template) {
                const row = document.createElement('tr');
                row.setAttribute('data-id', template.id);
                const previewImage = template.preview_image_url || 'images/placeholder.png';
                const statusBadge = template.is_published == 1 
                    ? `<span style="color: var(--success-color); font-weight: 600;">Published</span>` 
                    : `<span style="color: #888;">Draft</span>`;
                
                const publishIcon = template.is_published == 1 ? 'fa-times-circle' : 'fa-check-circle';
                const publishTitle = template.is_published == 1 ? 'Unpublish' : 'Publish';
            
                row.innerHTML = `
                    <td class="drag-handle" style="cursor: grab; text-align: center; color: #aaa;"><i class="fas fa-grip-lines"></i></td>
                    <td><img src="${previewImage}" alt="${template.name}" class="product-image"></td>
                    <td data-searchable>${template.name}</td>
                    <td>${statusBadge}</td>
                    <td class="action-icons">
                        <i class="fas ${publishIcon}" data-action="toggle" title="${publishTitle}"></i>
                        <i class="fas fa-trash-alt" data-action="delete" title="Delete Template"></i>
                    </td>`;
                return row;
            }
        
        async function fetchAndDisplayBannerAssets() {
            bannerAssetsGrid.innerHTML = '<p>Loading assets...</p>';
            try {
                const response = await fetch('bannerAPI.php?action=fetchBannerAssets');
                const assets = await response.json();
                bannerAssetsGrid.innerHTML = '';
                if (assets.status === 'error') throw new Error(assets.message);
                if (assets.length === 0) {
                    bannerAssetsGrid.innerHTML = '<p>No banner assets found. Upload one to get started!</p>';
                } else {
                    assets.forEach(asset => bannerAssetsGrid.appendChild(createBannerAssetCard(asset)));
                }
            } catch (error) {
                console.error('Error fetching banner assets:', error);
                bannerAssetsGrid.innerHTML = '<p>Error loading assets. Please try again.</p>';
                showToast(error.message || 'Failed to fetch assets.', 'error');
            }
        }
        
        function createBannerAssetCard(asset) {
            const card = document.createElement('div');
            card.className = 'asset-card';
            card.setAttribute('data-id', asset.id);
            let previewHTML = (asset.asset_type === 'video')
                ? `<video src="${asset.file_path}" muted loop playsinline></video>`
                : `<img src="${asset.file_path}" alt="${asset.alt_text}">`;

            card.innerHTML = `
                <div class="asset-preview">${previewHTML}</div>
                <div class="asset-info">
                    <p><strong>Key:</strong> ${asset.asset_key}</p>
                    <p class="file-path">${asset.file_path}</p>
                </div>
                <button class="delete-asset-btn" title="Delete Asset">&times;</button>`;
            return card;
        }

        // --- 4. EVENT LISTENERS ---
        fetchAndDisplayDashboardData();
        fetchAndDisplayProducts();
        fetchAndDisplayPromoCodes(); // Fetch promo codes on initial load
        fetchAndDisplayTemplates();
        fetchAndDisplayBannerAssets();
       
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                if (!this.hasAttribute('data-page')) return; 
                
                if (this.classList.contains('external-link')) return;
                e.preventDefault();
                navLinks.forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
                const pageId = this.getAttribute('data-page');
                pages.forEach(page => page.classList.toggle('active', page.id === pageId));
                pageTitle.textContent = this.textContent.trim();
                
                // Toggle visibility of action buttons based on the current page
                addProductBtn.style.display = (pageId === 'products') ? 'inline-flex' : 'none';
                addPromoCodeBtn.style.display = (pageId === 'promocodes') ? 'inline-flex' : 'none';
                addTemplateBtn.style.display = (pageId === 'templates') ? 'inline-flex' : 'none';

                if (pageId === 'orders') {
                     loadAndDisplayOrders();
                }
                Object.keys(searchContainers).forEach(key => {
                    if (searchContainers[key]) searchContainers[key].style.display = (key === pageId) ? 'block' : 'none';
                });
                // Add this to the navLinks click event handler
            if (pageId === 'newsletter') {
                fetchProductsForNewsletter();
                
                // Hide other page-specific elements
                addProductBtn.style.display = 'none';
                addPromoCodeBtn.style.display = 'none';
                addTemplateBtn.style.display = 'none';
                
                // Hide search containers
                Object.keys(searchContainers).forEach(key => {
                    if (searchContainers[key]) searchContainers[key].style.display = 'none';
                });
            }
            });
        });



        closeButtons.forEach(btn => btn.addEventListener('click', closeModal));
        window.addEventListener('click', (e) => { if (e.target.classList.contains('modal')) closeModal(); });
        logoutBtn.addEventListener('click', function(e) { if (!confirm('Are you sure you want to logout?')) e.preventDefault(); });

        addProductBtn.addEventListener('click', () => {
            productForm.reset();
            editProductIdInput.value = '';
            modalTitle.textContent = 'Add New Product';
            formSubmitBtn.textContent = 'Add Product';
            imagePreviewContainer.innerHTML = '';
            parallaxBgPreview.innerHTML = '';
            parallaxFgPreview.innerHTML = '';
            removeParallaxBgBtn.style.display = 'none';
            removeParallaxFgBtn.style.display = 'none';
            removeParallaxBgInput.value = '0';
            removeParallaxFgInput.value = '0';
            productImageFile.required = true;
            productModal.style.display = 'block';
        });
        
        // ========== START: PROMO CODE MODAL AND FORM LISTENERS ==========
        addPromoCodeBtn.addEventListener('click', () => {
            promoCodeForm.reset();
            editPromoCodeIdInput.value = '';
            promoCodeModalTitle.textContent = 'Add New Promo Code';
            promoCodeFormSubmitBtn.textContent = 'Add Code';
            promoCodeModal.style.display = 'block';
        });

        promoCodeForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            promoCodeFormSubmitBtn.textContent = 'Saving...';
            promoCodeFormSubmitBtn.disabled = true;

            const formData = new FormData(this);
            const isEditing = !!editPromoCodeIdInput.value;
            formData.append('action', isEditing ? 'updatePromoCode' : 'addPromoCode');

            try {
                const response = await fetch('promo_codeAPI.php', { method: 'POST', body: formData });
                const result = await response.json();
                if (result.status === 'success') {
                    closeModal();
                    showToast(result.message, 'success');
                    fetchAndDisplayPromoCodes(); // Refresh the table
                } else {
                    throw new Error(result.message || 'An unknown error occurred.');
                }
            } catch (error) {
                showToast('Error: ' + error.message, 'error');
            } finally {
                promoCodeFormSubmitBtn.textContent = isEditing ? 'Save Changes' : 'Add Code';
                promoCodeFormSubmitBtn.disabled = false;
            }
        });
    
        productForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            formSubmitBtn.textContent = 'Saving...';
            formSubmitBtn.disabled = true;

            // This single line correctly gets all form data, including multiple files.
            const formData = new FormData(this); 
            
            const isEditing = !!document.getElementById('editProductId').value;
            formData.set('action', isEditing ? 'updateProduct' : 'addProduct');

            try {
                const response = await fetch('api.php', { method: 'POST', body: formData });
                const result = await response.json();
                if (result.status === 'success') {
                    closeModal();
                    showToast(result.message, 'success');
                    fetchAndDisplayProducts();
                } else {
                    showToast('Error: ' + (result.message || 'Unknown error.'), 'error');
                }
            } catch (error) {
                showToast('A client-side error occurred: ' + error.message, 'error');
            } finally {
                formSubmitBtn.textContent = isEditing ? 'Save Changes' : 'Add Product';
                formSubmitBtn.disabled = false;
            }
        });
       
        function populateProductForm(productData) {
            productForm.reset();
            editProductIdInput.value = productData.id;
            document.getElementById('productName').value = productData.name;
            document.getElementById('productCategory').value = productData.category;
            document.getElementById('productPrice').value = productData.price;
            document.getElementById('productDiscount').value = productData.discount || 0;
            document.getElementById('productSection').value = productData.display_section;
            document.getElementById('productDescription').value = productData.description;
            document.getElementById('productFabric').value = productData.fabric;
            document.getElementById('productGsm').value = productData.gsm;
            document.getElementById('productFit').value = productData.fit;
            document.getElementById('productSleeve').value = productData.sleeve;
            document.getElementById('productNeck').value = productData.neck;
            document.getElementById('productOrigin').value = productData.origin;
            document.getElementById('productCare').value = productData.care;
    
    imagePreviewContainer.innerHTML = '';
    if (productData.images && productData.images.length > 0) {
        productData.images.forEach((img, index) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'image-preview-item';
            wrapper.innerHTML = `
                <img src="${img.image_path}" class="preview-image">
                <input type="radio" name="primaryImageIndex" value="${img.id}" class="primary-selector" ${img.is_primary == 1 ? 'checked' : ''} title="Set as primary">
                <button type="button" class="remove-preview-btn" data-image-id="${img.id}" data-is-new="false">&times;</button>
            `;
            imagePreviewContainer.appendChild(wrapper);
        });
    }
            
            parallaxBgPreview.innerHTML = '';
            parallaxFgPreview.innerHTML = '';
            removeParallaxBgBtn.style.display = 'none';
            removeParallaxFgBtn.style.display = 'none';
            removeParallaxBgInput.value = '0';
            removeParallaxFgInput.value = '0';
            if (productData.parallax_bg_path) {
                parallaxBgPreview.innerHTML = `<img src="${productData.parallax_bg_path}" class="preview-image">`;
                removeParallaxBgBtn.style.display = 'flex';
            }
            if (productData.parallax_fg_path) {
                parallaxFgPreview.innerHTML = `<img src="${productData.parallax_fg_path}" class="preview-image">`;
                removeParallaxFgBtn.style.display = 'flex';
            }

            modalTitle.textContent = 'Edit Product';
            formSubmitBtn.textContent = 'Save Changes';
            productImageFile.required = false;
            productModal.style.display = 'block';
        }
        
        // ========== START: PROMO CODE FORM POPULATION FUNCTION ==========
        function populatePromoCodeForm(promoCodeData) {
            promoCodeForm.reset();
            editPromoCodeIdInput.value = promoCodeData.id;
            document.getElementById('promoCodeInput').value = promoCodeData.promo_code;
            document.getElementById('promoCodeDiscount').value = promoCodeData.discount_percentage;

            promoCodeModalTitle.textContent = 'Edit Promo Code';
            promoCodeFormSubmitBtn.textContent = 'Save Changes';
            promoCodeModal.style.display = 'block';
        }
        // ========== END: PROMO CODE FORM POPULATION FUNCTION ==========

    productImageFile.addEventListener('change', function() {
    // Don't clear existing previews when adding new images
    if (this.files.length > 4) { 
        showToast("You can only upload a maximum of 4 images.", "error");
        this.value = ""; 
        return; 
    }
    
    if (this.files) {
        Array.from(this.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const wrapper = document.createElement('div');
                wrapper.className = 'image-preview-item';
                
                // Check if this is the first image being added (make it primary by default)
                const isFirstImage = imagePreviewContainer.children.length === 0;
                
                wrapper.innerHTML = `
                    <img src="${e.target.result}" class="preview-image">
                    <input type="radio" name="newPrimaryImageIndex" value="${index}" class="primary-selector" ${isFirstImage ? 'checked' : ''} title="Set as primary">
                    <button type="button" class="remove-preview-btn" data-is-new="true">&times;</button>
                `;
                imagePreviewContainer.appendChild(wrapper);
            }
            reader.readAsDataURL(file);
        });
    }
});
        
        removeParallaxBgBtn.addEventListener('click', function() {
            parallaxBgPreview.innerHTML = '';
            parallaxBgInput.value = '';
            removeParallaxBgInput.value = '1';
            this.style.display = 'none';
        });

        removeParallaxFgBtn.addEventListener('click', function() {
            parallaxFgPreview.innerHTML = '';
            parallaxFgInput.value = '';
            removeParallaxFgInput.value = '1';
            this.style.display = 'none';
        });
        
        function handleFilePreview(input, previewContainer, removeBtn, flagInput) {
            input.addEventListener('change', function() {
                if (this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        previewContainer.innerHTML = `<img src="${e.target.result}" class="preview-image">`;
                        removeBtn.style.display = 'flex';
                        flagInput.value = '0';
                    }
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }

        handleFilePreview(parallaxBgInput, parallaxBgPreview, removeParallaxBgBtn, removeParallaxBgInput);
        handleFilePreview(parallaxFgInput, parallaxFgPreview, removeParallaxFgBtn, removeParallaxFgInput);
        
        document.getElementById('orderDetailsModal').addEventListener('click', function(e) {
            const target = e.target.closest('button, a'); 
            if (!target) return;

            const orderId = target.dataset.orderId;

            if (target.id === 'download-images-btn') {
                handleDownloadImages(orderId);
            }
            
            if (target.id === 'download-text-btn') {
                handleDownloadText(orderId);
            }
        });
        
        document.querySelector('.main-content').addEventListener('click', async function(e) {
            const target = e.target;

            // --- Handler for Banner Asset Deletion ---
            if (target.classList.contains('delete-asset-btn')) {
                const card = target.closest('.asset-card');
                if (!card) return;

                const assetId = card.getAttribute('data-id');
                if (confirm('Are you sure you want to delete this asset? This cannot be undone.')) {
                    const formData = new FormData();
                    formData.append('action', 'deleteBannerAsset');
                    formData.append('id', assetId);
                    try {
                        const response = await fetch('bannerAPI.php', { method: 'POST', body: formData });
                        const result = await response.json();
                        if (result.status === 'success') {
                            showToast('Asset deleted successfully.', 'success');
                            card.style.transition = 'opacity 0.3s ease';
                            card.style.opacity = '0';
                            setTimeout(() => card.remove(), 300);
                        } else {
                            throw new Error(result.message);
                        }
                    } catch (error) {
                        showToast(error.message || 'Failed to delete asset.', 'error');
                    }
                }
                return; 
            }

            // --- Handler for Product Table Actions (Edit/Delete) ---
            if (target.closest('#productTable') && target.classList.contains('fas')) {
                const row = target.closest('tr');
                if (!row) return;
                const productId = row.getAttribute('data-id');

                if (target.classList.contains('fa-edit')) {
                     try {
                        const response = await fetch(`api.php?action=fetchSingleProduct&id=${productId}`);
                        const result = await response.json();
                        if (result.status === 'success') {
                            populateProductForm(result.product);
                        } else { showToast(result.message, 'error'); }
                    } catch (error) { showToast('Could not fetch product details.', 'error'); }
                }

                if (target.classList.contains('fa-trash-alt')) {
                    if (confirm('Are you sure you want to delete this product?')) {
                        const formData = new FormData();
                        formData.append('action', 'deleteProduct');
                        formData.append('productId', productId);
                        try {
                            const response = await fetch('api.php', { method: 'POST', body: formData });
                            const result = await response.json();
                            if (result.status === 'success') {
                                showToast('Product deleted.', 'success');
                                row.remove();
                            } else { throw new Error(result.message); }
                        } catch (error) { showToast(error.message, 'error'); }
                    }
                }
                return;
            }
            
            // ========== START: PROMO CODE TABLE ACTION HANDLER ==========
            if (target.closest('#promoCodeTable') && target.classList.contains('fas')) {
                const row = target.closest('tr');
                if (!row) return;
                const promoCodeId = row.getAttribute('data-id');

               // Handle Edit Click
if (target.classList.contains('fa-edit')) {
    try {
        const response = await fetch(`promo_codeAPI.php?action=fetchSinglePromoCode&id=${promoCodeId}`);
        const result = await response.json();
        if (result.status === 'success') {
            populatePromoCodeForm(result.promo_code);
        } else {
            showToast(result.message, 'error');
        }
    } catch (error) {
        showToast('Could not fetch promo code details.', 'error');
    }
}

                // Handle Delete Click
                if (target.classList.contains('fa-trash-alt')) {
                    if (confirm('Are you sure you want to delete this promo code?')) {
                        const formData = new FormData();
                        formData.append('action', 'deletePromoCode');
                                formData.append('id', promoCodeId); // FIX: The API expects the parameter name to be 'id'
                        try {
                            const response = await fetch('promo_codeAPI.php', { method: 'POST', body: formData });
                            const result = await response.json();
                            if (result.status === 'success') {
                                showToast('Promo code deleted.', 'success');
                                row.remove(); // Or call fetchAndDisplayPromoCodes()
                            } else {
                                throw new Error(result.message);
                            }
                        } catch (error) {
                            showToast(error.message, 'error');
                        }
                    }
                }
                return; // Action handled
            }
            // ========== END: PROMO CODE TABLE ACTION HANDLER ==========

            // --- Handler for Custom Order Table Actions (View/Delete) ---
            const actionIcon = target.closest('[data-action]');
            if (target.closest('#ordersTable') && actionIcon) {
                const row = actionIcon.closest('tr');
                if (!row) return;

                const orderId = row.dataset.id;
                const action = actionIcon.dataset.action;
                const order = allOrders.find(o => o.model_Id == orderId);

                if (!order) return showToast('Could not find order details.', 'error');

                if (action === 'view') {
                    const modalTitle = orderDetailsModal.querySelector('h2');
                    modalTitle.textContent = `Details for Order #${order.model_Id}`;
                    orderDetailsContent.innerHTML = renderCustomOrderDetail(order);
                    orderDetailsModal.style.display = 'block';
                }

                if (action === 'delete') {
                    if (confirm(`Delete order for ${order.user_name}?`)) {
                        try {
                            const response = await fetch(`${CUSTOM_ORDER_API_URL}model_back.php?action=deleteOrder&id=${orderId}`, { method: 'POST' });
                            if (!response.ok) throw new Error(`Server error: ${response.status}`);
                            const result = await response.json();
                            if (result.status === 'success') {
                                showToast(result.message, 'success');
                                allOrders = allOrders.filter(o => o.model_Id != orderId);
                                renderOrders(allOrders);
                            } else { throw new Error(result.message); }
                        } catch (error) { showToast(`Error: ${error.message}`, 'error'); }
                    }
                }
                return;
            }
    
            // --- Handler for Template Table Actions (Toggle/Delete) ---
             if (target.closest('#templatesTable') && target.classList.contains('fas')) {
                const row = target.closest('tr');
                if(!row) return;
                
                const templateId = row.dataset.id;
                const action = target.dataset.action;
                const formData = new FormData();
                formData.append('id', templateId);

                if (action === 'delete') {
                    if (!confirm('Are you sure you want to delete this template?')) return;
                    formData.append('action', 'deleteTemplate');
                    try {
                        const response = await fetch('api.php', { method: 'POST', body: formData });
                        const result = await response.json();
                        if (result.status === 'success') {
                            showToast(result.message, 'success');
                            row.remove();
                        } else { throw new Error(result.message); }
                    } catch(error) { showToast(error.message, 'error'); }
                }
                
                if (action === 'toggle') {
                    formData.append('action', 'toggleTemplateStatus');
                    try {
                        const response = await fetch('api.php', { method: 'POST', body: formData });
                        const result = await response.json();
                        if (result.status === 'success') {
                            showToast(result.message, 'success');
                            fetchAndDisplayTemplates();
                        } else { throw new Error(result.message); }
                    } catch(error) { showToast(error.message, 'error'); }
                }
                return;
            }
            
        });
        // START: Settings Page and Theme Functionality Block
        document.querySelector('.profile-pic-container').addEventListener('click', () => {
            const viewImageModal = document.getElementById('viewImageModal');
            const largeProfilePic = document.getElementById('largeProfilePic');
            largeProfilePic.src = document.getElementById('settingsAdminPic').src;
            viewImageModal.style.display = 'block';
        });
        
        document.getElementById('settingsForm').addEventListener('submit', async function(e) {
            e.preventDefault(); 
        
            const formButton = this.querySelector('button[type="submit"]');
            formButton.textContent = 'Saving...';
            formButton.disabled = true;
        
            const adminNameInput = document.getElementById('adminNameInput');
            const profilePicInput = document.getElementById('adminProfilePicInput');
            
            const formData = new FormData();
            formData.append('action', 'updateAdminSettings');
            formData.append('adminName', adminNameInput.value);
        
            if (profilePicInput.files.length > 0) {
                formData.append('profilePic', profilePicInput.files[0]);
            }
        
            try {
                const response = await fetch('api.php', { method: 'POST', body: formData });
                const result = await response.json();
        
                if (result.status === 'success') {
                    showToast('Settings updated successfully!', 'success');
                    
                    document.getElementById('adminName').textContent = adminNameInput.value;
        
                    if (result.newPicPath) {
                        const newPicWithCacheBuster = result.newPicPath + '?v=' + new Date().getTime();
                        document.getElementById('adminProfilePic').src = newPicWithCacheBuster;
                        document.getElementById('settingsAdminPic').src = newPicWithCacheBuster;
                    }
                    profilePicInput.value = '';
        
                } else {
                    throw new Error(result.message || 'An unknown error occurred.');
                }
        
            } catch (error) {
                showToast(error.message, 'error');
            } finally {
                formButton.textContent = 'Save Settings';
                formButton.disabled = false;
            }
        });
        
        function applyTheme(theme) {
            document.body.dataset.theme = theme;
            themeCheckbox.checked = (theme === 'dark');
        }
        
        const savedTheme = localStorage.getItem('theme') || 'light';
        applyTheme(savedTheme);
        
        themeCheckbox.addEventListener('change', function() {
            const newTheme = this.checked ? 'dark' : 'light';
            localStorage.setItem('theme', newTheme); 
            applyTheme(newTheme);
        });
        // END: Settings Page and Theme Functionality Block
        
        bannerAssetForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            addAssetBtn.textContent = 'Uploading...';
            addAssetBtn.disabled = true;
            const formData = new FormData(this);
            formData.append('action', 'addBannerAsset');
            try {
                const response = await fetch('bannerAPI.php', { method: 'POST', body: formData });
                const result = await response.json();
                if (result.status === 'success') {
                    showToast('Asset uploaded successfully!', 'success');
                    bannerAssetForm.reset();
                    fetchAndDisplayBannerAssets();
                } else {
                    throw new Error(result.message || 'An unknown error occurred.');
                }
            } catch (error) {
                showToast(error.message, 'error');
            } finally {
                addAssetBtn.textContent = 'Upload Asset';
                addAssetBtn.disabled = false;
            }
        });
        // Newsletter functionality
const newsletterForm = document.getElementById('newsletterForm');
const newsletterProductSelect = document.getElementById('newsletterProduct');
const sendNewsletterBtn = document.getElementById('sendNewsletterBtn');

// Function to fetch products for newsletter
async function fetchProductsForNewsletter() {
    try {
        const response = await fetch('api.php?action=fetchProductsForNewsletter');
        
        const products = await response.json();
        console.log(products);
        newsletterProductSelect.innerHTML = '<option value="" disabled selected>-- Select a Product --</option>';
        products.forEach(product => {
            const option = document.createElement('option');
            option.value = product.id;
            option.textContent = `${product.name} (₹${product.price})`;
            newsletterProductSelect.appendChild(option);
        });
    } catch (error) {
        console.error('Error fetching products for newsletter:', error);
        showToast('Error loading products', 'error');
    }
}

// Handle newsletter form submission
newsletterForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    sendNewsletterBtn.textContent = 'Sending...';
    sendNewsletterBtn.disabled = true;

    const formData = new FormData(this);
    
    try {
        const response = await fetch('newsletterAPI.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.status === 'success') {
            showToast(result.message, 'success');
            newsletterForm.reset();
        } else {
            showToast(result.message, 'error');
        }
    } catch (error) {
        console.error('Error sending newsletter:', error);
        showToast('Error sending newsletter', 'error');
    } finally {
        sendNewsletterBtn.textContent = 'Send Newsletter';
        sendNewsletterBtn.disabled = false;
    }
});
   });
</script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
</body>
</html>