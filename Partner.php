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
    <title>Partner Program - ThreadFusion</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">

    <style>
    /* ---
    Final Refined & Responsive Stylesheet
    Method: Mobile-First Responsive Design
    --- */

    /* --- 1. Global Styles & Variables --- */
    :root {
        --primary-color: #2a2a72;
        --secondary-color: #ff9f1c;
        --dark-color: #1a1a2e;
        --light-color: #f8f9fa;
        --text-dark: #333;
        --text-light: #e0e2f0;
        --text-muted: #b0b4c3;
        --border-color: #e9ecef;
        --font-main: 'Poppins', sans-serif;
        --font-heading: 'Playfair Display', serif;
        --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        --transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    html {
        scroll-behavior: smooth;
    }
    
    body {
        font-family: var(--font-main);
        background-color: var(--dark-color);
        color: var(--text-light);
        overflow-x: hidden;
    }

    .container {
        width: 90%;
        max-width: 1140px;
        margin: 0 auto;
    }

    img, video {
        max-width: 100%;
        height: auto;
    }

    /* --- 2. Animations & Utility Classes --- */
    .animated-section, .slide-in, .slide-in-left, .slide-in-right, .zoom-in {
        opacity: 0;
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        will-change: transform, opacity;
    }
    .slide-in { transform: translateY(40px); }
    .slide-in-left { transform: translateX(-40px); }
    .slide-in-right { transform: translateX(40px); }
    .zoom-in { transform: scale(0.9); }
    .visible {
        opacity: 1;
        transform: none;
    }

    /* --- 3. Typography & Buttons --- */
    .section {
        padding: 4rem 0;
    }
    .section-title {
        text-align: center;
        font-family: var(--font-heading);
        font-size: 2.5rem;
        margin-bottom: 1rem;
        line-height: 1.2;
    }
    .section-subtitle {
        text-align: center;
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto 3rem auto;
        color: var(--text-muted);
    }
    .btn {
        display: inline-block;
        padding: 16px 35px;
        background: var(--secondary-color);
        color: var(--dark-color);
        text-decoration: none;
        font-size: 1rem;
        font-weight: 700;
        border-radius: 50px;
        transition: var(--transition);
        border: none;
        box-shadow: 0 5px 20px rgba(255, 159, 28, 0.2);
    }
    .btn:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 10px 30px rgba(255, 159, 28, 0.4);
    }

    /* Hero Section */
    .hero {
        height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
        overflow: hidden;
        padding: 4rem 0;
        background-image: url("images/partner.webp");
        background-size: cover;
        background-position: center;
    }
    
    .hero::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(26, 26, 46, 0.3), rgba(26, 26, 46, 0.1));
        z-index: 2;
    }
    .hero-content {
        position: relative;
        z-index: 3;
        animation: fadeInDown 1.5s ease-out forwards;
    }
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2.8rem, 10vw, 3.5rem);
        text-shadow: 0 5px 25px rgba(0,0,0,0.5);
        margin: 0; 
    line-height: 1;
    }
    .hero h1 span { color: var(--secondary-color); }
    .hero p {
        margin-top: 30px;
        font-size: 1.1rem;
        color: white;
        margin-bottom: 2.5rem;
        line-height: 1.7;
    }

    /* Section Backgrounds */
    .section-dark { background: linear-gradient(145deg, var(--dark-color), var(--primary-color)); }
    .section-light { background-color: var(--light-color); color: var(--text-dark); }
    .section-light .section-title,
    .section-light .section-subtitle {
        color: var(--text-dark);
    }
    .section-light .section-subtitle {
        color: #555;
    }

    /* Partners Section */
    .partners-section {
        background: linear-gradient(180deg, #f0f2f5, var(--light-color));
    }

    }
    .founders-grid { 
        display: flex; 
        flex-direction: column;
        align-items: center;
        gap: 2rem;
    }
    .founder-card { 
        text-align: center;
        max-width: 350px;
    }
    .founder-card img {
        width: 100%;
        max-width: 250px;
        border-radius: 15px;
        margin-bottom: 1rem;
    }
    .founder-card h3 {
        font-family: var(--font-heading);
        font-size: 1.8rem;
        color: var(--primary-color);
    }
    .founder-card .role {
        color: var(--secondary-color);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .founder-card p {
        line-height: 1.6;
        color: #555;
    }
    .collab-cross img {
        width: 100px;
    }

    /* Process Timeline Section */
    .process-timeline {
        position: relative;
        margin: 2rem auto 0;
    }
    .process-timeline::after {
        content: '';
        position: absolute;
        width: 4px;
        background-color: var(--secondary-color);
        top: 0;
        bottom: 0;
        left: 20px; /* Mobile: line on the left */
        z-index: 1;
    }
    .process-step {
        padding: 10px 0 10px 60px; /* Mobile: all content to the right */
        position: relative;
        margin-bottom: 20px;
    }
    .process-step::after {
        content: '';
        position: absolute;
        width: 25px;
        height: 25px;
        left: 8px; /* Mobile: dot on the left line */
        background-color: var(--light-color);
        border: 4px solid var(--secondary-color);
        top: 25px;
        border-radius: 50%;
        z-index: 2;
    }
    .process-content {
        padding: 20px;
        background-color: white;
        border-radius: 8px;
        box-shadow: var(--box-shadow);
        border-left: 5px solid var(--primary-color);
    }
    .process-content h3 { color: var(--primary-color); margin-bottom: 10px; font-family: var(--font-heading); }
    .process-content p { color: var(--text-dark); }

    /* Testimonials Section */
    .testimonial-grid { display: grid; grid-template-columns: 1fr; gap: 2rem; }
    .testimonial-card { background: #FFFFFF; padding: 2.5rem; border-radius: 10px; border-left: 5px solid var(--secondary-color); box-shadow: var(--box-shadow); transition: var(--transition); }
    .testimonial-card:hover { transform: translateY(-8px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
    .testimonial-card p { font-style: italic; margin: 0 0 1rem 0; line-height: 1.7; color: var(--text-dark); }
    .testimonial-author { font-weight: bold; color: var(--primary-color); }

    /* FAQ Section */
    .faq-accordion { max-width: 800px; margin: 0 auto; }
    .faq-item { background: transparent; border: 1px solid var(--border-color); margin-bottom: 10px; border-radius: 8px; overflow: hidden; }
    .faq-question { width: 100%; background: #fff; border: none; color: var(--text-dark); padding: 1.5rem; font-size: 1.1rem; font-weight: 600; text-align: left; cursor: pointer; position: relative; }
    .faq-question::after { content: '+'; position: absolute; right: 1.5rem; font-size: 1.8rem; transition: transform 0.3s ease; color: var(--primary-color); }
    .faq-item.active .faq-question::after { transform: rotate(45deg); }
    .faq-answer { max-height: 0; overflow: hidden; transition: max-height 0.5s ease-out; background: #fff; }
    .faq-answer p { padding: 0 1.5rem 1.5rem 1.5rem; margin: 0; line-height: 1.7; color: #555; }
    
    /* CTA Section */
    .cta-section {
        background: var(--dark-color);
        position: relative;
        overflow: hidden;
        text-align: center;
    }
    .cta-section .section-title{
        color: white;
    }
    .cta-section .container { position: relative; z-index: 2; }
    .cta-section .btn { animation: pulse 2s infinite; }
    @keyframes pulse {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 159, 28, 0.7); }
        70% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(255, 159, 28, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 159, 28, 0); }
    }
    .shape {
        position: absolute;
        background: var(--secondary-color);
        border-radius: 50%;
        opacity: 0.05;
        z-index: 1;
        animation: move 15s infinite alternate;
    }
    .shape1 { width: 150px; height: 150px; top: 10%; left: 5%; }
    .shape2 { width: 50px; height: 50px; top: 70%; left: 10%; animation-duration: 12s; }
    .shape3 { width: 100px; height: 100px; top: 25%; right: 5%; animation-duration: 18s; }
    .shape4 { width: 120px; height: 120px; bottom: 10%; right: 15%; animation-duration: 10s; }
    @keyframes move {
        from { transform: translate(0, 0) rotate(0deg); }
        to { transform: translate(40px, -40px) rotate(90deg); }
    }

    /* --- 5. Tablet & Desktop Styles --- */
    @media (min-width: 768px) {
        .section {
            padding: 6rem 0;
        }
        .section-title {
            font-size: 3rem;
        }
        .section-subtitle {
            font-size: 1.2rem;
        }
        .hero h1 {
            font-size: clamp(3.5rem, 7vw, 5.5rem);
        }
        .hero p {
            font-size: 1.3rem;
        }

        /* Partners Section - Desktop */
        .founders-grid {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: start; /* Align to top */
            gap: 2rem;
            max-width: 900px;
            margin: 0 auto;
        }
        .collab-cross {
            margin-top: 5rem; /* Vertically center the cross a bit */
        }
        .collab-cross img {
            width: 150px;
        }
        
        /* Process Timeline - Desktop */
        .process-timeline::after {
            left: 50%;
            margin-left: -2px;
        }
        .process-step {
            padding: 10px 40px;
            width: 50%;
        }
        .process-step.left { left: 0; padding-left: 0; }
        .process-step.right { left: 50%; padding-right: 0; }
        .process-step::after {
            right: -12.5px;
            left: auto; /* Reset mobile left positioning */
        }
        .process-step.right::after {
            left: -12.5px;
            right: auto;
        }
        .process-step.right .process-content {
            border-left: none;
            border-right: 5px solid var(--primary-color);
        }

        /* Testimonials - Desktop */
        .testimonial-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
    .section-dark .section-title {
        color: white;
    }
    </style>
</head>
<body>
    <?php 
        include 'WhatsApp.php';
        ?>

<?php include 'header.php'; ?>
    
<main>
    <div class="hero">
        <div class="hero-content">
            <h1><span>Where Quality</span></h1>
            <h1><span>Meets Quantity</span></h1>
            <p>Join our partner program and unlock massive discounts on bulk T-shirt orders. Let's create something amazing together.</p>
            <a href="Templates.php" class="btn">Start Your Project</a>
        </div>
    </div>

    <!-- Meet the Partners Section -->
    <section class="section partners-section section-light" id="partners">
        <div class="container animated-section">
            <h2 class="section-title">Meet the Partners</h2>
            <p class="section-subtitle">The driving force behind our commitment to creativity and quality.</p>
            
            <div class="partner-video slide-in">
                <video autoplay muted loop playsinline>
                    <source src="webv.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>

            <div class="founders-grid">
                <div class="founder-card slide-in">
                    <img src="images/logod.webp" alt="WebArcLight Logo">
                    <h3>WebArcLight</h3>
                    <p class="role">IT Company</p>
                    <p>Delivering cutting-edge web development and IT consulting services tailored to your business needs across India.</p>
                </div>
                
                <div class="collab-cross zoom-in">
                    <img src="images/Copilotss_logo.png" alt="Partnership Logo">
                </div>
                
                <div class="founder-card slide-in">
                    <img src="images/logo-threadfusion.webp" alt="ThreadFusion Logo">
                    <h3>ThreadFusion</h3>
                    <p class="role">Printing Website</p>
                    <p>Your trusted partner for vibrant, professional printing solutions. We offer customized services to elevate your brand's presence.</p>
                </div>
            </div>
        </div>
    </section>
        
    <!-- How It Works Section -->
    <section class="section section-light" id="how-it-works">
        <div class="container animated-section">
            <h2 class="section-title">Our Simple 4-Step Process</h2>
            <p class="section-subtitle">From idea to delivery, we've streamlined everything to make your bulk order effortless.</p>
            <div class="process-timeline">
                <div class="process-step left slide-in-right">
                    <div class="process-content">
                        <h3>1. Design & Quote</h3>
                        <p>Use our design studio or upload your own art. Get an instant price with our smart quoting system.</p>
                    </div>
                </div>
                <div class="process-step right slide-in-left">
                    <div class="process-content">
                        <h3>2. Mockup & Approval</h3>
                        <p>Our team creates a detailed digital mockup for your review. We won't print until you're 100% happy.</p>
                    </div>
                </div>
                <div class="process-step left slide-in-right">
                    <div class="process-content">
                        <h3>3. Production</h3>
                        <p>Your order moves to our state-of-the-art facility where we bring your designs to life with precision.</p>
                    </div>
                </div>
                <div class="process-step right slide-in-left">
                    <div class="process-content">
                        <h3>4. Ship & Deliver</h3>
                        <p>We carefully pack and ship your order to your doorstep, with tracking every step of the way.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section section-dark">
        <div class="container animated-section">
            <h2 class="section-title">Our Partners Love Us</h2>
            <p class="section-subtitle">Don't just take our word for it. Here's what our clients have to say.</p>
            <div class="testimonial-grid">
                <div class="testimonial-card slide-in">
                    <p>"The quality is unparalleled and the bulk discount made our new merch line possible. The team was incredibly helpful throughout the entire process!"</p>
                    <p class="testimonial-author">- Alex, Streetwear Brand Owner</p>
                </div>
                <div class="testimonial-card slide-in" style="transition-delay: 100ms;">
                    <p>"Fast turnaround for our annual company event. The shirts looked fantastic and everyone loved them. We'll be back next year for sure."</p>
                    <p class="testimonial-author">- Sarah, Corporate Event Planner</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section section-light">
        <div class="container animated-section">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq-accordion">
                <div class="faq-item slide-in">
                    <button class="faq-question">What is the minimum order for a discount?</button>
                    <div class="faq-answer"><p>Our discount tiers start at just 10 T-shirts, making it accessible for even small groups to save!</p></div>
                </div>
                <div class="faq-item slide-in">
                    <button class="faq-question">Can I mix and match T-shirt sizes and colors?</button>
                    <div class="faq-answer"><p>Absolutely! Your total quantity counts towards the discount, regardless of size or color variations. Some premium colors may have a slight surcharge.</p></div>
                </div>
                <div class="faq-item slide-in">
                    <button class="faq-question">What is the average turnaround time?</button>
                    <div class="faq-answer"><p>Standard production time is 7-10 business days after design approval. We also offer rush production options if you're on a tight deadline.</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section section">
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
        <div class="shape shape4"></div>
        <div class="container animated-section">
            <h2 class="section-title">Ready to Start Your Project?</h2>
            <p class="section-subtitle">Let's create something amazing. Click the button to head to our design studio and bring your vision to life.</p>
            <a href="Templates.php" class="btn">Customize Your T-Shirts</a>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    
    // --- Intersection Observer for animations ---
    const observerOptions = { root: null, rootMargin: '0px', threshold: 0.1 };
    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    document.querySelectorAll('.animated-section, .slide-in, .slide-in-left, .slide-in-right, .zoom-in').forEach(el => observer.observe(el));
    
    // --- FAQ Accordion Logic ---
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', () => {
            const isActive = item.classList.contains('active');
            // Close all other items for a classic accordion feel
            faqItems.forEach(i => {
                if (i !== item) {
                    i.classList.remove('active');
                    i.querySelector('.faq-answer').style.maxHeight = null;
                }
            });
            // Toggle the clicked one
            item.classList.toggle('active');
            const answer = item.querySelector('.faq-answer');
            if (item.classList.contains('active')) {
                answer.style.maxHeight = answer.scrollHeight + 'px';
            } else {
                answer.style.maxHeight = null;
            }
        });
    });
});
</script>

</body>
</html>