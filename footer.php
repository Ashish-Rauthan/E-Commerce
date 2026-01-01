<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>T-Shirt Printing - Creative Footer</title>

<!-- 1. EXTERNAL DEPENDENCIES (Required for Icons and Fonts) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<!-- 2. CSS STYLES -->
<style>
    /* ========================= VARIABLES ========================= */
    :root {
        --primary-color: #2a2a72;
        --secondary-color: #ff9f1c;
        --accent-color: #ff6b6b;
        --dark-color: #1a1a1a;
        --light-color: #f8f9fa;
        --text-color: #333;
        --light-text: #fff;
        --success-color: #28a745;
        --font-main: 'Poppins', sans-serif;
        --font-heading: 'Playfair Display', serif;
        --transition: all 0.3s ease;
    }

    /* ========================= BASIC PAGE SETUP (for demonstration) ========================= */
    body {
        font-family: var(--font-main);
        margin: 0;
        background-color: var(--light-color);
        color: var(--text-color);
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .page-content {
        flex-grow: 1; /* Pushes the footer to the bottom */
        padding: 40px 20px;
        text-align: center;
    }

    .page-content h1 {
        font-family: var(--font-heading);
        font-size: 3.5rem;
    }


    /* ========================= NEW FOOTER STYLES ========================= */
    .footer-creative {
        color: var(--light-text);
        line-height: 1.7;
        text-align: left;
    }

    /* --- Top CTA Section --- */
    .footer-top-cta {
        background: linear-gradient(to right, #6a11cb, #ff6b6b);
        padding: 40px 20px;
        text-align: center;
    }

    .footer-top-cta h2 {
        font-family: var(--font-heading);
        font-size: 2.2rem;
        margin: 0 0 15px 0;
        color: #fff;
    }

    .footer-top-cta p {
        margin: 0 0 25px 0;
        font-size: 1.1rem;
        opacity: 0.9;
    }

    .cta-button {
        background-color: var(--secondary-color);
        color: var(--dark-color);
        padding: 15px 35px;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        border-radius: 50px;
        transition: var(--transition);
        display: inline-block;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .cta-button:hover {
        background-color: #fff;
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    }

    /* --- Main Footer Content --- */
    .footer-main-content {
        background-color: var(--dark-color);
        background-image: url("data:image/svg+xml,%3Csvg width='6' height='6' viewBox='0 0 6 6' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'%3E%3Cpath d='M5 0h1L0 6V5zM6 5v1H5z'/%3E%3C/g%3E%3C/svg%3E");
        padding: 70px 0 50px;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .footer-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
        margin-bottom: 50px;
    }

    .footer-col {
        flex: 1 1 260px;
        min-width: 240px;
    }

    .footer-col h4 {
        font-family: var(--font-heading);
        color: var(--light-color);
        margin-bottom: 25px;
        font-size: 1.5rem;
        font-weight: 700;
        position: relative;
        padding-bottom: 10px;
        margin-top: 0;
    }

    .footer-col h4::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        background-color: var(--secondary-color);
        height: 3px;
        width: 50px;
        border-radius: 3px;
    }

    .footer-col.about .footer-brand-name {
        font-family: var(--font-heading);
        color: var(--secondary-color);
        font-size: 1.6rem;
        margin: 0 0 15px 0;
    }

    .footer-col.about p {
        font-size: 0.95rem;
        margin-bottom: 20px;
    }
    
    .footer-col ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-col ul li {
        margin-bottom: 12px;
    }

    .footer-col ul li a {
        color: var(--light-text);
        text-decoration: none;
        transition: var(--transition);
        display: inline-block;
    }

    .footer-col ul li a:hover {
        color: var(--secondary-color);
        transform: translateX(8px);
    }

    .social-links a {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        height: 44px;
        width: 44px;
        background-color: rgba(255, 255, 255, 0.1);
        margin: 0 10px 10px 0;
        border-radius: 50%;
        color: var(--light-color);
        transition: var(--transition);
    }

    .social-links a:hover {
        background-color: var(--secondary-color);
        color: var(--dark-color);
        transform: translateY(-5px) scale(1.1);
    }

    .newsletter-form {
        display: flex;
        margin: 25px 0 15px;
        border-radius: 5px;
        overflow: hidden;
        border: 1px solid var(--primary-color);
    }

    .newsletter-form input {
        flex-grow: 1; padding: 12px; border: none;
        background-color: #fff; color: var(--text-color);
        outline: none; font-family: var(--font-main);
    }

    .newsletter-form button {
        padding: 12px 20px; border: none;
        background-color: var(--secondary-color);
        color: var(--dark-color); font-weight: 600;
        cursor: pointer; transition: var(--transition);
    }
    .newsletter-form button:hover { background-color: var(--accent-color); }

    #newsletter-message {
        font-size: 14px; height: 18px; display: block;
    }

    .inspiration-gallery {
        margin-top: 25px;
        width: 100%;
        overflow: hidden;
    }

    .gallery-track {
        display: flex;
        animation: scrollGallery 30s linear infinite;
        width: calc(150px * 8);
    }

    .gallery-img {
        width: 130px;
        height: 130px;
        margin-right: 20px;
        border-radius: 10px;
        overflow: hidden;
        flex-shrink: 0;
        transition: var(--transition);
        border: 2px solid rgba(255,255,255,0.2);
    }
    .gallery-img img { width: 100%; height: 100%; object-fit: cover; }
    .gallery-img:hover { transform: scale(1.1); border-color: var(--secondary-color); z-index: 10; }

    @keyframes scrollGallery {
        0% { transform: translateX(0); }
        100% { transform: translateX(calc(-150px * 4)); }
    }
    
    @keyframes scrollGalleryMobile {
    0% { 
        transform: translateX(0); 
    }
    100% { 
        /* Corresponds to 4 images at 100px each (90px width + 10px margin) */
        transform: translateX(calc(-100px * 4)); 
    }
}

    /* --- Footer Bottom --- */
    .footer-bottom {
        background-color: #0a0a21;
        padding: 25px 0;
        font-size: 0.9rem;
    }

    .footer-bottom .footer-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .footer-bottom-right {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px 30px;
        justify-content: center;
    }

    .payment-icons i {
        font-size: 2rem; margin: 0 5px; color: var(--light-text);
        opacity: 0.7; transition: var(--transition);
    }
    .payment-icons i:hover {
        opacity: 1; color: var(--secondary-color);
    }

    .footer-legal a {
        color: var(--light-text); text-decoration: none;
        margin-left: 20px; transition: var(--transition);
    }
    .footer-legal a:hover { color: var(--secondary-color); }


    /* --- COMPLETE RESPONSIVE STYLES --- */
    
    @media (max-width: 992px) {
        .footer-grid {
            justify-content: space-between;
            align-items: flex-start;
        }

        .footer-col.about,
        .footer-col.inspired {
            flex: 1 1 48%;
            min-width: 300px;
            margin-bottom: 30px;
        }

        .footer-col.links {
            flex: 1 1 45%;
            min-width: 200px;
            margin-bottom: 30px;
        }

        .footer-bottom .footer-container {
            flex-direction: column;
            justify-content: center;
            text-align: center;
            gap: 10px;
        }

        .footer-bottom-right {
            justify-content: center;
        }
    }
/* ========================================================== */
/*    FINAL & DEFINITIVE MOBILE STYLES (max-width: 767px)     */
/* ========================================================== */
@media (max-width: 767px) {
    
    /* 1. Reset the parent container */
    .footer-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 0; /* Resets row and column gap to zero */
    }

    /* 2. Set base styles for ALL columns on mobile */
    .footer-col {
        box-sizing: border-box; /* Ensures padding is included in width */
        margin-bottom: 40px;    /* Provides vertical space between rows */
        min-width: 0;           /* CRITICAL: Allows flex items to shrink properly */
    }

    /* 3. Force 'About' and 'Get Inspired' to be full-width */
    .footer-col.about,
    .footer-col.inspired {
        width: 100%;
        flex: 1 0 100%; /* Explicitly set flex properties for full width */
        text-align: center;
    }

    /* 4. Force 'Shop' and 'Create & Help' into a two-column layout */
    .footer-col.links {
        width: 50%;
        flex: 0 0 50%;   /* CRITICAL: Overrides flex-basis for a strict 50% width */
        padding: 0 10px; /* Creates a small gutter between the columns */
        text-align: left;
    }
    
    /* === 5. FIX FOR INSPIRATION GALLERY OVERFLOW === */
    .gallery-img {
        width: 90px;   /* Smaller image size for mobile */
        height: 90px;
        margin-right: 10px; /* Smaller margin */
    }
    
    .gallery-track {
        /* Recalculate width based on new mobile image size */
        width: calc(100px * 8); /* (90px width + 10px margin) * 8 images */
        
        /* Use the new mobile-specific animation */
        animation-name: scrollGalleryMobile; 
    }

    /* 6. Align heading underlines correctly */
    .footer-col.about h4::after,
    .footer-col.inspired h4::after {
        left: 50%;
        transform: translateX(-50%);
    }

    .footer-col.links h4::after {
        left: 10px; /* Match the padding */
        transform: none;
    }

    /* 7. Center other elements as before */
    .social-links {
        justify-content: center;
    }
    .newsletter-form {
        max-width: 350px;
        margin-left: auto;
        margin-right: auto;
    }
    .footer-bottom .footer-container {
        flex-direction: column;
        text-align: center;
    }
}

