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
    <title>Our Story | ThreadFusion – Custom Printing in Dehradun</title>
    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Basic SEO -->
    <title>Our Story | ThreadFusion – Custom Printing in Dehradun</title>
    <meta name="description" content="Discover ThreadFusion's journey from a bold idea to Dehradun’s top custom apparel platform. Meet our founders and explore how we turn creativity into wearable art." />
    <meta name="keywords" content="ThreadFusion, custom printing Dehradun, apparel design, wearable art, DTG printing, Harshit Mayank, WebArcLight, printing startup India" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="https://www.threadfusion.in/about-us" />

    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="Our Story | ThreadFusion – Custom Printing in Dehradun" />
    <meta property="og:description" content="Explore the origin and mission of ThreadFusion. We bring your creative ideas to life with premium custom apparel printing." />
    <meta property="og:image" content="https://via.placeholder.com/1200x630/2a2a72/ffffff?text=ThreadFusion+Story" />
    <meta property="og:url" content="https://www.threadfusion.in/about-us" />
    <meta property="og:type" content="website" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Our Story | ThreadFusion – Custom Printing in Dehradun" />
    <meta name="twitter:description" content="Discover how ThreadFusion is redefining custom apparel through quality, innovation, and creativity." />
    <meta name="twitter:image" content="https://via.placeholder.com/1200x630/2a2a72/ffffff?text=ThreadFusion+Story" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        /* --- CSS Variables --- */
        :root {
            --primary-color: #2a2a72;
            --secondary-color: #ff9f1c;
            --accent-color: #ff6b6b;
            --dark-color: #1a1a2e;
            --light-color: #f8f9fa;
            --text-color: #333;
            --light-text-on-dark: #e9ecef;
            --light-text: #6c757d;
            --border-color: #e9ecef;
            --success-color: #28a745;
            --font-main: 'Poppins', sans-serif;
            --font-heading: 'Playfair Display', serif;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        /* --- General Resets & Body --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--font-main);
            background-color: var(--light-color);
            color: var(--text-color);
            line-height: 1.7;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .container { max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; }

        /* --- Animation --- */
        .fade-in-up {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }
        .fade-in-up.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        
/* --- Hero Section --- */
.hero {
    /* Set the desired height. min-height is more flexible. */
    min-height: 80vh; 

    /* Background image properties */
    background-image: url("images/AboutUs.webp");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    
    /* Flexbox properties to perfectly center the text */
    display: flex;
    align-items: center;
    justify-content: center;
    
    /* Other necessary styles */
    position: relative;
    overflow: hidden;
    color: white; /* Ensures text is readable on the dark photo */
    text-align: center; /* Good practice for centered content */
}


.hero-content {
    position: relative;
    z-index: 2;
}

.hero h1 {
    font-family: var(--font-heading);
    font-size: 3.8rem;
    line-height: 1.2;
    color: var(--light-color);
    max-width: 800px;
    margin: 0 auto 1.5rem auto;
}

.hero h1 span {
    color: var(--secondary-color);
}

        /* --- General Section Styling --- */
        .section { padding: 6rem 0; }
        .section.bg-white { background-color: #fff; }
        .section-header { text-align: center; margin-bottom: 4rem; }
        .section-header h2 { 
            font-family: var(--font-heading);
            font-size: 2.75rem; 
            color: var(--primary-color); 
            margin-bottom: 1rem; 
        }
        .section-header p { 
            font-size: 1.1rem; 
            max-width: 600px; 
            margin: 0 auto; 
            color: var(--primary-color); 
        }

        /* --- Interactive Timeline Section --- */
        .timeline-wrapper { position: relative; max-width: 800px; margin: 0 auto; }
        .timeline-wrapper::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            top: 0;
            bottom: 0;
            width: 3px;
            background-color: var(--border-color);
        }
        #timeline-progress {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            top: 0;
            width: 3px;
            background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
            height: 0;
            transition: height 0.1s linear;
        }
        .timeline-item { position: relative; margin-bottom: 4rem; display: flex; justify-content: space-between; align-items: center; }
        .timeline-item:last-child { margin-bottom: 0; }
        
        .timeline-dot {
            position: absolute;
            left: 50%;
            top: 15px;
            transform: translateX(-50%);
            width: 20px;
            height: 20px;
            background-color: var(--border-color);
            border: 4px solid var(--light-color);
            border-radius: 50%;
            transition: var(--transition);
        }
        .timeline-item.active .timeline-dot {
            background-color: var(--primary-color);
            transform: translateX(-50%) scale(1.2);
        }
        .timeline-content {
            width: 45%;
            padding: 1.5rem;
            background-color: rgba(255, 255, 255, 0.8);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: var(--box-shadow);
            backdrop-filter: blur(10px);
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .timeline-item.active .timeline-content { opacity: 1; transform: translateY(0); }
        .timeline-item:nth-child(odd) .timeline-content { text-align: right; transition-delay: 0.1s; }
        .timeline-item:nth-child(even) .timeline-content { transition-delay: 0.1s; }
        .timeline-item:nth-child(odd) { flex-direction: row-reverse; }
        
        .timeline-content .year {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }
        .timeline-content h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 0.5rem;
        }

        /* --- Our Process Section --- */
        .process-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem; }
        .process-card {
            text-align: center;
            border-radius: 16px;
            padding: 2rem 1.5rem;
            transition: var(--transition);
            background-color: var(--light-color);
            border: 1px solid var(--border-color);
        }
        .process-card:hover { transform: translateY(-10px); box-shadow: var(--box-shadow); }
        .process-icon {
            font-size: 1.5rem;
            font-weight: 700;
            font-family: auto;
            width: 70px;
            height: 70px;
            margin: 0 auto 1.5rem auto;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--primary-color);
            color: var(--light-color);
            border: 2px solid var(--primary-color);
        }
        .process-card h3 { font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-color); }

        /* --- Founders Section --- */
        .founders-grid { 
            display: grid; 
            grid-template-columns: 1fr auto 1fr; 
            align-items: center;
            gap: 2rem;
            max-width: 900px; 
            margin: 0 auto; 
        }
        .founder-card { 
            text-align: center; 
            position: relative;
        }
        .founder-card img {
            width: 100%; 
            max-width: 280px; 
            height: auto;     
            border-radius: 15px;
            object-fit: contain;
        }

        .founder-card h3 { font-family: var(--font-heading); font-size: 1.5rem; }
        .founder-card .role { color: var(--secondary-color); font-weight: 600; margin-bottom: 1rem; }
        
        

        /* --- Responsive Design --- */
        @media (max-width: 1024px) {
            .hero h1 { font-size: 3.2rem; }
            .section-header h2 { font-size: 2.5rem; }
            .process-grid { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
            .founders-grid { gap: 1.5rem; }
        }
        @media (max-width: 768px) {
            .hero { padding: 6rem 0; }
            .hero h1 { font-size: 2.8rem; }
            .section { padding: 4rem 0; }
            .section-header h2 { font-size: 2.2rem; }
            .timeline-wrapper::before, #timeline-progress { left: 20px; transform: translateX(0); }
            .timeline-dot { left: 20px; transform: translateX(-50%); }
            .timeline-item.active .timeline-dot { transform: translateX(-50%) scale(1.2); }
            .timeline-item { flex-direction: column !important; align-items: flex-start; margin-bottom: 2.5rem; }
            .timeline-content { width: calc(100% - 40px); margin-left: 40px; text-align: left !important; }
            .founders-grid { 
                grid-template-columns: 1fr; 
                grid-template-rows: auto auto auto;
                gap: 1rem;
            }
            .collab-cross {
                margin: 1rem auto;
                transform: rotate(45deg);
            }
            .collab-cross:hover {
                transform: rotate(135deg);
            }
            .cta-section h2 { font-size: 2.2rem; }
        }
        @media (max-width: 480px) {
            body { line-height: 1.6; }
            .container { padding: 0 1rem; }
            .hero h1 { font-size: 2.2rem; }
            .hero p { font-size: 1rem; }
            .section-header h2 { font-size: 2rem; }
            .section-header p { font-size: 1rem; }
            .process-grid { grid-template-columns: 1fr; }
            .founder-card img { width: 120px; height: 120px; }
            .cta-section { padding: 4rem 1.5rem; }
            .cta-section h2 { font-size: 1.8rem; }
            .cta-btn { padding: 0.8rem 2rem; font-size: 0.9rem; }
            .collab-cross {
                width: 60px;
                height: 60px;
            }
        }
                /* --- Feature Section (NEW for alternating layout) --- */
        .feature-section .container {
            display: flex;
            align-items: center;
            gap: 3rem;
        }
        .feature-content, .feature-image {
            flex: 1; /* Each column takes up 50% of the space */
        }
        /* Style the text content */
        .feature-content h2 {
            font-family: var(--font-heading);
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        .feature-content p {
            font-size: 1.1rem;
            line-height: 1.8;
        }
        /* Style the image */
        .feature-image img {
            width: 100%;
            border-radius: 15px;
            box-shadow: var(--box-shadow);
        }

        /* This simple rule reverses the order for every second section! */
        .feature-section:nth-of-type(even) .container {
            flex-direction: row-reverse;
        }

        /* --- Make it responsive for mobile --- */
        @media (max-width: 768px) {
            .feature-section .container {
                flex-direction: column !important; /* Stack columns on mobile */
                gap: 2rem;
            }
            .feature-content h2 {
                font-size: 2rem;
                text-align: center;
            }
             .feature-content p {
                text-align: center;
            }
        }
        
    </style>
</head>
<body>
    <?php 
        include 'WhatsApp.php';
        ?>
        
    <?php include 'header.php'; ?>

    <header class="hero">
    <div class="container fade-in-up hero-content">
        <h1>We turn brilliant ideas into <span>wearable art</span>.</h1>
    </div>
</header>


    <main>
        <!-- Interactive Timeline Section -->
        <section class="section">
            <div class="container">
                <div class="section-header fade-in-up">
                    <h2>Our Journey</h2>
                    <p>Follow our story from a simple idea to Dehradun's premier custom apparel solution.</p>
                </div>
                <div class="timeline-wrapper">
                    <div id="timeline-progress"></div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <p class="year">2025</p>
                            <h3>The Spark of an Idea</h3>
                            <p>Founders Harshit and Mayank identify a need for a high-quality, digital-first custom printing service in the region.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <p class="year">Early 2025</p>
                            <h3>ThreadFusion is Born</h3>
                            <p>Our website launches, offering a seamless online design experience. The first official ThreadFusion order is printed and shipped.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <p class="year">Late 2025</p>
                            <h3>Technology Upgrade</h3>
                            <p>We invest in state-of-the-art Direct-to-Garment (DTG) printers to offer photorealistic quality and expand our capabilities.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <p class="year">2026</p>
                            <h3>Expanding Our Reach</h3>
                            <p>Having served hundreds of happy customers in Uttarakhand, we begin shipping our custom creations all across India.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Craft / Process Section -->
        <section class="section bg-white">
            <div class="container">
                <div class="section-header fade-in-up">
                    <h2>The Art of the Craft</h2>
                    <p>Perfection is a process. We've refined ours to ensure every piece we produce is a masterpiece of quality and precision.</p>
                </div>
                <div class="process-grid">
                    <div class="process-card fade-in-up" style="transition-delay: 0.1s;">
                        <div class="process-icon">01</div>
                        <h3>Design & Consult</h3>
                        <p>It starts with your vision. Upload a design or work with us to create the perfect artwork.</p>
                    </div>
                    <div class="process-card fade-in-up" style="transition-delay: 0.2s;">
                        <div class="process-icon">02</div>
                        <h3>Digital Proofing</h3>
                        <p>We create a detailed digital mockup for your approval, ensuring every color and detail is correct.</p>
                    </div>
                    <div class="process-card fade-in-up" style="transition-delay: 0.3s;">
                        <div class="process-icon">03</div>
                        <h3>Precision Printing</h3>
                        <p>Our advanced printers bring your design to life with vibrant, durable, and eco-friendly inks.</p>
                    </div>
                    <div class="process-card fade-in-up" style="transition-delay: 0.4s;">
                        <div class="process-icon">04</div>
                        <h3>Quality Assurance</h3>
                        <p>Every garment is meticulously inspected for print quality and construction before shipping.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- ============================================= -->
        <!-- == NEW INDIVIDUAL FEATURE SECTIONS START HERE == -->
        <!-- ============================================= -->

        <!-- Section 1: Provide Customization -->
        <section class="section bg-white feature-section">
            <div class="container">
                <div class="feature-image fade-in-up">
                    <img src="images/img_1.webp" alt="Custom T-shirt design tool interface">
                </div>
                <div class="feature-content fade-in-up">
                    <h2>Unleash Your Creativity with Full Customization</h2>
                    <p>Your vision, your way. We provide a seamless platform for you to upload your artwork, add text, and adjust colors. Our team is also here to help you refine your ideas into a print-perfect design.</p>
                </div>
            </div>
        </section>

        <!-- Section 2: Multiple Categories -->
        <section class="section feature-section">
            <div class="container">
                <div class="feature-image fade-in-up">
                    <img src="images/img_2.webp" alt="Collection of custom hoodies, t-shirts, and caps">
                </div>
                <div class="feature-content fade-in-up">
                    <h2>Explore a World of Possibilities</h2>
                    <p>From classic crewneck tees and cozy hoodies to professional polos and accessories, we offer a wide range of high-quality apparel. Choose the perfect canvas for your message, brand, or event.</p>
                </div>
            </div>
        </section>
        
        <!-- Section 3: 3D Models -->
        <section class="section bg-white feature-section">
            <div class="container">
                <div class="feature-image fade-in-up">
                    <img src="images/img_3.webp" alt="Interactive 3D model of a T-shirt with a custom design">
                </div>
                <div class="feature-content fade-in-up">
                    <h2>Visualize Your Design in Stunning 3D</h2>
                    <p>No more guesswork. Our cutting-edge 3D modeling tool allows you to see an interactive, photorealistic preview of your custom apparel. Rotate, zoom, and inspect every detail before you even place your order.</p>
                </div>
            </div>
        </section>

        <!-- Section 4: Pre-Built Designs -->
        <section class="section feature-section">
            <div class="container">
                <div class="feature-image fade-in-up">
                    <img src="images/img_4.webp" alt="Gallery of pre-built design templates for various themes">
                </div>
                <div class="feature-content fade-in-up">
                    <h2>Jumpstart Your Vision with Pre-Built Designs</h2>
                    <p>Need inspiration or a quick start? Browse our curated library of professionally crafted, ready-to-use design templates. They are fully customizable to fit your specific needs and style.</p>
                </div>
            </div>
        </section>

        <!-- Section 5: Delivery -->
        <section class="section bg-white feature-section">
            <div class="container">
                <div class="feature-image fade-in-up">
                    <img src="images/img_5.webp" alt="A neatly packaged ThreadFusion order ready for shipping">
                </div>
                <div class="feature-content fade-in-up">
                    <h2>Seamless & Reliable Delivery, Nationwide</h2>
                    <p>Once your masterpiece is printed and passes our rigorous quality checks, we package it with care and ship it directly to your doorstep. We proudly deliver our custom creations all across India.</p>
                </div>
            </div>
        </section>
        <!-- Founders Section with Collaboration Cross -->
      
        <!-- CTA Section -->
        
    </main>

    <?php include 'footer.php'; ?>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // --- On-Scroll Fade-In Animation ---
            const faders = document.querySelectorAll('.fade-in-up');
            const appearOptions = { threshold: 0.1, rootMargin: "0px 0px -50px 0px" };
            const appearOnScroll = new IntersectionObserver(function(entries, appearOnScroll) {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    appearOnScroll.unobserve(entry.target);
                });
            }, appearOptions);
            faders.forEach(fader => appearOnScroll.observe(fader));

            // --- Interactive Timeline Logic ---
            const timeline = document.querySelector('.timeline-wrapper');
            if (timeline) {
                const timelineProgress = document.getElementById('timeline-progress');
                const timelineItems = document.querySelectorAll('.timeline-item');
                const handleScroll = () => {
                    const timelineRect = timeline.getBoundingClientRect();
                    const viewportHeight = window.innerHeight;
                    if (timelineRect.top < viewportHeight && timelineRect.bottom > 0) {
                        let progress = (viewportHeight - timelineRect.top) / timelineRect.height;
                        progress = Math.min(1, Math.max(0, progress));
                        timelineProgress.style.height = (progress * 100) + '%';
                        const activationPoint = viewportHeight * 0.5;
                        timelineItems.forEach(item => {
                            const itemRect = item.getBoundingClientRect();
                            if (itemRect.top < activationPoint) item.classList.add('active');
                            else item.classList.remove('active');
                        });
                    }
                };
                window.addEventListener('scroll', handleScroll);
                handleScroll();
            }
        });
    </script>
</body>
</html>