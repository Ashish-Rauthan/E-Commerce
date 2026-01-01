<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women's Collection - ThreadFusion</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        /* All your page-specific CSS remains here */
        :root {
            --primary-color: #2a2a72; --secondary-color: #ff9f1c; --accent-color: #ff6b6b;
            --dark-color: #1a1a2e; --light-color: #f8f9fa; --text-color: #333;
            --light-text: #6c757d; --border-color: #e9ecef; --success-color: #28a745;
            --font-main: 'Poppins', sans-serif; --font-heading: 'Playfair Display', serif;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); --transition: all 0.3s ease;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        html, body {
            height: 100%; /* Important for the sticky footer */
        }

        body { 
            font-family: var(--font-main); 
            color: var(--text-color); 
            background-color: var(--light-color); 
            line-height: 1.6; 
        }

        /* ========== STICKY FOOTER STYLES ========== */
        #page-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        #content-wrap {
            flex: 1; /* This makes the content area grow */
        }

        a { text-decoration: none; color: inherit; }
        .container { max-width: 1600px; margin: 0 auto; padding: 0 30px; }
        
        .banner-carousel-container { background-color: var(--dark-color); border-radius: 0; margin-bottom: 10px; overflow: hidden; position: relative; height: 80vh; box-shadow: var(--box-shadow);background-image: url("images/wom.webp"); background-size: cover; background-position: center; }
        .banner-slide { position: absolute; width: 100%; height: 100%; top: 0; left: 0; display: flex; align-items: center; justify-content: center; text-align: center; padding: 40px 60px; }
        .banner-content { position: relative; z-index: 2; color: #fff; }
        .banner-title { font-family: var(--font-heading); font-size: 42px; font-weight: 700; line-height: 1.2; margin-bottom: 15px; text-shadow: 2px 2px 8px rgba(0,0,0,0.7); }
        .banner-subtitle { font-size: 18px; margin-bottom: 25px; opacity: 0.9; text-shadow: 1px 1px 4px rgba(0,0,0,0.7); }
        .banner-cta { display: inline-block; background-color: var(--secondary-color); color: var(--dark-color); padding: 12px 25px; border-radius: 25px; font-weight: 700; font-size: 14px; text-transform: uppercase; transition: var(--transition); border: 2px solid var(--secondary-color); }
        .banner-cta:hover { background-color: transparent; color: var(--secondary-color); border-color: var(--secondary-color); }
        
        .static-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; }
        .product-card { border: 1px solid var(--border-color); border-radius: 5px; overflow: hidden; transition: var(--transition); background-color: #fff; }
        .product-card:hover { box-shadow: var(--box-shadow); transform: translateY(-5px); }
        .product-image-container { position: relative; }
        .product-image-container img { width: 100%; height: 374px; object-fit: cover; display: block; background-color: var(--light-color); }
        .product-info { padding: 15px; }
        .product-info h3 { font-size: 14px; font-weight: 700; margin-bottom: 5px; color: var(--primary-color); }
        .product-info p { font-size: 13px; color: var(--dark-color); height: 38px; overflow: hidden; margin-top: 4px; }
        
        /* --- START: NEW CSS FOR DYNAMIC PRICE ON CARDS --- */
        .product-price {
            margin-top: 8px;
            display: flex;
            align-items: baseline;
            gap: 8px; /* Space between prices */
            flex-wrap: wrap;
        }
        .product-price .current-price {
            font-size: 16px;
            font-weight: 700;
            color: var(--dark-color);
        }
        .product-price .original-price-card {
            font-size: 13px;
            color: #0c0c0cb0;
            text-decoration: line-through;
        }
        .product-price .discount-badge-card {
            font-size: 12px;
            font-weight: 700;
            color: var(--success-color);
        }
        /* --- END: NEW CSS FOR DYNAMIC PRICE ON CARDS --- */

        .details-btn { display: block; width: 100%; margin-top: 12px; padding: 10px 10px; background-color: var(--secondary-color); color: var(--dark-color); text-align: center; font-weight: 600; font-size: 14px; border-radius: 4px; transition: var(--transition); border: 1px solid var(--secondary-color); }
        .details-btn:hover { background-color: transparent; color: var(--secondary-color); }

        /* MODIFICATION: Updated Carousel styles to support parallax */
        .carousel-section { margin: 60px 0; padding-top: 10px; }
        .section-title { text-align: center; font-family: var(--font-heading); font-size: 30px; font-weight: 700; margin-bottom: 30px; letter-spacing: 1px; text-transform: uppercase; color: var(--dark-color); }
        .carousel-container { position: relative; overflow: visible !important; padding: 60px 0; }
        .carousel-wrapper { overflow: visible; }
        .carousel-wrapper .product-grid { 
            display: flex; flex-wrap: nowrap; gap: 20px;
            scroll-behavior: smooth;
            -ms-overflow-style: none; scrollbar-width: none;
            overflow-x: auto;
            padding: 90px 25px; 
            margin: -90px -25px;
        }
        .carousel-wrapper .product-grid::-webkit-scrollbar { display: none; }
        .carousel-wrapper .product-card { flex: 0 0 24%; min-width: 280px; }
        
        /* MODIFICATION: Added Heart Icon styles */
        .product-info-header { display: flex; justify-content: space-between; align-items: flex-start; }
        .product-info-header .fa-heart { cursor: pointer; font-size: 20px; padding: 5px; position: relative; z-index: 10; transition: transform 0.2s ease, color 0.2s ease; }
        .product-info-header .fa-heart:hover { transform: scale(1.15); }
        .product-info-header .fa-heart.fa-regular { color: var(--secondary-color); }
        .product-info-header .fa-heart.fa-solid { color: var(--accent-color); }
        
        /* NEW/MODIFIED: Rating style for within the product-info div */
        .product-info-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            font-weight: 600;
            margin: 0 0 4px 0; /* Adjusted margin */
            color: var(--text-color);
        }
        .product-info-rating .fa-star {
            color: var(--secondary-color);
        }
        .product-info-rating .review-count {
            color: var(--light-text);
            font-size: 12px;
            font-weight: 400;
            margin-left: 2px;
        }

        .carousel-btn { position: absolute; top: 50%; transform: translateY(-50%); background-color: var(--light-color); border: 1px solid var(--border-color); border-radius: 50%; width: 40px; height: 40px; font-size: 18px; cursor: pointer; z-index: 10; box-shadow: var(--box-shadow); transition: opacity 0.3s; opacity: 0; color: var(--primary-color); }
        .carousel-container:hover .carousel-btn { opacity: 1; }
        .prev-btn { left: 15px; }
        .next-btn { right: 15px; }
        .carousel-btn.hidden { opacity: 0; pointer-events: none; }
        #scrollToTopBtn { display: none; position: fixed; bottom: 30px; right: 30px; z-index: 99; border: none; outline: none; background-color: var(--primary-color); color: white; cursor: pointer; padding: 10px; border-radius: 5px; width: 50px; height: 50px; font-size: 12px; font-weight: 600; flex-direction: column; align-items: center; justify-content: center; opacity: 0; transition: var(--transition); }
        #scrollToTopBtn.show { opacity: 1; }
        #scrollToTopBtn i { font-size: 16px; margin-bottom: 2px; }
        
        .product-card.has-parallax { display: flex; flex-direction: column; overflow: visible; padding: 0; position: relative; }
        .product-card.has-parallax .product-image-container { position: relative; aspect-ratio: 1 / 1.1; width: 100%; perspective: 1000px; z-index: 2; margin-bottom: -60px; transform: translateZ(0); }
        .product-card.has-parallax .parallax-bg-wrapper,
        .product-card.has-parallax .parallax-fg-character { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-position: center; transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1); border-radius: 5px; }
        .product-card.has-parallax .parallax-bg-wrapper::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #172030; /* The only change is this line */
            opacity: 0;
            transition: opacity 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border-radius: 5px;
        }
        /* On hover of the main card, fade the overlay in */
        .product-card.has-parallax:hover .parallax-bg-wrapper::before {
            opacity: 1; /* Fade to solid black */
        }
        .product-card.has-parallax .parallax-bg-wrapper { background-size: cover; overflow: hidden; }
        .product-card.has-parallax .parallax-bg-wrapper::after { content: ""; position: absolute; bottom: 0; left: 0; width: 100%; height: 90%; background: linear-gradient(to top, rgba(255, 255, 255, 0.7) 10%, rgba(255, 255, 255, 0)); opacity: 0; transition: opacity 0.6s cubic-bezier(0.23, 1, 0.32, 1); }
        .product-card.has-parallax:hover .parallax-bg-wrapper::after { opacity: 0; }
        .product-card.has-parallax .parallax-fg-character { opacity: 0; background-size: contain; background-position: center 70%; background-repeat: no-repeat; }
        .product-card.has-parallax:hover { transform: none; box-shadow: var(--box-shadow); }
        .product-card.has-parallax:hover .parallax-bg-wrapper { transform: perspective(1200px) translateY(-5%) rotateX(15deg) translateZ(0); box-shadow: 0px 35px 32px -8px rgba(0, 0, 0, 0.25); }
        .product-card.has-parallax:hover .parallax-fg-character { opacity: 1; transform: translate3d(0%, -25%, 70px); }
        .product-card.has-parallax .product-info { position: relative; transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1); width: 100%; padding: 15px; padding-top: 75px; background-color: #fff; border-radius: 0 0 5px 5px; border-top: 1px solid var(--border-color); }
        .product-card.has-parallax:hover .product-info { transform: translate3d(0%, 0, 100px); }

        /*
        // =======================================================
        // === START: RESPONSIVE MEDIA QUERIES                    ===
        // =======================================================
        */

        /* Large Desktops (1200px and up) */
        @media (min-width: 1200px) {
            .carousel-wrapper .product-card {
                flex: 0 0 24%; /* 4 items */
            }
        }

        /* Desktops and Laptops (992px to 1199px) */
        @media (max-width: 1199px) {
            .container {
                padding: 0 20px;
            }
            .static-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
            }
            .carousel-wrapper .product-card {
                flex: 0 0 32%; /* 3 items */
            }
        }

        /* Tablets (768px to 991px) */
        @media (max-width: 991px) {
            .banner-carousel-container {
                height: 60vh;
            }
            .banner-title {
                font-size: 36px;
            }
            .banner-subtitle {
                font-size: 16px;
            }
            .static-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .carousel-wrapper .product-card {
                flex: 0 0 48%; /* 2 items */
                min-width: 260px;
            }
            .section-title {
                font-size: 26px;
            }
            .carousel-section, .products-section {
                margin: 40px 0;
            }
            
            /*
            * START: PARALLAX CARD MOBILE FIX
            * Resets the parallax card to behave like a normal product card on tablets and mobile.
            * This ensures visual consistency across all product cards in responsive views.
            */
            .product-card.has-parallax {
                overflow: hidden; /* Re-hide overflow like a normal card */
                padding: 0; /* Reset padding */
                display: block; /* Ensure it's not flex if previously set */
            }
            .product-card.has-parallax .product-image-container {
                aspect-ratio: auto; /* Reset aspect ratio */
                margin-bottom: 0;   /* Remove the negative margin */
                height: 374px;      /* Match the height of other card images on this page */
                overflow: hidden;   /* Hide any part of the image that might overflow */
            }
            .product-card.has-parallax .parallax-bg-wrapper {
                position: static;   /* Remove absolute positioning */
                transform: none !important; /* Remove any lingering transforms */
                height: 100%;
                background-size: cover; /* Ensure it covers the container */
                border-radius: 0;
                box-shadow: none !important;
            }
            .product-card.has-parallax .parallax-fg-character,
            .product-card.has-parallax .parallax-bg-wrapper::after {
                display: none;
            }
            .product-card.has-parallax .product-info {
                transform: none !important; /* Remove the 3D transform */
                padding-top: 15px;      /* Reset the padding */
                position: static;       /* Make it flow naturally in the document */
                border-top: none;       /* Remove the border since it's now part of the card flow */
            }
            .product-card.has-parallax:hover {
                transform: translateY(-5px); /* Apply the standard hover effect */
                box-shadow: var(--box-shadow);
            }
            /* END: PARALLAX CARD MOBILE FIX */
        }

        /* Mobile Phones (up to 767px) */
        @media (max-width: 767px) {
            .container {
                padding: 0 15px;
            }
            .banner-carousel-container {
                height: 50vh;
            }
            .banner-slide {
                padding: 20px;
            }
            .banner-title {
                font-size: 28px;
            }
            .banner-subtitle {
                font-size: 14px;
                margin-bottom: 20px;
            }
            .banner-cta {
                padding: 10px 20px;
                font-size: 12px;
            }

            .static-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .carousel-wrapper .product-card {
                flex: 0 0 80%;
                min-width: 250px;
            }
            .carousel-wrapper .product-grid {
                 padding: 90px 15px;
                 margin: -90px -15px;
            }
            .carousel-btn {
                display: none; /* Hide buttons on mobile where swipe is common */
            }
            .section-title {
                font-size: 22px;
                margin-bottom: 20px;
            }
            .product-info h3 { font-size: 13px; }
            .product-info p { font-size: 12px; height: 36px; }
            .product-price { font-size: 15px; }

             #scrollToTopBtn {
                bottom: 20px;
                right: 20px;
                width: 45px;
                height: 45px;
            }
        }

        /* Very Small Devices (up to 480px) */
        @media (max-width: 480px) {
            .banner-title {
                font-size: 24px;
            }
            .carousel-wrapper .product-card {
                flex: 0 0 90%;
            }
        }
        /*
        // =======================================================
        // === END: RESPONSIVE MEDIA QUERIES                      ===
        // =======================================================
        */
    </style>
