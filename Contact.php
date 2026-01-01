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
    <title>Contact Us - ThreadFusion Printers</title>
    
    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        /* --- CSS Variables (Unified Design System) --- */
        :root {
            --primary-color: #2a2a72;
            --secondary-color: #ff9f1c;
            --accent-color: #ff6b6b;
            --dark-color: #1a1a2e;
            --light-color: #f8f9fa;
            --text-color: #333;
            --light-text-on-dark: #e9ecef; /* For text on dark backgrounds */
            --light-text: #0f1d2a;
            --new-color:#0f1d2a;
            --border-color: #e9ecef;
            --success-color: #28a745;
            --font-main: 'Poppins', sans-serif;
            --font-heading: 'Playfair Display', serif;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        /* --- General Resets & Body --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--font-main);
            background-color: var(--light-color);
            color: var(--text-color);
            line-height: 1.6;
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
            text-align: center;
            padding: 8rem 0;
            background-image: linear-gradient(rgba(26, 26, 46, 0.85), rgba(42, 42, 114, 0.4)), url('images/Contact.webp');
            background-size: cover;
            background-position: center;
        }
        .hero h1 {
            font-family: var(--font-heading);
            font-size: 3.8rem;
            line-height: 1.1;
            color: var(--light-color);
            max-width: 800px;
            margin: 0 auto 1.5rem auto;
        }
        .hero h1 span {
            color: var(--secondary-color);
        }
        .hero p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            color: var(--light-text-on-dark); /* Updated for readability */
        }
        
        /* --- General Section Styling --- */
        .section { padding: 6rem 0; }
        .section-header { text-align: center; margin-bottom: 4rem; }
        .section-header h2 {
            font-family: var(--font-heading);
            font-size: 2.75rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        .section-header p { font-size: 1.1rem; max-width: 600px; margin: 0 auto; color: var(--new-color); }

        /* --- Main Contact Section --- */
        .contact-grid {
            display: grid;
            grid-template-columns: 3fr 2fr;
            gap: 2.5rem;
            align-items: flex-start;
        }

        /* --- Contact Form Card --- */
        .form-card {
            background-color: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: var(--box-shadow);
        }
        .form-card h3 {
            font-family: var(--font-heading);
            font-size: 1.75rem;
            margin-bottom: 2rem;
            color: var(--primary-color);
        }
        .form-group { margin-bottom: 1.5rem; }
        .form-group.hidden { display: none; }
        .form-group label { display: block; font-weight: 500; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--text-color); }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 0.9rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-family: var(--font-main);
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--light-color);
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(42, 42, 114, 0.2);
            background-color: #fff;
        }
        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }
        .submit-btn:hover { 
            box-shadow: 0 8px 20px -5px rgba(42, 42, 114, 0.4); 
            transform: translateY(-3px); 
            background: linear-gradient(90deg, var(--accent-color), var(--secondary-color));
        }
        .form-submitted-view { text-align: center; padding: 4rem 1rem; display: none; }
        .form-submitted-view h3 {
            font-family: var(--font-heading);
            font-size: 1.75rem;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }
        .form-submitted-view p { color: var(--new-color); }


        /* --- Info Column --- */
        .info-wrapper { display: flex; flex-direction: column; gap: 1.5rem; }
        .info-card {
            background: #FFFFFF;
            padding: 1.5rem;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: var(--box-shadow);
        }
        .info-card h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--dark-color);
        }
        .info-item { display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1rem; }
        .info-item:last-child { margin-bottom: 0; }
        .info-icon {
            flex-shrink: 0;
            color: var(--primary-color);
            margin-top: 3px;
        }
        .info-icon svg { width: 20px; height: 20px; }
        .info-details a { color: var(--dark-color); text-decoration: none; font-weight: 500; transition: var(--transition); }
        .info-details a:hover { color: var(--secondary-color); }
        .info-details p { font-size: 0.95rem; color: var(--dark-color); }
        
        /* --- FAQ Section --- */
        .faq-grid { max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 1rem; }
        details {
            background-color: #FFFFFF;
            padding: 1.5rem;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            transition: var(--transition);
            box-shadow: var(--box-shadow);
        }
        details[open] { border-color: var(--primary-color); }
        summary {
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            list-style: none; /* Hide default arrow */
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--dark-color);
        }
        summary::-webkit-details-marker { display: none; }
        .faq-content { padding-top: 1rem; color: var(--new-color); }
        .faq-icon { transition: transform 0.3s ease; color: var(--primary-color); }
        details[open] .faq-icon { transform: rotate(45deg); color: var(--accent-color); }
        
        /* --- Responsive Design --- */
        @media (max-width: 1024px) {
            .contact-grid { grid-template-columns: 1fr; gap: 2.5rem; }
            .info-wrapper { flex-direction: row; gap: 2rem; }
            .info-card { flex: 1; }
        }
        @media (max-width: 768px) {
            .hero { padding: 6rem 0; }
            .hero h1 { font-size: 2.8rem; }
            .section { padding: 4rem 0; }
            .section-header h2 { font-size: 2.2rem; }
            .form-card { padding: 2rem; }
            .info-wrapper { flex-direction: column; gap: 1.5rem; }
        }
        @media (max-width: 480px) {
            .container { padding: 0 1rem; }
            .hero { padding: 4rem 0; }
            .hero h1 { font-size: 2.2rem; }
            .section-header h2 { font-size: 2rem; }
            .form-card { padding: 1.5rem; }
            details { padding: 1.25rem; }
            summary { font-size: 1rem; }
        }
    </style>
