<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
echo "<script>console.log('SESSION DATA: " . json_encode($_SESSION) . "');</script>";
// ==========================================================
// === START: AUTO-LOGIN LOGIC (ADD THIS CODE)            ===
// ==========================================================
// Check if the user is NOT logged in but has a "remember me" cookie
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_user'])) {
    
    // You need to connect to the database to verify the user
    require_once 'db.php'; 
    // Split the cookie value into the user's ID and the verification token
    list($user_id, $token) = explode(':', $_COOKIE['remember_user'], 2);
    if ($conn && is_numeric($user_id)) {
        // Fetch the user from the database based on the ID from the cookie
        $stmt = $conn->prepare("SELECT id, username, role, status FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        if ($user) {
            // IMPORTANT: This key MUST be the exact same one you used in Signup.php
            $secret_key = 'Your_Super_Secret_Key_Goes_Here_123!';
            // Re-create the token on the server to see if it matches the one from the cookie
            $expected_token = hash('sha256', $user['id'] . $user['username'] . $secret_key);
            // If the tokens match, the cookie is valid. Log the user in by creating the session.
            if (hash_equals($expected_token, $token)) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_status'] = $user['status'];
            }
        }
    }
}
// ==========================================================
// === END:   AUTO-LOGIN LOGIC                            ===
// ==========================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ThreadFusion</title>
  <!-- I've added Font Awesome for your icons to show up correctly -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <!-- You might want a font like Montserrat for this design -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
     :root {
            --primary-color: #2a2a72;
            --secondary-color: #4CAF50;
            --text-color: #333;
            --light-text-color: #757575;
            --border-color: #e0e0e0;
            --background-color: #fff;
            --light-grey-bg: #f5f5f5;
            --font-family: 'Montserrat', sans-serif;
            --yellow-accent: #fdd835;
            --tertiary-color: #ff9f1c;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: var(--font-family);
            color: var(--text-color);
            background-color: var(--background-color);
            line-height: 1.6;
            height: 200vh;
            margin: 0;
            padding: 0;
        }
        
        a {
            text-decoration: none;
            color: inherit;
        }
        
        .container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 30px;
        }
        /* ========== HEADER MODIFICATIONS ========== */
        .main-header {
            position: absolute; 
            top: 0;
            left: 0;
            width: 100%;
            background-color: transparent;
            padding:10px 0;
            z-index: 1000;
            transition: background-color 0.4s ease, border-color 0.4s ease, box-shadow 0.4s ease;
            color: #fff; 
        }
        .main-header.scrolled {
            position: fixed; 
            background-color: var(--background-color);
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            color: var(--primary-color);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            max-width: 1600px;
            margin: 0 auto;
        }
        .header-left, .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .logo {
            font-size: 24px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color 0.4s ease;
            color: var(--primary-color);
        }
        
       .main-header a {
           color: #F5F5F5;
           transition: color 0.4s ease;
       }
       .main-header a:hover {
           color: #2a2a72;
       }
        
        .main-header.scrolled a {
            color: var(--text-color);
        }
        .main-header.scrolled .logo {
            color: var(--primary-color);
        }
        .main-header.scrolled a:hover {
            color: #c562df; 
        }
        .main-header.scrolled .admin-button {
            color: red;
        }
        .main-nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .main-nav a {
            font-weight: 600;
            font-size: 13px;
            padding: 10px 8px;
        }
        .search-bar {
            display: flex;
            align-items: center;
            padding: 8px 12px;
            border-radius: 20px;
            background-color: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: background-color 0.4s ease, border-color 0.4s ease;
        }
        .main-header.scrolled .search-bar {
            background-color: var(--light-grey-bg);
            border-color: transparent;
        }
        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            margin-left: 10px;
            font-family: var(--font-family);
            width: 180px;
            color: #fff; 
            transition: color 0.4s ease;
        }
        
        .main-header.scrolled .search-bar input {
            color: var(--text-color);
        }
        
        .search-bar input::placeholder {
            color: #eee;
            opacity: 1; 
            transition: color 0.4s ease;
        }
        .main-header.scrolled .search-bar input::placeholder {
             color: var(--light-text-color);
        }
        .user-actions { 
            display: flex; 
            align-items: center; 
            gap: 15px;
            position: relative;
        }
        .user-actions .action-link { 
            font-size: 13px; 
            font-weight: 600; 
        }
        .user-actions .action-icon { 
            font-size: 20px; 
            cursor: pointer;
        }
        .user-actions span {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            transition: color 0.4s ease;
        }
        .main-header.scrolled .user-actions span {
            color: var(--text-color);
        }
    /* ========== PROFILE DROPDOWN CSS ========== */
    .profile-icon {
      font-size: 24px;
      cursor: pointer;
      transition: color 0.3s ease;
    }
    .main-header .profile-icon {
        color: #fff;
    }
    .main-header.scrolled .profile-icon {
        color: var(--text-color); 
    }
    .profile-icon:hover {
      color: #ff6f00; 
    }
        /* ======================================================= */
        /* === START: ADDED HOVER FOR SCROLLED USER ACTION ICONS === */
        /* ======================================================= */
        .main-header.scrolled .user-actions .action-icon:hover,
        .main-header.scrolled .user-actions .profile-icon:hover {
            color: var(--yellow-accent);
        }
        /* ===================================================== */
        /* === END: ADDED HOVER FOR SCROLLED USER ACTION ICONS === */
        /* ===================================================== */

    .dropdown {
      display: none;
      position: absolute;
      top: 50px;
      right: 0;
      background: #333;
      border: 1px solid #444;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
      border-radius: 8px;
      width: 180px;
      z-index: 1001;
      overflow: hidden;
    }
    .dropdown a {
      display: block;
      padding: 12px 18px;
      text-decoration: none;
      color: #f1f1f1;
      transition: all 0.3s ease;
      font-weight: 500;
      font-size: 14px;
    }
    
    .main-header.scrolled .dropdown a {
        color: #f1f1f1;
    }
    .dropdown a:hover {
      background: #fff3e0; 
      color: #ff6f00; 
    }
    
    .dropdown-header {
      padding: 12px 18px;
      font-weight: 600;
      color: #ccc; 
      font-size: 13px;
      border-bottom: 1px solid #444;
    }
    
    .search-submit-btn {
        background: none;
        border: none;
        padding: 0;
        margin: 0;
        cursor: pointer;
        color: inherit;
        font-size: 16px;
        display: flex;
        align-items: center;
    }