</head>
<body>
    
    <?php 
        include 'WhatsApp.php';
        ?>

    <div id="page-container">
        <div id="content-wrap">
    
            <?php include 'header.php'; ?>
    
            <?php
            // Connect to the database and define our functions
            require 'db.php'; 

            // Logic to get user's wishlist
            $userWishlistIds = [];
            if (isset($_SESSION['user_id'])) {
                $userId = $_SESSION['user_id'];
                $sql_wishlist = "SELECT product_id FROM wishlist WHERE user_id = ?";
                $stmt_wishlist = $conn->prepare($sql_wishlist);
                $stmt_wishlist->bind_param("i", $userId);
                $stmt_wishlist->execute();
                $result_wishlist = $stmt_wishlist->get_result();
                while ($row = $result_wishlist->fetch_assoc()) {
                    $userWishlistIds[] = $row['product_id'];
                }
                $stmt_wishlist->close();
            }

            // --- START: MODIFIED RENDERPRODUCTCARD FUNCTION ---
            function renderProductCard($product, $type = 'carousel', $userWishlistIds = []) {
                $id = $product['id'];
                $name = htmlspecialchars($product['name']);
                $image_path = !empty($product['image_path']) ? htmlspecialchars($product['image_path']) : 'path/to/placeholder.png';
                $data_attributes = "data-id='{$id}' data-name='{$name}' data-price='{$product['price']}' data-image='{$image_path}'";

                // --- Price Calculation Logic ---
                $original_price = (float) $product['price'];
                $discount_percentage = (int) ($product['discount'] ?? 0);
                $has_discount = $discount_percentage > 0;
                $current_price = $original_price;

                if ($has_discount) {
                    $discount_amount = $original_price * ($discount_percentage / 100);
                    $current_price = round($original_price - $discount_amount);
                }

                // --- Wishlist, Parallax, and Rating Logic (Unchanged) ---
                $isInWishlist = in_array($id, $userWishlistIds);
                $heartClass = $isInWishlist ? 'fa-solid' : 'fa-regular';
                $hasParallax = !empty($product['parallax_bg_path']) && !empty($product['parallax_fg_path']);
                $cardClass = $hasParallax ? 'product-card has-parallax' : 'product-card';
                $avg_rating = $product['avg_rating'] ?? 0;
                $total_reviews = $product['total_reviews'] ?? 0;

                // --- Start Building HTML ---
                $html = "<div class='{$cardClass}' {$data_attributes}>";

                if ($hasParallax) {
                    $parallaxBg = htmlspecialchars($product['parallax_bg_path']);
                    $parallaxFg = htmlspecialchars($product['parallax_fg_path']);
                    $html .= "
                        <div class='product-image-container'>
                            <div class='parallax-bg-wrapper' style='background-image: url(\"{$parallaxBg}\")'></div>
                            <div class='parallax-fg-character' style='background-image: url(\"{$parallaxFg}\")'></div>
                        </div>
                    ";
                } else {
                    $html .= "
                        <div class='product-image-container'>
                            <img src='{$image_path}' alt='{$name}'>
                        </div>
                    ";
                }
                
                $info_rating_html = '';
                if ($total_reviews > 0) {
                    $info_rating_html = "
                        <div class='product-info-rating'>
                            <i class='fa-solid fa-star'></i>
                            <span>" . number_format($avg_rating, 1) . "</span>
                            <span class='review-count'>(" . $total_reviews . ")</span>
                        </div>
                    ";
                }

                // --- Build Dynamic Price HTML ---
                $price_html = "<div class='product-price'>";
                $price_html .= "<span class='current-price'>₹" . number_format($current_price) . "</span>";
                if ($has_discount) {
                    $price_html .= "<span class='original-price-card'>₹" . number_format($original_price) . "</span>";
                    $price_html .= "<span class='discount-badge-card'>(" . $discount_percentage . "% OFF)</span>";
                }
                $price_html .= "</div>";

                // --- Assemble final HTML for card info ---
                $html .= "
                    <div class='product-info'>
                        <div class='product-info-header'><h3>ThreadFusion®</h3><i class='fa-heart {$heartClass}'></i></div>
                        <p>{$name}</p>
                        {$info_rating_html}
                        {$price_html}
                        <a href='Description.php?id={$id}' class='details-btn'>View Details</a>
                    </div>
                ";

                $html .= "</div>";
                return $html;
            }
            // --- END: MODIFIED RENDERPRODUCTCARD FUNCTION ---


            function generateCarouselSection($conn, $title, $section_name, $category, $userWishlistIds) {
                echo '<section class="carousel-section"><h2 class="section-title">'.$title.'</h2><div class="carousel-container"><div class="carousel-wrapper"><div class="product-grid">';
                
                // --- MODIFICATION: Added `p.discount` to the SELECT statement ---
                $sql = "SELECT p.*,
                               p.discount, 
                               pi.image_path, 
                               p.parallax_bg_path, 
                               p.parallax_fg_path,
                               COALESCE(rev_stats.avg_rating, 0) as avg_rating,
                               COALESCE(rev_stats.total_reviews, 0) as total_reviews
                        FROM products p 
                        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                        LEFT JOIN (
                            SELECT product_id, AVG(rating) as avg_rating, COUNT(id) as total_reviews
                            FROM reviews
                            GROUP BY product_id
                        ) as rev_stats ON p.id = rev_stats.product_id
                        WHERE p.category = ? AND p.display_section = ? 
                        ORDER BY p.created_at DESC LIMIT 8";
                        
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $category, $section_name);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result && $result->num_rows > 0) {
                    while ($product = $result->fetch_assoc()) {
                        echo renderProductCard($product, 'carousel', $userWishlistIds);
                    }
                } else {
                    echo '<p style="text-align:center; width:100%; color: #888;">No products to display in this section yet.</p>';
                }
                echo '</div></div><button class="carousel-btn prev-btn"><i class="fa-solid fa-chevron-left"></i></button><button class="carousel-btn next-btn"><i class="fa-solid fa-chevron-right"></i></button></div></section>';
                $stmt->close();
            }
            ?>

            <!-- Static Banner for Women's Page -->
            <div class="banner-carousel-container">
                <div class="banner-slide active">
                    <div class="banner-content">
                        <h1 class="banner-title">WOMEN'S COLLECTION</h1>
                        <p class="banner-subtitle">Explore elegant designs and premium fabrics crafted for the modern woman.</p>
                        <a href="#women-products" class="banner-cta">Shop Now</a>
                    </div>
                </div>
            </div>

            <main class="container">
                
                <?php
                    generateCarouselSection($conn, 'New Arrivals', 'new_arrivals', 'women', $userWishlistIds);
                ?>
                
                <section class="products-section" style="margin-top: 60px;" id="women-products">
                    <h2 class="section-title">TRENDING IN WOMEN</h2>
                    <div class="static-grid">
                        <?php
                            // --- MODIFICATION: Added `p.discount` to the main grid query ---
                            $sql_main = "SELECT p.*,
                                                p.discount, 
                                                pi.image_path, 
                                                p.parallax_bg_path, 
                                                p.parallax_fg_path,
                                                COALESCE(rev_stats.avg_rating, 0) as avg_rating,
                                                COALESCE(rev_stats.total_reviews, 0) as total_reviews
                                         FROM products p 
                                         LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                                         LEFT JOIN (
                                            SELECT product_id, AVG(rating) as avg_rating, COUNT(id) as total_reviews
                                            FROM reviews
                                            GROUP BY product_id
                                         ) as rev_stats ON p.id = rev_stats.product_id
                                         WHERE p.category = 'women'
                                         ORDER BY p.created_at DESC";
                            $result_main = $conn->query($sql_main);
                            if ($result_main && $result_main->num_rows > 0) {
                                while($product = $result_main->fetch_assoc()) {
                                    echo renderProductCard($product, 'grid', $userWishlistIds);
                                }
                            } else {
                                echo '<p style="text-align:center; grid-column: 1 / -1; color: #888;">No women\'s products found.</p>';
                            }
                        ?>
                    </div>
                </section>

                <?php
                    generateCarouselSection($conn, 'Bestsellers', 'best_seller', 'women', $userWishlistIds);
                ?>

            </main>
            
            <?php
            $conn->close();
            ?>
        
        </div> <!-- End #content-wrap -->
        
        <?php 
        include 'footer.php';
        ?>

    </div> <!-- End #page-container -->
    
    <button id="scrollToTopBtn" title="Go to top">
        <i class="fa-solid fa-arrow-up"></i>
        <span>TOP</span>
    </button>
    
    <script>
        // All existing Javascript remains unchanged.
        document.addEventListener('DOMContentLoaded', () => {
            const scrollToTopBtn = document.getElementById('scrollToTopBtn');
            window.onscroll = () => {
                if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
                    scrollToTopBtn.style.display = "flex"; setTimeout(() => scrollToTopBtn.classList.add('show'), 10);
                } else {
                    scrollToTopBtn.classList.remove('show'); setTimeout(() => { if (!scrollToTopBtn.classList.contains('show')) { scrollToTopBtn.style.display = "none"; } }, 300);
                }
            };
            scrollToTopBtn.addEventListener('click', () => { window.scrollTo({ top: 0, behavior: 'smooth' }); });
            document.querySelectorAll('.carousel-container').forEach(carousel => {
                const productGrid = carousel.querySelector('.product-grid');
                const prevBtn = carousel.querySelector('.prev-btn');
                const nextBtn = carousel.querySelector('.next-btn');
                const updateButtons = () => {
                    prevBtn.classList.toggle('hidden', productGrid.scrollLeft <= 0);
                    nextBtn.classList.toggle('hidden', productGrid.scrollLeft >= productGrid.scrollWidth - productGrid.clientWidth - 1);
                };
                nextBtn.addEventListener('click', () => { productGrid.scrollLeft += productGrid.querySelector('.product-card').offsetWidth + 20; });
                prevBtn.addEventListener('click', () => { productGrid.scrollLeft -= productGrid.querySelector('.product-card').offsetWidth + 20; });
                productGrid.addEventListener('scroll', updateButtons);
                updateButtons();
            });

            // Wishlist click handler
            document.querySelector('main.container').addEventListener('click', (event) => {
                const heartIcon = event.target.closest('.fa-heart');
                if (!heartIcon) return;
                event.preventDefault();
                event.stopPropagation();
                const card = heartIcon.closest('.product-card');
                const productId = card ? card.dataset.id : null;
                if (!productId) { console.error('Could not find product ID'); return; }
                const isAdding = heartIcon.classList.contains('fa-regular');
                heartIcon.classList.toggle('fa-solid', isAdding);
                heartIcon.classList.toggle('fa-regular', !isAdding);
                const formData = new FormData();
                formData.append('product_id', productId);
                fetch('toggle_wishlist.php', { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'error') {
                        console.error('Server error:', data.message);
                        heartIcon.classList.toggle('fa-solid', !isAdding);
                        heartIcon.classList.toggle('fa-regular', isAdding);
                         if(data.message.includes("Please log in")) {
                           window.location.href = 'Signup.php';
                        } else {
                           alert(data.message);
                        }
                    }
                })
                .catch(error => {
                    console.error('Network error:', error);
                    heartIcon.classList.toggle('fa-solid', !isAdding);
                    heartIcon.classList.toggle('fa-regular', isAdding);
                    alert('A network error occurred. Please try again.');
                });
            });
        });
    </script>
</body>
</html>