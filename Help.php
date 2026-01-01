<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
} //#c562df
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Support Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            /* Enhanced Color Palette */
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #3b82f6;
            --accent: #10b981;
            --accent-light: #34d399;
            --warning: #f59e0b;
            --danger: #ef4444;
            --success: #22c55e;

            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #94a3b8;
            --text-white: #ffffff;

            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --bg-dark: #0f172a;
            /* Enhanced Glass Effect */
            --bg-glass: rgba(255, 255, 255, 0.1);
            --bg-glass-dark: rgba(15, 23, 42, 0.1);

            --border: rgba(255, 255, 255, 0.2);
            --border-light: #e2e8f0;
            --shadow: rgba(0, 0, 0, 0.1);
            --shadow-dark: rgba(0, 0, 0, 0.25);

            /* More Dynamic Gradients */
            --gradient-primary: linear-gradient(135deg, #6366f1 0%, #3b82f6 100%);
            --gradient-secondary: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            --gradient-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-dark: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            --aurora-gradient: radial-gradient(ellipse at top left, rgba(99, 102, 241, 0.2), transparent 50%),
                radial-gradient(ellipse at bottom right, rgba(59, 130, 246, 0.2), transparent 50%);


            --radius: 16px;
            --radius-small: 8px;
            --radius-large: 24px;
            --spacing: 1rem;
            /* Smoother Transitions */
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-bounce: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            color: var(--text-primary);
            background: var(--bg-secondary);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content {
            flex-grow: 1;
        }

        /* Loading Screen */
        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: var(--bg-secondary);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .loading-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader {
            width: 60px;
            height: 60px;
            border: 3px solid var(--primary-dark);
            border-top: 3px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Background Elements */
        .bg-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: var(--gradient-primary);
            opacity: 0.1;
            animation: float 12s ease-in-out infinite;
        }

        .floating-shape:nth-child(1) {
            width: 120px;
            height: 120px;
            top: 15%;
            left: 5%;
            animation-delay: 0s;
        }

        .floating-shape:nth-child(2) {
            width: 80px;
            height: 80px;
            top: 70%;
            right: 10%;
            animation-delay: 4s;
        }

        .floating-shape:nth-child(3) {
            width: 150px;
            height: 150px;
            bottom: 10%;
            left: -5%;
            animation-delay: 8s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg) scale(1);
            }

            50% {
                transform: translateY(-40px) rotate(180deg) scale(1.1);
            }
        }

        @keyframes slideInRight {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Hero Section */
        .hero {
            position: relative;
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            text-align: center;
            padding: 2rem;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('https://images.unsplash.com/photo-1557804506-669a67965ba0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80') center/cover;
            opacity: 1;
            z-index: 0;
            animation: zoom-in-out 20s ease-in-out infinite;
        }

        @keyframes zoom-in-out {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            color: var(--text-white);
        }

        .hero h1 {
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 900;
            margin-bottom: 2rem;
            /* Creative text gradient */
            background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            opacity: 0;
            transform: translateY(50px);
            animation: fadeInUp 1s ease forwards;
            animation-delay: 0.5s;
        }

        .hero p {
            font-size: 1.5rem;
            font-weight: 400;
            opacity: 0.9;
            margin-bottom: 3rem;
            transform: translateY(30px);
            animation: fadeInUp 1s ease forwards;
            animation-delay: 1s;
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 2rem;
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            color: var(--text-white);
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s ease forwards;
            animation-delay: 1.5s;
        }

        .cta-button:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            background: var(--primary);
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* Support Cards */
        .support-section {
            padding: 6rem 0;
            position: relative;
            background: var(--aurora-gradient);
        }

        .support-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2.5rem;
            margin-top: 2rem;
            position: relative;
            z-index: 10;
        }

        .support-card {
            background: var(--bg-glass-dark);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-large);
            padding: 3rem 2rem 2rem;
            text-align: center;
            position: relative;
            transition: var(--transition-bounce);
            opacity: 0;
            transform: translateY(60px);
        }

        .support-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .support-card:hover {
            transform: translateY(-20px) scale(1.02);
            box-shadow: 0 40px 80px rgba(99, 102, 241, 0.2);
            border-color: var(--primary);
        }

        .card-icon {
            position: absolute;
            top: -40px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 80px;
            background: var(--gradient-primary);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--text-white);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.3);
            transition: var(--transition);
        }

        .support-card:hover .card-icon {
            transform: translateX(-50%) rotateY(180deg);
            box-shadow: 0 30px 60px rgba(99, 102, 241, 0.4);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }

        .card-description {
            color: var(--text-secondary);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .feature-list {
            list-style: none;
            text-align: left;
            max-width: 280px;
            margin: 0 auto;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            padding: 0.5rem;
            border-radius: var(--radius-small);
            transition: var(--transition);
        }

        .feature-list li:hover {
            background: rgba(99, 102, 241, 0.1);
            transform: translateX(10px);
            color: var(--primary);
        }

        .feature-list li i {
            color: var(--accent);
            font-size: 1.1rem;
        }

        /* Video Section */
        .video-section {
            padding: 6rem 0;
            background: var(--bg-primary);
            border-radius: var(--radius-large);
            margin: 4rem 0;
            position: relative;
            overflow: hidden;
        }

        .video-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gradient-primary);
            opacity: 0.05;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .section-header.visible {
            opacity: 1;
            transform: translateY(0);
            transition: var(--transition-bounce);
        }

        .section-title {
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 800;
            margin-bottom: 1rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }

        .video-container {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
            border-radius: var(--radius-large);
            overflow: hidden;
            box-shadow: 0 40px 80px var(--shadow);
            opacity: 0;
            transform: scale(0.9);
            transition: var(--transition-bounce);
        }

        .video-container.visible {
            opacity: 1;
            transform: scale(1);
        }

        .video-wrapper {
            position: relative;
            width: 100%;
            background: var(--bg-dark);
            border-radius: var(--radius-large);
            overflow: hidden;
        }

        .video-player {
            width: 100%;
            height: auto;
            aspect-ratio: 16/9;
            background: var(--bg-dark);
            border-radius: var(--radius-large);
            outline: none;
        }

        .video-player::-webkit-media-controls-panel {
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
        }

        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(2px);
            cursor: pointer;
            transition: var(--transition);
            opacity: 1;
            pointer-events: all;
        }

        .video-overlay.hidden {
            opacity: 0;
            pointer-events: none;
        }

        .video-overlay:hover {
            background: rgba(0, 0, 0, 0.4);
        }

        .play-button {
            width: 100px;
            height: 100px;
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 3px solid var(--text-white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--text-white);
            transition: var(--transition);
            animation: pulse 2s infinite;
            position: relative;
            left: 5px;
        }

        .play-button:hover {
            transform: scale(1.1);
            background: var(--primary);
        }

        .video-info {
            position: absolute;
            bottom: 2rem;
            left: 2rem;
            right: 2rem;
            color: var(--text-white);
            text-align: left;
        }

        .video-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        .video-duration {
            font-size: 0.9rem;
            opacity: 0.9;
            background: rgba(0, 0, 0, 0.5);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            display: inline-block;
        }

        /* Custom video controls styling */
        .video-player::-webkit-media-controls {
            overflow: visible !important;
        }

        .video-player::-webkit-media-controls-enclosure {
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            border-radius: 0 0 var(--radius-large) var(--radius-large);
        }

        .video-player::-webkit-media-controls-play-button,
        .video-player::-webkit-media-controls-pause-button {
            background-color: var(--primary);
            border-radius: 50%;
        }

        .video-player::-webkit-media-controls-timeline {
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            margin: 0 10px;
        }

        .video-player::-webkit-media-controls-current-time-display,
        .video-player::-webkit-media-controls-time-remaining-display {
            color: var(--text-white);
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
        }

        @keyframes pulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4);
            }

            50% {
                box-shadow: 0 0 0 20px rgba(255, 255, 255, 0);
            }
        }

        /* FAQ Section */
        .faq-section {
            padding: 6rem 0;
            background: var(--bg-primary);
        }

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            background: var(--bg-secondary);
            border-radius: var(--radius);
            margin-bottom: 1rem;
            overflow: hidden;
            transition: var(--transition);
            opacity: 0;
            transform: translateY(20px);
            border: 1px solid var(--border-light);
        }

        .faq-item:hover {
            border-color: var(--primary);
        }

        .faq-item.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .faq-question {
            padding: 2rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            color: var(--text-primary);
        }

        .faq-item.active .faq-question,
        .faq-question:hover {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
        }

        .faq-answer {
            padding: 0 2rem;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .faq-item.active .faq-answer {
            padding: 0 2rem 2rem;
            max-height: 200px;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        .faq-icon {
            transition: var(--transition);
            color: var(--primary);
        }

        /* Contact Section */
        .contact-section {
            padding: 6rem 0;
            background: var(--gradient-dark);
            color: var(--text-white);
            position: relative;
            overflow: hidden;
        }

        .contact-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, var(--primary) 0%, transparent 70%);
            opacity: 0.1;
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
            position: relative;
            z-index: 2;
        }

        .contact-card {
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: var(--radius-large);
            padding: 2rem;
            text-align: center;
            transition: var(--transition-bounce);
            opacity: 0;
            transform: translateY(40px);
        }

        .contact-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .contact-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 30px 60px rgba(99, 102, 241, 0.3);
            border-color: var(--primary);
        }

        .contact-icon-wrapper {
            width: 80px;
            height: 80px;
            background: var(--gradient-secondary);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            transition: var(--transition);
        }

        .contact-card:hover .contact-icon-wrapper {
            transform: rotateY(180deg);
        }

        .contact-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .contact-info {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            opacity: 0.9;
        }

        .contact-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: var(--primary);
            color: var(--text-white);
            text-decoration: none;
            border-radius: var(--radius);
            font-weight: 600;
            transition: var(--transition);
        }

        .contact-button:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.4);
        }

        /* Scroll to Top */
        .scroll-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-white);
            font-size: 1.5rem;
            cursor: pointer;
            opacity: 0;
            transform: translateY(100px);
            transition: var(--transition-bounce);
            z-index: 1000;
            border: none;
        }

        .scroll-top.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-top:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.4);
        }

        /* ========================= RESPONSIVE BREAKPOINTS ========================= */

        /* Large desktops & wide screens (≥1400px) */
        @media (min-width: 1400px) {
            .footer-container {
                max-width: 1320px;
                padding: 0 40px;
            }

            .footer-col h4 {
                font-size: 1.8rem;
            }
        }

        /* Standard desktops & laptops (1200px–1399px) */
        @media (max-width: 1399px) {
            .footer-container {
                max-width: 1140px;
            }
        }

        /* Medium laptops & tablets landscape (992px–1199px) */
        @media (max-width: 1199px) {
            .footer-container {
                max-width: 960px;
            }

            .footer-col h4 {
                font-size: 1.3rem;
            }
        }

        /* Tablets portrait (768px–991px) → already handled, but reinforce */
        @media (max-width: 991px) {
            .footer-col {
                flex: 1 1 45%;
                margin-bottom: 25px;
            }

            .footer-bottom .footer-container {
                flex-direction: column;
                text-align: center;
                gap: 12px;
            }

            .footer-bottom-right {
                justify-content: center;
            }
        }

        /* Mobiles landscape & small tablets (576px–767px) */
        @media (max-width: 767px) {
            .footer-grid {
                flex-direction: column;
                text-align: center;
            }

            .footer-col {
                flex: 1 1 100%;
                width: 100%;
                margin-bottom: 35px;
            }

            .footer-col h4::after {
                left: 50%;
                transform: translateX(-50%);
            }

            .social-links {
                justify-content: center;
            }
        }

        /* Extra small devices (≤575px) */
        @media (max-width: 575px) {
            .footer-top-cta h2 {
                font-size: 1.6rem;
            }

            .footer-top-cta p {
                font-size: 1rem;
            }

            .cta-button {
                padding: 12px 25px;
                font-size: 0.9rem;
            }

            .footer-col h4 {
                font-size: 1.2rem;
            }

            .gallery-img {
                width: 100px;
                height: 100px;
                margin-right: 12px;
            }

            .payment-icons i {
                font-size: 1.6rem;
            }
        }

        /* Additional animations */
        .stagger-1 {
            animation-delay: 0.1s;
        }

        .stagger-2 {
            animation-delay: 0.2s;
        }

        .stagger-3 {
            animation-delay: 0.3s;
        }

        .stagger-4 {
            animation-delay: 0.4s;
        }

        .stagger-5 {
            animation-delay: 0.5s;
        }

        .stagger-6 {
            animation-delay: 0.6s;
        }
    </style>