</style>
</head>
<body>


<!-- 4. FOOTER HTML -->
<footer class="footer-creative">
   
    <!-- Main Footer Content -->
    <div class="footer-main-content">
        <div class="footer-container">
            <div class="footer-grid">
                <!-- Column 1: About & Brand -->
                <div class="footer-col about">
                    <h4>About</h4>
                    <h3 class="footer-brand-name">THREADFUSION</h3>
                    <p>We empower creativity by providing top-tier printing on premium apparel. Your vision, our passion.</p>
                    <div class="social-links">
                        <a href="https://www.instagram.com/webarclight/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/webarclight" aria-label="x com"><i class="fab fa-x-twitter"></i></a>
                        <a href="https://www.instagram.com/webarclight/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        
                    </div>
                </div>

                <!-- Column 2: Links -->
                <div class="footer-col links">
                    <h4>Shop</h4>
                    <ul>
                        <li><a href="index.php#new-arrivals-section">New Arrivals</a></li>
                        <li><a href="index.php#new-best-seller">Best Sellers</a></li>
                        <li><a href="#">Graphic Tees</a></li>
                        <li><a href="#">Hoodies & Sweatshirts</a></li>
                        <li><a href="#">Accessories</a></li>
                    </ul>
                </div>
                
                <!-- Column 3: Links -->
                <div class="footer-col links">
                    <h4>Create & Help</h4>
                     <ul>
                        <li><a href="Templates.php">Customize a T-Shirt</a></li>
                        <li><a href="Contact.php">Contact Us</a></li>
                        <li><a href="faq.php">FAQ</a></li>
                        <li><a href="ShippingReturn.php">Shipping Policy</a></li>
                         <li><a href="Cancel&Refund.php">Cancel & Refund Policy</a></li>
                        <li><a href="#">Order Tracking</a></li>
                    </ul>
                </div>

                <!-- Column 4: Newsletter & Inspiration -->
                <div class="footer-col inspired">
                    <h4>Get Inspired</h4>
                    <p>Sign up for design tips, new product alerts, and exclusive deals.</p>
                    <form class="newsletter-form" id="newsletter-form" novalidate>
                        <input type="email" id="newsletter-email" placeholder="your.email@example.com" required>
                        <button type="submit">Join</button>
                    </form>
                    <span id="newsletter-message"></span>

                    <!-- Inspiration Gallery -->
                    <div class="inspiration-gallery" id="inspiration-gallery">
                        <div class="gallery-track">
                             <!-- Use your own images. These are placeholders. Doubled for seamless loop -->
                            <div class="gallery-img"><img src="images/f1.webp" alt="Custom T-shirt design 1"></div>
                            <div class="gallery-img"><img src="images/f2.webp" alt="Custom T-shirt design 2"></div>
                            <div class="gallery-img"><img src="images/f3.webp" alt="Custom T-shirt design 3"></div>
                            <div class="gallery-img"><img src="images/f4.webp" alt="Custom T-shirt design 4"></div>
                            <!-- Repeat the images for a seamless loop -->
                            <div class="gallery-img"><img src="images/f1.webp" alt="Custom T-shirt design 1"></div>
                            <div class="gallery-img"><img src="images/f2.webp" alt="Custom T-shirt design 2"></div>
                            <div class="gallery-img"><img src="images/f3.webp" alt="Custom T-shirt design 3"></div>
                            <div class="gallery-img"><img src="images/f4.webp" alt="Custom T-shirt design 4"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom Bar -->
    <div class="footer-bottom">
        <div class="footer-container">
            <p>© 2025 ThreadFusion. All Rights Reserved.</p>
            <div class="footer-bottom-right">
                <div class="payment-icons">
                    <i class="fab fa-cc-visa" aria-label="Visa"></i>
                    <i class="fab fa-cc-mastercard" aria-label="Mastercard"></i>
                    <i class="fab fa-cc-paypal" aria-label="Paypal"></i>
                    <i class="fab fa-cc-apple-pay" aria-label="Apple Pay"></i>
                </div>
                <div class="footer-legal">
                    <a href="PrivacyandPolicy.php">Privacy Policy</a>
                    <a href="Terms&Conditions.php">Terms of Service</a>
                    <a href="cookies.php">Cookies</a>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- FOOTER HTML END -->


