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
            --light-text: #022626; --border-color: #e9ecef; --success-color: #28a745;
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
        
        .banner-carousel-container { background-color: var(--dark-color); border-radius: 0; margin-bottom: 10px; overflow: hidden; position: relative; height: 450px; box-shadow: var(--box-shadow); }
        .banner-slide { position: absolute; width: 100%; height: 100%; top: 0; left: 0; display: flex; align-items: center; justify-content: center; text-align: center; padding: 40px 60px; }
        .banner-bg-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
            filter: brightness(0.9);
        }
        .banner-content { position: relative; z-index: 2; color: #fff; }
        .banner-title { font-family: var(--font-heading); font-size: 42px; font-weight: 700; line-height: 1.2; margin-bottom: 15px; text-shadow: 2px 2px 8px rgba(0,0,0,0.7); }
        .banner-subtitle { font-size: 18px; margin-bottom: 25px; opacity: 0.9; text-shadow: 1px 1px 4px rgba(0,0,0,0.7); }
        .banner-cta { display: inline-block; background-color: var(--secondary-color); color: var(--dark-color); padding: 12px 25px; border-radius: 25px; font-weight: 700; font-size: 14px; text-transform: uppercase; transition: var(--transition); border: 2px solid var(--secondary-color); }
        .banner-cta:hover { background-color: transparent; color: var(--secondary-color); border-color: var(--secondary-color); }
        
        .static-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; }
        .product-card { border: 1px solid var(--border-color); border-radius: 5px; overflow: hidden; transition: var(--transition); background-color: #fff; }
        .product-card:hover { box-shadow: var(--box-shadow); transform: translateY(-5px); }
        .product-image-container { position: relative; }
        .product-image-container img { width: 100%; height: auto; display: block; background-color: var(--light-color); }
        .product-info { padding: 15px; }
        .product-info h3 { font-size: 14px; font-weight: 700; margin-bottom: 5px; color: var(--primary-color); }
        .product-info p { font-size: 13px; color: var(--text-color); height: 38px; overflow: hidden; }
        .product-price { margin-top: 10px; font-size: 16px; font-weight: 700; color: var(--dark-color); }
        .details-btn { display: block; width: 100%; margin-top: 12px; padding: 10px 10px; background-color: var(--secondary-color); color: var(--dark-color); text-align: center; font-weight: 600; font-size: 14px; border-radius: 4px; transition: var(--transition); border: 1px solid var(--secondary-color); }
        .details-btn:hover { background-color: transparent; color: var(--secondary-color); }
        .carousel-section { margin: 60px 0; }
        .section-title { text-align: center; font-family: var(--font-heading); font-size: 30px; font-weight: 700; margin-bottom: 30px; letter-spacing: 1px; text-transform: uppercase; color: var(--dark-color); }
        .carousel-container { position: relative; }
        .carousel-wrapper { overflow: hidden; }
        .carousel-wrapper .product-grid { display: flex; flex-wrap: nowrap; gap: 20px; padding-bottom: 10px; scroll-behavior: smooth; overflow-x: auto; }
        .carousel-wrapper .product-grid::-webkit-scrollbar { display: none; }
        .carousel-wrapper .product-card { flex: 0 0 24%; min-width: 280px; }
        .carousel-btn { position: absolute; top: 45%; transform: translateY(-50%); background-color: var(--light-color); border: 1px solid var(--border-color); border-radius: 50%; width: 40px; height: 40px; font-size: 18px; cursor: pointer; z-index: 10; box-shadow: var(--box-shadow); transition: opacity 0.3s; opacity: 0; color: var(--primary-color); }
        .carousel-container:hover .carousel-btn { opacity: 1; }
        .prev-btn { left: 15px; }
        .next-btn { right: 15px; }
        .carousel-btn.hidden { opacity: 0; pointer-events: none; }
        #scrollToTopBtn { display: none; position: fixed; bottom: 30px; right: 30px; z-index: 99; border: none; outline: none; background-color: var(--primary-color); color: white; cursor: pointer; padding: 10px; border-radius: 5px; width: 50px; height: 50px; font-size: 12px; font-weight: 600; flex-direction: column; align-items: center; justify-content: center; opacity: 0; transition: var(--transition); }
        #scrollToTopBtn.show { opacity: 1; }
        #scrollToTopBtn i { font-size: 16px; margin-bottom: 2px; }
    </style>
</head>
<body>

    <div id="page-container">
        <div id="content-wrap">
    
            <?php include 'header.php'; ?>
    
            <?php
            // Connect to the database and define our functions
            session_start();
            require 'db.php'; 

            function renderProductCard($product) {
                $name = htmlspecialchars($product['name']);
                $price = htmlspecialchars($product['price']);
                $image_path = !empty($product['image_path']) ? htmlspecialchars($product['image_path']) : 'path/to/placeholder.png'; 
                $id = $product['id'];
                return '
                <div class="product-card">
                    <div class="product-image-container"><img src="'.$image_path.'" alt="'.$name.'"></div>
                    <div class="product-info"><h3>ThreadFusion®</h3><p>'.$name.'</p><div class="product-price">₹'.$price.'</div><a href="Description.php?id='.$id.'" class="details-btn">View Details</a></div>
                </div>';
            }

            function generateCarouselSection($conn, $title, $section_name, $category) {
                echo '<section class="carousel-section"><h2 class="section-title">'.$title.'</h2><div class="carousel-container"><div class="carousel-wrapper"><div class="product-grid">';
                $sql = "SELECT p.*, pi.image_path FROM products p 
                        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1 
                        WHERE p.category = ? AND p.display_section = ? 
                        ORDER BY p.created_at DESC LIMIT 8";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $category, $section_name);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result && $result->num_rows > 0) {
                    while ($product = $result->fetch_assoc()) {
                        echo renderProductCard($product);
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
                    <video autoplay loop muted playsinline class="banner-bg-image">
                        <source src="/images/Women.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <div class="banner-content">
                        <h1 class="banner-title">WOMEN'S COLLECTION</h1>
                        <p class="banner-subtitle">Explore elegant designs and premium fabrics crafted for the modern woman.</p>
                        <a href="#women-products" class="banner-cta">Shop Now</a>
                    </div>
                </div>
            </div>

            <main class="container">
                
                <?php
                    // ORIGINAL PHP LOGIC IS UNCHANGED
                    generateCarouselSection($conn, 'New Arrivals', 'new_arrivals', 'men');
                ?>
                
                <section class="products-section" style="margin-top: 60px;" id="women-products">
                    <h2 class="section-title">TRENDING IN WOMEN</h2>
                    <div class="static-grid">
                        <?php
                            // ORIGINAL PHP LOGIC IS UNCHANGED
                            $sql_main = "SELECT p.*, pi.image_path FROM products p 
                                         LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1 
                                         WHERE p.category = 'men'
                                         ORDER BY p.created_at DESC";
                            $result_main = $conn->query($sql_main);
                            if ($result_main && $result_main->num_rows > 0) {
                                while($product = $result_main->fetch_assoc()) {
                                    echo renderProductCard($product);
                                }
                            } else {
                                echo '<p style="text-align:center; grid-column: 1 / -1; color: #888;">No men\'s products found.</p>';
                            }
                        ?>
                    </div>
                </section>

                <?php
                    // ORIGINAL PHP LOGIC IS UNCHANGED
                    generateCarouselSection($conn, 'Bestsellers', 'best_seller', 'men');
                ?>

            </main>
            
            <?php
            $conn->close();
            ?>
        
        </div> <!-- End #content-wrap -->
        
        <?php 
        // FOOTER IS NOW CORRECTLY INCLUDED HERE
        include 'footer.php';
        ?>

    </div> <!-- End #page-container -->
    
    <button id="scrollToTopBtn" title="Go to top">
        <i class="fa-solid fa-arrow-up"></i>
        <span>TOP</span>
    </button>
    
    <script>
        // Page-specific JavaScript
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
        });
    </script>
</body>
</html>