</head>

<body>
    <?php
    include 'WhatsApp.php';
    ?>

    <?php
    include 'header.php';
    ?>
    <div class="Main-content">
        <!-- Loading Screen -->
        <div class="loading-screen" id="loading">
            <div class="loader"></div>
        </div>

        <!-- Background Elements -->
        <div class="bg-elements">
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
        </div>

        <!-- Hero Section -->
        <section id="hero" class="hero">
            <div class="hero-content">
                <h1>How Can We Help You?</h1>
                <p>Experience premium support with our comprehensive help center, detailed tutorials, and expert assistance.</p>
                <a href="#support" class="cta-button">
                    <i class="fas fa-rocket"></i>
                    Get Started
                </a>
            </div>
        </section>

        <!-- Support Cards Section -->
        <section id="support" class="support-section">
            <div class="container">
                <div class="support-grid">
                    <div class="support-card stagger-1">
                        <div class="card-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h3 class="card-title">Placing Orders</h3>
                        <p class="card-description">Step-by-step guidance through our seamless ordering process with premium design tools and secure checkout.</p>
                        <ul class="feature-list">
                            <li><i class="fas fa-check-circle"></i> Product Selection</li>
                            <li><i class="fas fa-check-circle"></i> Design Creation</li>
                            <li><i class="fas fa-check-circle"></i> Secure Checkout</li>
                            <li><i class="fas fa-check-circle"></i> Order Tracking</li>
                        </ul>
                    </div>

                    <div class="support-card stagger-2">
                        <div class="card-icon">
                            <i class="fas fa-palette"></i>
                        </div>
                        <h3 class="card-title">Design Tools</h3>
                        <p class="card-description">Unlock your creativity with our advanced design suite featuring real-time previews and professional templates.</p>
                        <ul class="feature-list">
                            <li><i class="fas fa-check-circle"></i> 3D Live Preview</li>
                            <li><i class="fas fa-check-circle"></i> Custom Uploads</li>
                            <li><i class="fas fa-check-circle"></i> Premium Fonts</li>
                            <li><i class="fas fa-check-circle"></i> Vector Graphics</li>
                        </ul>
                    </div>

                    <div class="support-card stagger-3">
                        <div class="card-icon">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <h3 class="card-title">Account Management</h3>
                        <p class="card-description">Manage your profile, preferences, and order history with ease through our intuitive dashboard.</p>
                        <ul class="feature-list">
                            <li><i class="fas fa-check-circle"></i> Profile Updates</li>
                            <li><i class="fas fa-check-circle"></i> Order History</li>
                            <li><i class="fas fa-check-circle"></i> Security Settings</li>
                            <li><i class="fas fa-check-circle"></i> Preferences</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Video Tutorial Section -->
        <section id="video" class="video-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Master Our Platform</h2>
                    <p class="section-subtitle">Watch our comprehensive tutorial to learn how to create stunning custom designs in minutes.</p>
                </div>
                <div class="video-container">
                    <div class="video-wrapper">
                        <video id="tutorialVideo" class="video-player" preload="metadata" controls controlsList="nodownload" poster="">
                            <source src="webv.mp4" type="video/mp4">
                            <source src="videos/tutorial.webm" type="video/webm">
                            <p>Your browser doesn't support HTML video. Here is a <a href="videos/tutorial.mp4">link to the video</a> instead.</p>
                        </video>
                        <div class="video-overlay" id="videoOverlay" onclick="playVideo()">
                            <div class="play-button">
                                <i class="fas fa-play"></i>
                            </div>
                            <div class="video-info">
                                <div class="video-title">Master Our Design Tool</div>
                                <div class="video-duration">
                                    <i class="fas fa-clock"></i> Tutorial Duration: <span id="videoDuration">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="faq-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Frequently Asked Questions</h2>
                    <p class="section-subtitle">Find quick answers to the most common questions about our platform and services.</p>
                </div>
                <div class="faq-container">
                    <div class="faq-item stagger-1">
                        <button class="faq-question">
                            How do I create my first design?
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </button>
                        <div class="faq-answer">
                            Simply select a product, choose your preferred style, and use our intuitive design tool to add text, images, and graphics. Our real-time 3D preview shows exactly how your design will look.
                        </div>
                    </div>

                    <div class="faq-item stagger-2">
                        <button class="faq-question">
                            What file formats can I upload?
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </button>
                        <div class="faq-answer">
                            We support PNG, JPG, SVG, and PDF files. For best quality, we recommend using high-resolution images (300 DPI) and vector formats when possible.
                        </div>
                    </div>

                    <div class="faq-item stagger-3">
                        <button class="faq-question">
                            How long does shipping take?
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </button>
                        <div class="faq-answer">
                            Standard shipping takes 5-7 business days, while express shipping takes 2-3 business days. You'll receive tracking information once your order ships.
                        </div>
                    </div>

                    <div class="faq-item stagger-4">
                        <button class="faq-question">
                            Can I modify my order after placing it?
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </button>
                        <div class="faq-answer">
                            Orders can be modified within 1 hour of placement. After production begins, changes may not be possible. Contact our support team immediately for assistance.
                        </div>
                    </div>

                    <div class="faq-item stagger-5">
                        <button class="faq-question">
                            What is your return policy?
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </button>
                        <div class="faq-answer">
                            We offer a 30-day satisfaction guarantee. If you're not happy with your order, contact us for a full refund or replacement within 30 days of delivery.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Get Expert Support</h2>
                    <p class="section-subtitle">Our dedicated support team is here to help you succeed. Reach out through any of these channels.</p>
                </div>
                <div class="contact-grid">
                    <div class="contact-card stagger-1">
                        <div class="contact-icon-wrapper">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3 class="contact-title">Email Support</h3>
                        <p class="contact-info">Get detailed assistance via email. Response within 2 hours during business hours.</p>
                        <a href="mailto:support@company.com" class="contact-button">
                            <i class="fas fa-paper-plane"></i>
                            Send Email
                        </a>
                    </div>

                    <div class="contact-card stagger-2">
                        <div class="contact-icon-wrapper">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h3 class="contact-title">Live Chat</h3>
                        <p class="contact-info">Instant support through our live chat system. Available 24/7 for immediate assistance.</p>
                        <a href="#" onclick="startChat()" class="contact-button">
                            <i class="fas fa-comment-dots"></i>
                            Start Chat
                        </a>
                    </div>

                    <div class="contact-card stagger-3">
                        <div class="contact-icon-wrapper">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h3 class="contact-title">Phone Support</h3>
                        <p class="contact-info">Speak directly with our experts. Available Monday-Friday, 9 AM to 6 PM EST.</p>
                        <a href="tel:+1-555-0123" class="contact-button">
                            <i class="fas fa-phone-alt"></i>
                            Call Now
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <!-- Scroll to Top Button -->
    <button class="scroll-top" id="scrollTop" onclick="scrollToTop()">
        <i class="fas fa-arrow-up"></i>
    </button>

    <?php include 'footer.php'; ?>

    <script>
        // Loading Screen
        window.addEventListener('load', function() {
            setTimeout(() => {
                document.getElementById('loading').classList.add('hidden');
            }, 200);
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.support-card, .section-header, .video-container, .faq-item, .contact-card');
            animatedElements.forEach(el => observer.observe(el));
        });

        // FAQ Functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', function() {
                const faqItem = this.parentNode;
                const wasActive = faqItem.classList.contains('active');

                // Close all FAQ items
                document.querySelectorAll('.faq-item').forEach(item => {
                    item.classList.remove('active');
                });

                // Open clicked item if it wasn't active
                if (!wasActive) {
                    faqItem.classList.add('active');
                }
            });
        });

        // Smooth scrolling for navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Scroll to top functionality
        window.addEventListener('scroll', function() {
            const scrollTop = document.getElementById('scrollTop');
            if (window.pageYOffset > 300) {
                scrollTop.classList.add('visible');
            } else {
                scrollTop.classList.remove('visible');
            }
        });

        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Video placeholder functionality
        function playVideo() {
            const video = document.getElementById('tutorialVideo');
            const overlay = document.getElementById('videoOverlay');

            // Hide overlay and play video
            overlay.classList.add('hidden');
            video.play();
        }

        // Enhanced video functionality
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('tutorialVideo');
            const overlay = document.getElementById('videoOverlay');
            const durationSpan = document.getElementById('videoDuration');

            // Load video metadata to get duration and first frame
            video.addEventListener('loadedmetadata', function() {
                const duration = Math.floor(video.duration);
                const minutes = Math.floor(duration / 60);
                const seconds = duration % 60;
                durationSpan.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;

                // Set video to first frame
                video.currentTime = 0.1;
            });

            // Show overlay when video is paused or ended
            video.addEventListener('pause', function() {
                if (!video.ended) {
                    setTimeout(() => {
                        overlay.classList.remove('hidden');
                    }, 1000);
                }
            });

            video.addEventListener('ended', function() {
                overlay.classList.remove('hidden');
                video.currentTime = 0.1; // Reset to first frame
            });

            // Hide overlay when video starts playing
            video.addEventListener('play', function() {
                overlay.classList.add('hidden');
            });

            // Handle video click to play/pause
            video.addEventListener('click', function() {
                if (video.paused) {
                    video.play();
                } else {
                    video.pause();
                }
            });
        });

        // Chat functionality
        function startChat() {
            alert('Live chat would open here. This is a demo implementation.');
        }

        // Add scroll-based header effects
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.floating-nav');
            if (nav) {
                if (window.pageYOffset > 100) {
                    nav.style.background = 'rgba(255, 255, 255, 0.1)';
                    nav.style.backdropFilter = 'blur(20px)';
                    nav.style.borderRadius = '16px';
                    nav.style.padding = '0.5rem';
                } else {
                    nav.style.background = 'transparent';
                    nav.style.backdropFilter = 'none';
                    nav.style.padding = '0';
                }
            }
        });

        // Parallax effect for floating shapes
        window.addEventListener('scroll', function() {
            const shapes = document.querySelectorAll('.floating-shape');
            const scrolled = window.pageYOffset;

            shapes.forEach((shape, index) => {
                const rate = scrolled * -0.5 * (index + 1);
                shape.style.transform = `translateY(${rate}px)`;
            });
        });

        // Add loading animations with stagger effect
        window.addEventListener('load', function() {
            setTimeout(() => {
                const staggerElements = document.querySelectorAll('[class*="stagger-"]');
                staggerElements.forEach(el => {
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(30px)';
                    el.style.transition = 'all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
                });

                setTimeout(() => {
                    staggerElements.forEach((el, index) => {
                        setTimeout(() => {
                            el.style.opacity = '1';
                            el.style.transform = 'translateY(0)';
                        }, index * 100);
                    });
                }, 500);
            }, 1000);
        });
    </script>

</body>

</html>