<!-- 5. JAVASCRIPT -->
<script>
    // Self-invoking function to keep script contained and avoid global conflicts.
    (function() {
        // --- Newsletter Form Logic ---
        const newsletterForm = document.getElementById('newsletter-form');
        if (newsletterForm) {
            const emailInput = document.getElementById('newsletter-email');
            const messageElement = document.getElementById('newsletter-message');
            
            newsletterForm.addEventListener('submit', function(event) {
                event.preventDefault();
                
                if (emailInput.checkValidity()) {
                    messageElement.style.color = 'var(--success-color)';
                    messageElement.textContent = 'Thank you for subscribing!';
                    emailInput.value = '';
                    setTimeout(() => { messageElement.textContent = ''; }, 5000);
                } else {
                    messageElement.style.color = 'var(--accent-color)';
                    messageElement.textContent = 'Please enter a valid email address.';
                    setTimeout(() => { messageElement.textContent = ''; }, 5000);
                }
            });
        }

        // --- Inspiration Gallery Logic ---
        const gallery = document.getElementById('inspiration-gallery');
        if (gallery) {
            const track = gallery.querySelector('.gallery-track');
            gallery.addEventListener('mouseenter', () => {
                track.style.animationPlayState = 'paused';
            });
            gallery.addEventListener('mouseleave', () => {
                track.style.animationPlayState = 'running';
            });
        }

    })();
</script>

</body>
</html>