</head>
<body>
    
    <?php 
        include 'WhatsApp.php';
        ?>
        
    <?php include 'header.php'; ?>

    <header class="hero">
        <div class="container fade-in-up">
            <h1>How can we <span>help you?</span></h1>
            <p>We're here to answer your questions about orders, products, or anything else. Your satisfaction is our top priority.</p>
        </div>
    </header>

    <main>
        <section class="section">
            <div class="container">
                <div class="contact-grid">
                    <div class="form-card fade-in-up">
                        <div class="form-submitted-view" id="success-message">
                            <h3>Thank You!</h3>
                            <p>Your message is on its way. Our team will get back to you shortly.</p>
                        </div>
                        
                        <form id="contactForm">
                            <h3>Send us a Message</h3>
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required placeholder="Your Name">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required placeholder="you@example.com">
                            </div>
                            <div class="form-group">
                                <label for="inquiry-type">What's this about? *</label>
                                <select id="inquiry-type" name="inquiry-type" required>
                                    <option value="" disabled selected>Please select a reason...</option>
                                    <option value="order-status">Question about an order</option>
                                    <option value="return">Return or Exchange</option>
                                    <option value="product">Product Question</option>
                                    <option value="partnership">Partnership/Wholesale</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="form-group hidden" id="order-number-group">
                                <label for="order-number">Order Number</label>
                                <input type="text" id="order-number" name="order-number" placeholder="e.g., #TC12345">
                            </div>
                            <div class="form-group">
                                <label for="message">Your Message *</label>
                                <textarea id="message" name="message" required rows="4" placeholder="Tell us more..."></textarea>
                            </div>
                            <button type="submit" class="submit-btn">Send Message</button>
                        </form>
                    </div>

                    <div class="info-wrapper fade-in-up" style="transition-delay: 0.2s;">
                        <div class="info-card">
                            <h4>Direct Contact</h4>
                            <div class="info-item">
                                <div class="info-icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg></div>
                                <div class="info-details">
                                    <a href="mailto:support@ThreadFusion.com">support@ThreadFusion.com</a>
                                    <p>Best for detailed inquiries</p>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg></div>
                                <div class="info-details">
                                    <p>+91 (555) 123-4567</p>
                                    <p>Mon-Fri, 9am-5pm IST</p>
                                </div>
                            </div>
                        </div>
                        <div class="info-card">
                            <h4>Support Links</h4>
                             <div class="info-item">
                                <div class="info-icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-17.25 4.5v-1.875a3.375 3.375 0 013.375-3.375h1.5a1.125 1.125 0 011.125 1.125v-1.5a3.375 3.375 0 013.375-3.375H9.75" /></svg></div>
                                <div class="info-details">
                                    <a href="#">Track Your Order</a>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15m0 0l6.75-6.75M4.5 12l6.75 6.75" /></svg></div>
                                <div class="info-details">
                                    <a href="#">Returns & Exchanges</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="faq">
            <div class="container">
                <div class="section-header fade-in-up">
                    <h2>Common Questions</h2>
                    <p>Find quick answers below. If you can't find what you're looking for, just send us a message!</p>
                </div>
                <div class="faq-grid fade-in-up">
                    <details>
                        <summary>How can I track my order?<div class="faq-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></div></summary>
                        <p class="faq-content">Once your order has shipped, you'll receive an email with a tracking number. You can use this number on the courier's website to follow your package's journey.</p>
                    </details>
                    <details>
                        <summary>What is your return policy?<div class="faq-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></div></summary>
                        <p class="faq-content">We accept returns for non-customized items within 14 days of delivery. For customized items, we can only accept returns if there is a printing error or defect. Please contact us with your order number for assistance.</p>
                    </details>
                    <details>
                        <summary>How long does printing and shipping take?<div class="faq-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></div></summary>
                        <p class="faq-content">Standard production time is 3-5 business days. After that, shipping typically takes another 3-7 business days depending on your location. You will be notified via email at every step.</p>
                    </details>
                </div>
            </div>
        </section>

    </main>
    <?php include 'footer.php'; ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const faders = document.querySelectorAll('.fade-in-up');
            const appearOptions = { threshold: 0.1, rootMargin: "0px 0px -50px 0px" };
            const appearOnScroll = new IntersectionObserver(function(entries, appearOnScroll) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        appearOnScroll.unobserve(entry.target);
                    }
                });
            }, appearOptions);
            faders.forEach(fader => appearOnScroll.observe(fader));

            const contactForm = document.getElementById('contactForm');
            const successMessage = document.getElementById('success-message');
            const inquiryType = document.getElementById('inquiry-type');
            const orderNumberGroup = document.getElementById('order-number-group');
            const orderNumberInput = document.getElementById('order-number');

            inquiryType.addEventListener('change', function() {
                if (this.value === 'order-status' || this.value === 'return') {
                    orderNumberGroup.classList.remove('hidden');
                    orderNumberInput.required = true;
                } else {
                    orderNumberGroup.classList.add('hidden');
                    orderNumberInput.required = false;
                }
            });

            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                contactForm.style.display = 'none';
                successMessage.style.display = 'block';

                setTimeout(() => {
                    successMessage.style.display = 'none';
                    contactForm.style.display = 'block';
                    contactForm.reset();
                    orderNumberGroup.classList.add('hidden');
                    orderNumberInput.required = false;
                }, 4000);
            });
        });
    </script>

</body>
</html>