/* ========== START: CATEGORY DROPDOWN CSS ========== */
.nav-item-dropdown {
    position: static;
    display: flex;       
    align-items: center; 
}

.category-dropdown {
    display: none;
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: var(--background-color);
    box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    z-index: 2000;
    width: auto;
    min-width: 500px;
}
.category-dropdown.is-open {
    display: block;
}

.category-dropdown-inner {
    max-width: 600px; 
    margin: 0 auto;
    padding: 30px 20px;
}
.category-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr); 
    gap: 10px 80px;
    margin: 0;
    padding: 0;
    list-style-type: none;
}
.category-list li {
    display: flex;         
    align-items: center;   
    padding: 8px 0;
    cursor: pointer;
    transition: color 0.3s ease;
    color: var(--text-color);
}
.category-list li:hover,
.category-list li:hover .category-text {
    color: var(--yellow-accent);
}
.category-icon {
    width: 40px;   
    height: 40px;
    margin-right: 15px; 
    object-fit: contain; 
    border-radius: 50%;
}
.category-text {
    font-weight: 600;
    font-size: 14px;
}
.category-lock {
    margin-left: 8px;
    color: var(--light-text-color);
    font-size: 12px;
}
/* ========== POPUP STYLES ========== */
.popup-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(5px);
    z-index: 2999;
    display: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.popup-backdrop.show {
    display: block;
    opacity: 1;
}
.coming-soon-popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: white;
    color: var(--text-color);
    padding: 30px;
    border-radius: 8px;
    z-index: 3000;
    display: none;
    opacity: 0;
    transition: opacity 0.3s ease, transform 0.3s ease;
    text-align: center;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
}
.coming-soon-popup.show {
    display: block;
    opacity: 1;
    transform: translate(-50%, -50%) scale(1);
}
.popup-close {
    position: absolute;
    top: 15px;
    right: 15px;
    font-size: 20px;
    color: var(--light-text-color);
    cursor: pointer;
    transition: color 0.3s ease;
}
.popup-close:hover {
    color: var(--primary-color);
}
.popup-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    height: 100%;
}
.popup-message {
    font-size: 20px;
    font-weight: 600;
    color: var(--primary-color);
    margin-bottom: 20px;
}
.popup-button {
    background-color: var(--yellow-accent);
    color: var(--text-color);
    border: none;
    padding: 12px 30px;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
    font-size: 16px;
}
.popup-button:hover {
    background-color: #ffc107;
}
    /* ========== RESPONSIVE NAVIGATION STYLES ========== */
    .menu-toggle {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
        width: 30px;
        height: 22px;
        position: relative;
        z-index: 1100;
    }
    
    .hamburger-line {
        display: block;
        width: 100%;
        height: 3px;
        background-color: #fff;
        border-radius: 3px;
        position: absolute;
        left: 0;
        transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out, background-color 0.4s ease;
    }
    .main-header.scrolled .hamburger-line {
        background-color: var(--text-color);
    }
    .hamburger-line:nth-child(1) { top: 0; }
    .hamburger-line:nth-child(2) { top: 9px; }
    .hamburger-line:nth-child(3) { top: 18px; }

    .menu-toggle.is-active .hamburger-line:nth-child(1) {
        transform: translateY(9px) rotate(45deg);
    }
    .menu-toggle.is-active .hamburger-line:nth-child(2) {
        opacity: 0;
    }
    .menu-toggle.is-active .hamburger-line:nth-child(3) {
        transform: translateY(-9px) rotate(-45deg);
    }
    /* ========== MEDIA QUERIES FOR RESPONSIVENESS ========== */
    @media (max-width: 1024px) {
        .menu-toggle {
            display: block;
        }
        .main-nav {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background-color: var(--background-color);
            flex-direction: column;
            align-items: center;
            gap: 0;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s ease-in-out;
        }
        .main-nav.is-open {
            max-height: 100vh;
            overflow-y: auto; /* Allow scrolling if content overflows */
        }
        .main-nav a,
        .main-nav .nav-item-dropdown > a {
            width: 100%;
            text-align: center;
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-color);
        }
        .main-nav a:hover,
        .main-nav .nav-item-dropdown > a:hover {
            color: var(--primary-color);
            background-color: var(--light-grey-bg);
        }
        
        .nav-item-dropdown {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .category-dropdown {
           position: relative; 
           top: auto;
           left: 0;
           transform: none;
           width: 100%;
           box-shadow: none;
           border: none;
           border-radius: 0;
           border-top: 1px solid var(--border-color);
           background-color: var(--light-grey-bg);
           max-height: 0;
           overflow: hidden;
           transition: max-height 0.4s ease-in-out, padding 0.4s ease-in-out;
           padding: 0;
           display: block;
        }
        .category-dropdown.is-open {
            max-height: 1000px; 
            padding: 15px 0;
        }

        .category-dropdown-inner {
            padding: 0 15px;
        }
        .search-bar input { width: 120px; }
        .logo { font-size: 20px; }
        .header-left, .header-right { gap: 15px; }
    }
    @media (max-width: 768px) {
        .header-content { flex-direction: row; justify-content: space-between; padding: 0 15px; }
        .search-bar { display: none; }
        .header-left { flex: 1; }
        .header-right { flex: none; }
    }
    @media (max-width: 480px) {
        .logo { font-size: 18px; }
        .user-actions { gap: 10px; }
        .user-actions .action-icon { font-size: 18px; }
        .user-actions a[href="Contact.php"],
        .user-actions a[href="Description.php"] { display: none; }
        
        .category-list {
            grid-template-columns: 1fr;
            gap: 0;
        }
        .category-dropdown-inner {
            padding: 0 40px;
        }
    }
  </style>
</head>
<body>
    <header class="main-header">
        <div class="header-content">
            <div class="header-left">
               <a href="index.php" class="logo">ThreadFusion</a>
                <nav class="main-nav" id="mainNav">
                    <a href="Men.php">MEN</a>
                    <a href="Women.php">WOMEN</a>
                    <a href="Templates.php">CUSTOMIZE</a>
                    <a href="Partner.php">PARTNER</a>
                    <a href="AboutUs.php">ABOUT US</a>
                    
                    <div class="nav-item-dropdown">
                        <a href="#" id="categoryToggle">CATEGORY</a>
                        
                        <div class="category-dropdown" id="categoryDropdown">
                            <div class="category-dropdown-inner">
                                <ul class="category-list">
                                    <li class="category-item"><img src="assets/motivational.webp" alt="Motivational" class="category-icon"><span class="category-text">Motivational</span><i class="fas fa-lock category-lock"></i></li>
                                    <li class="category-item"><img src="assets/art.webp" alt="Art" class="category-icon"><span class="category-text">Art</span><i class="fas fa-lock category-lock"></i></li>
                                    <li class="category-item"><img src="assets/graphic.webp" alt="Graphic" class="category-icon"><span class="category-text">Graphic</span><i class="fas fa-lock category-lock"></i></li>
                                    <li class="category-item"><img src="assets/anime.webp" alt="Anime" class="category-icon"><span class="category-text">Anime</span><i class="fas fa-lock category-lock"></i></li>
                                    <li class="category-item"><img src="assets/fitness.webp" alt="Fitness" class="category-icon"><span class="category-text">Fitness</span><i class="fas fa-lock category-lock"></i></li>
                                    <li class="category-item"><img src="assets/sport.webp" alt="Sports" class="category-icon"><span class="category-text">Sports</span><i class="fas fa-lock category-lock"></i></li>
                                    <li class="category-item"><img src="assets/travel.webp" alt="Travel" class="category-icon"><span class="category-text">Travel</span><i class="fas fa-lock category-lock"></i></li>
                                    <li class="category-item"><img src="assets/funny.webp" alt="Funny" class="category-icon"><span class="category-text">Funny</span><i class="fas fa-lock category-lock"></i></li>
                                    <li class="category-item"><img src="assets/college.webp" alt="College" class="category-icon"><span class="category-text">College</span><i class="fas fa-lock category-lock"></i></li>
                                    <li class="category-item"><img src="assets/corporate.webp" alt="Corporate" class="category-icon"><span class="category-text">Corporate</span><i class="fas fa-lock category-lock"></i></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <a href="Help.php">HELP</a>
                    <?php if (isset($_SESSION['user_id'], $_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                        <a href="admin.php" class="admin-button" style="color: red; font-weight: bold;">ADMIN DB</a>
                    <?php endif; ?>
                </nav>
            </div>
            <div class="header-right">
                <form action="search.php" method="GET" class="search-bar">
                    <button type="submit" class="search-submit-btn">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <input type="text" name="query" placeholder="Search by product..." required>
                </form>
               <div class="user-actions">
                    <a href="wishlist.php" class="action-icon"><i class="fa-regular fa-heart"></i></a>
                    <a href="cart.php" class="action-icon"><i class="fa-solid fa-bag-shopping"></i></a>
                    <a href="Contact.php" class="action-icon"><i class="fa-solid fa-phone"></i></a>
                    <i class="fa-regular fa-user profile-icon" id="profileToggle"></i>
                    <div class="dropdown" id="profileDropdown">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="Profile.php">Profile</a>
                            <?php if (isset($_SESSION['user_status']) && $_SESSION['user_status'] == 1): ?>
                                <a href="admin.php">Admin Panel</a>
                            <?php endif; ?>
                            <a href="logout.php">Logout</a>
                        <?php else: ?>
                            <a href="Signup.php">Login</a>
                            <a href="Signup.php">Signup</a>
                        <?php endif; ?>
                    </div>
                </div>
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>
            </div>
        </div>
    </header>
    
    <div id="popupBackdrop" class="popup-backdrop"></div>
    
    <div id="comingSoonPopup" class="coming-soon-popup">
        <span class="popup-close" id="popupClose">&times;</span>
        <div class="popup-content">
            <p class="popup-message">This Feature Will Be Coming Soon...</p>
            <a href="index.php#fa" class="popup-button" id="popupButton">Subscribe</a>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const header = document.querySelector('.main-header');
            const handleScroll = () => {
                if (window.scrollY > 10) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            };
            window.addEventListener('scroll', handleScroll);
            handleScroll();
        });
    </script>
    
    <script>
      const profileToggle = document.getElementById('profileToggle');
      const profileDropdown = document.getElementById('profileDropdown');
      profileToggle.addEventListener('click', (event) => {
        event.stopPropagation(); 
        document.getElementById('categoryDropdown').classList.remove('is-open');
        profileDropdown.style.display = profileDropdown.style.display === 'block' ? 'none' : 'block';
      });
    </script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categoryToggle = document.getElementById('categoryToggle');
            const categoryDropdown = document.getElementById('categoryDropdown');
            if (categoryToggle && categoryDropdown) {
                categoryToggle.addEventListener('click', function(event) {
                    event.preventDefault();
                    event.stopPropagation();
                    document.getElementById('profileDropdown').style.display = 'none';
                    categoryDropdown.classList.toggle('is-open');
                });
            }
        });
    </script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categoryItems = document.querySelectorAll('.category-item');
            const popup = document.getElementById('comingSoonPopup');
            const backdrop = document.getElementById('popupBackdrop');
            const closeBtn = document.getElementById('popupClose');
            const okButton = document.getElementById('popupButton');
            
            function closePopup() {
                popup.classList.remove('show');
                backdrop.classList.remove('show');
            }

            categoryItems.forEach(item => {
                item.addEventListener('click', function() {
                    popup.classList.add('show');
                    backdrop.classList.add('show');
                });
            });
            
            closeBtn.addEventListener('click', closePopup);
            okButton.addEventListener('click', closePopup);
            backdrop.addEventListener('click', closePopup);
        });
    </script>
    
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const mainNav = document.getElementById('mainNav');
        menuToggle.addEventListener('click', () => {
            mainNav.classList.toggle('is-open');
            menuToggle.classList.toggle('is-active');

            if (!mainNav.classList.contains('is-open')) {
                document.getElementById('categoryDropdown').classList.remove('is-open');
            }
        });
    </script>

    <script>
      window.addEventListener('click', (e) => {
        const profileToggle = document.getElementById('profileToggle');
        const profileDropdown = document.getElementById('profileDropdown');
        const categoryToggle = document.getElementById('categoryToggle');
        const categoryDropdown = document.getElementById('categoryDropdown');
        const menuToggleBtn = document.getElementById('menuToggle');

        if (!profileToggle.contains(e.target) && !profileDropdown.contains(e-target)) {
          profileDropdown.style.display = 'none';
        }
        
        const isDesktopView = window.getComputedStyle(menuToggleBtn).display === 'none';
        if (isDesktopView) {
            if (!categoryToggle.contains(e.target) && !categoryDropdown.contains(e.target)) {
              categoryDropdown.classList.remove('is-open');
            }
        }
      });
    </script>

</body>
</html>