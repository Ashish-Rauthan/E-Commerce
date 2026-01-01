<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom T-Shirts - ThreadFusion</title>
    
    <!-- Google Fonts for "Poppins" and "Playfair Display" -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&family=Lobster&family=Pacifico&family=Oswald:wght@500&family=Raleway:wght@600&family=Playfair+Display:wght@600&family=Monoton&family=Fjalla+One&family=Dancing+Script:wght@600&family=Bebas+Neue&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        /* ========== GLOBAL STYLES & VARIABLES ========== */
        :root {
            --primary-color: #2a2a72;
            --secondary-color: #c562df;
            --dark-color: #1a1a2e;
            --light-color: #f8f9fa;
            --text-color: #333;
            --light-text: #6c757d;
            --border-color: #e9ecef;
            --success-color: #28a745;
            --accent-color: #e63946; /* Added for wishlist heart */
            --font-main: 'Poppins', sans-serif;
            --font-heading: 'Playfair Display', serif;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        html, body {
            height: 100%;
        }
        body {
            font-family: var(--font-main);
            color: var(--text-color);
            background-color: var(--light-color);
            line-height: 1.6;
            overflow-x: hidden; /* Prevent horizontal scroll */
        }
        #page-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        #content-wrap {
            flex: 1;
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
        
        /* ========== NEW 3D BANNER CAROUSEL STYLES ========== */
        .banner-carousel-container {
            background-color: var(--dark-color);
            margin-bottom: 10px;
            overflow: hidden;
            position: relative;
            height: 85vh; 
            box-shadow: var(--box-shadow);
        }
        .banner-carousel {
            width: 100%;
            height: 100%;
            position: relative;
        }
        .banner-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding: 40px 60px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.8s ease-in-out;
            z-index: 5;
        }
        .banner-slide.active {
            opacity: 1;
            z-index: 10;
            visibility: visible;
        }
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
        .banner-content {
            position: relative;
            z-index: 2;
            color: var(--light-color);
            max-width: 50%;
            margin: 0 auto;
            padding: 0 30px; 
            width: 100%;
            max-width: 1600px;
        }
        .banner-title {
            font-family: var(--font-heading);
            font-size: 38px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 15px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
        }
        .banner-subtitle {
            font-size: 16px;
            margin-bottom: 25px;
            opacity: 0.9;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
        }
        .banner-cta {
            display: inline-block;
            background-color: #c562df;
            color: white;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            transition: var(--transition);
            border: 2px solid #c562df;
        }
        .banner-cta:hover { background-color: transparent; color:#c562df; }
        .banner-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 11;
        }
        .banner-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: var(--transition);
            border: none;
            padding: 0;
        }
        .banner-dot.active { background-color: var(--light-color); transform: scale(1.2); }
        .banner-btn {
            position: absolute; top: 50%; transform: translateY(-50%); background-color: rgba(255, 255, 255, 0.8);
            border: none; border-radius: 50%; width: 50px; height: 50px; font-size: 22px; cursor: pointer;
            z-index: 12; box-shadow: 0 2px 8px rgba(0,0,0,0.2); transition: all 0.3s ease; opacity: 0;
            color: var(--dark-color); display: flex; align-items: center; justify-content: center;
        }
        .banner-carousel-container:hover .banner-btn { opacity: 1; }
        .banner-btn:hover { background-color: #fff; transform: translateY(-50%) scale(1.1); }
        .banner-prev-btn { left: 25px; }
        .banner-next-btn { right: 25px; }
        
        /* ========== MARQUEE CATEGORIES STYLES ========== */
        .marquee-container { margin-top: 20px; width: 100%; overflow: hidden; white-space: nowrap; align-items: center; }
        .marquee-content { display: inline-flex; animation: scroll 30s linear infinite; }
        .marquee-item { display: inline-block; padding: 15px 40px; font-size: 20px; text-transform: uppercase; transition: transform 0.3s ease, color 0.3s ease; }
        @keyframes scroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        .marquee-item:nth-child(10n+1) { font-family: 'Roboto', sans-serif; } .marquee-item:nth-child(10n+2) { font-family: 'Lobster', cursive; } .marquee-item:nth-child(10n+3) { font-family: 'Pacifico', cursive; } .marquee-item:nth-child(10n+4) { font-family: 'Oswald', sans-serif; } .marquee-item:nth-child(10n+5) { font-family: 'Raleway', sans-serif; } .marquee-item:nth-child(10n+6) { font-family: 'Playfair Display', serif; } .marquee-item:nth-child(10n+7) { font-family: 'Monoton', cursive; } .marquee-item:nth-child(10n+8) { font-family: 'Fjalla One', sans-serif; } .marquee-item:nth-child(10n+9) { font-family: 'Dancing Script', cursive; } .marquee-item:nth-child(10n+0) { font-family: 'Bebas Neue', sans-serif; }
        /* ========== CAROUSEL SECTION STYLES ========== */
        .carousel-section { 
            margin: 40px 0; 
            padding: 20px 0;
            width: 100%;
            position: relative;
        }
        .section-title { 
            text-align: center; 
            font-family: var(--font-heading); 
            font-size: 30px; 
            font-weight: 700; 
            letter-spacing: 1px; 
            text-transform: uppercase; 
            color: var(--dark-color); 
            margin-bottom: 30px;
        }
        .carousel-container { 
            position: relative; 
            overflow: visible !important; 
            padding: 60px 0; 
        }
        .carousel-wrapper { 
            overflow: visible; 
        }
        .carousel-wrapper .product-grid { 
            display: flex; 
            flex-wrap: nowrap; 
            gap: 0px; 
            scroll-behavior: smooth; 
            -ms-overflow-style: none; 
            scrollbar-width: none; 
            overflow-x: auto; 
            padding: 90px 25px; 
            margin: -90px -25px;
        }
        .carousel-wrapper .product-grid::-webkit-scrollbar { display: none; }
        .carousel-btn { 
            position: absolute; 
            top: 50%; 
            transform: translateY(-50%); 
            background-color: var(--light-color); 
            border: 1px solid var(--border-color); 
            border-radius: 50%; 
            width: 40px; 
            height: 40px; 
            font-size: 18px; 
            cursor: pointer; 
            z-index: 10; 
            box-shadow: var(--box-shadow); 
            transition: opacity 0.3s; 
            opacity: 0; 
            color: var(--primary-color); 
        }
        .carousel-container:hover .carousel-btn { opacity: 1; }
        .prev-btn { left: 15px; }
        .next-btn { right: 15px; }
        .carousel-btn.hidden { opacity: 0; pointer-events: none; }
        /* ========== PRODUCT CARD STYLES (COMMON) ========== */
        .product-card { 
            border: 1px solid var(--border-color); 
            border-radius: 5px; 
            overflow: hidden; 
            transition: var(--transition); 
            background-color: #fff;
            cursor: pointer; /* Make entire card clickable */
        }
        .product-card:hover { 
            box-shadow: var(--box-shadow); 
            transform: translateY(-5px); 
        }
        .product-image-container { 
            position: relative; 
            height: 400px; /* Increased image height */
        }
        .product-image-container img { 
            width: 100%; 
            height: 100%; 
            display: block; 
            background-color: var(--light-color);
            object-fit: cover;
        }
        .product-info { 
            padding: 10px 15px; 
            height: auto /* Reduced from 157px to fit content exactly */
            overflow: hidden;
        }
        .product-info h3 { 
            font-size: 14px; 
            font-weight: 700; 
            margin-bottom: 5px; 
            color: var(--primary-color); 
        }
        .product-info p { 
            font-size: 13px; 
            color: var(--dark-color); 
            height: auto; 
            max-height: 42px; /* Slightly increased to prevent cutting */
            overflow: hidden; 
            margin-top: 4px;
            line-height: 1.4; 
            word-wrap: break-word; 
            display: -webkit-box;
            -webkit-line-clamp: 2; 
            -webkit-box-orient: vertical;
            text-overflow: ellipsis; 
        }
        
        /* --- START: CSS MODIFICATION FOR PRODUCT CARD PRICE --- */
        .product-price {
            margin-top: 8px;
            display: flex;
            align-items: baseline;
            gap: 8px; /* Added a bit more gap */
            flex-wrap: wrap;
            height: 24px; /* Set a fixed height to prevent layout shifts */
        }
        .product-price .current-price {
            font-size: 16px;
            font-weight: 700;
            color: var(--dark-color);
        }
        /* New class for original price on product card */
        .product-price .original-price-card {
            font-size: 14px;
            color: #0c0c0cb0;
            text-decoration: line-through;
        }
        /* New class for discount percentage badge on product card */
        .product-price .discount-badge-card {
            font-size: 13px;
            font-weight: 700;
            color: var(--success-color);
        }
        /* --- END: CSS MODIFICATION FOR PRODUCT CARD PRICE --- */
        
        .product-info-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: flex-start; 
        }
        .product-info-header .fa-heart { 
            cursor: pointer; 
            font-size: 20px; 
            padding: 5px; 
            position: relative; 
            z-index: 10; 
            transition: transform 0.2s ease, color 0.2s ease; 
        }
        .product-info-header .fa-heart:hover { 
            transform: scale(1.15); 
        }
        .product-info-header .fa-heart.fa-regular { 
            color: #c562df; 
        }
        .product-info-header .fa-heart.fa-solid { 
            color: var(--accent-color); 
        }
        /* Removed details-btn styles as requested */
        
        .carousel-wrapper .product-card { 
            flex: 0 0 24%; 
            min-width: 280px; 
            border-color: var(--border-color); 
        }
        .carousel-wrapper .product-image-container img { 
            height: 400px; /* Match container height */
            object-fit: cover; 
        }
        .product-tag-overlay { 
            position: absolute; 
            top: 10px; 
            left: 10px; 
            background-color: var(--secondary-color); 
            color: var(--dark-color); 
            padding: 3px 10px; 
            border-radius: 4px; 
            font-size: 11px; 
            font-weight: 700; 
        }
        
        .product-info-rating { 
            display: flex; 
            align-items: center; 
            gap: 5px; 
            font-size: 13px; 
            font-weight: 600; 
            margin: 0 0 4px 0; 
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
        /* ========== PARALLAX CARD STYLES ========== */
        .product-card.has-parallax { 
            display: flex; 
            flex-direction: column; 
            overflow: visible; 
            padding: 0; 
            position: relative; 
        }
        .product-card.has-parallax .product-image-container { 
            position: relative; 
            aspect-ratio: 1 / 1.1; 
            width: 100%; 
            perspective: 1000px; 
            z-index: 2; 
            margin-bottom: -60px; 
            transform: translateZ(0); 
        }
        .product-card.has-parallax .parallax-bg-wrapper,
        .product-card.has-parallax .parallax-fg-character { 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background-position: center; 
            transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1); 
            border-radius: 5px; 
        }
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
        .product-card.has-parallax .parallax-bg-wrapper { 
            background-size: cover; 
            overflow: hidden; 
        }
        .product-card.has-parallax .parallax-bg-wrapper::after { 
            content: ""; 
            position: absolute; 
            bottom: 0; 
            left: 0; 
            width: 100%; 
            height: 90%; 
            background: linear-gradient(to top, rgba(255, 255, 255, 0.7) 10%, rgba(255, 255, 255, 0)); 
            opacity: 0; 
            transition: opacity 0.6s cubic-bezier(0.23, 1, 0.32, 1); 
        }
        .product-card.has-parallax:hover .parallax-bg-wrapper::after { 
            opacity: 0; 
        }
        .product-card.has-parallax .parallax-fg-character { 
            opacity: 0; 
            background-size: contain; 
            background-position: center 70%; 
            background-repeat: no-repeat; 
        }
        .product-card.has-parallax:hover { 
            transform: none; 
            box-shadow: var(--box-shadow); 
        }
        .product-card.has-parallax:hover .parallax-bg-wrapper { 
            transform: perspective(1200px) translateY(-5%) rotateX(15deg) translateZ(0); 
            box-shadow: 0px 35px 32px -8px rgba(0, 0, 0, 0.25); 
        }
        .product-card.has-parallax:hover .parallax-fg-character { 
            opacity: 1; 
            transform: translate3d(0%, -25%, 70px); 
        }
        .product-card.has-parallax .product-info { 
            position: relative; 
            transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1); 
            width: 100%; 
            padding: 15px; 
            padding-top: 75px; 
            background-color: #fff; 
            border-radius: 0 0 5px 5px; 
            border-top: 1px solid var(--border-color); 
        }
        .product-card.has-parallax:hover .product-info { 
            transform: translate3d(0%, 0, 100px); 
        }
        /* ========== OTHER STYLES (UNCHANGED) ========== */
        .chanel { 
            width: 100%; 
            background-color: #e9b6b0; 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            padding: 0 40px; 
            color: white; 
            box-sizing: border-box; 
        }
        .chanel-left { 
            font-size: 40px; 
            font-weight: bold; 
            text-transform: uppercase; 
            position: relative; 
        }
        .chanel-left span { 
            font-size: 14px; 
            font-weight: normal; 
            position: absolute; 
            bottom: -25px; 
            left: 100px; 
        }
        .chanel-center { 
            text-align: center; 
            max-width: 500px; 
        }
        .chanel-center h2 { 
            font-size: 18px; 
            margin: 0; 
            font-weight: normal; 
        }
        .chanel-center h1 { 
            font-size: 32px; 
            margin: 5px 0; 
            letter-spacing: 2px; 
        }
        .chanel-right { 
            text-align: right; 
            font-size: 18px; 
            font-weight: bold; 
            max-width: 300px; 
        }
        .chanel img { 
            height: 160px; 
            object-fit: contain; 
            margin: 0 20px; 
        }
        .newsletter-container { 
            background-color: #fff; 
            padding: 50px; 
            display: flex; 
            margin-top: 20px; 
            align-items: center; 
            justify-content: space-between; 
            gap: 40px; 
            width: 100%; 
            box-sizing: border-box; 
        }
        .text-section { 
            flex: 1 1 50%; 
        }
        .text-section h2 { 
            font-size: 36px; 
            font-weight: 700; 
            color: #2d2d2d; 
            margin: 0 0 10px 0; 
            line-height: 1.2; 
        }
        .text-section p { 
            font-size: 16px; 
            color: #2d2d2d; 
            margin: 0; 
        }
        .form-section { 
            flex: 1 1 50%; 
        }
        .signup-form { 
            display: flex; 
            width: 100%; 
            margin-bottom: 8px; 
        }
        .signup-form input[type="email"] { 
            flex-grow: 1; 
            padding: 14px 16px; 
            border: 1px solid #dcdcdc; 
            font-size: 14px; 
            outline: none; 
            -webkit-appearance: none; 
        }
        .signup-form input[type="email"]::placeholder { 
            color: #999; 
            opacity: 1; 
        }
        .signup-form button { 
            padding: 14px 28px; 
            background-color: #F5405d;  
            border: none; 
            font-size: 14px; 
            font-weight: 600; 
            cursor: pointer; 
            letter-spacing: 0.5px; 
            -webkit-appearance: none;
            color:white; 
        }
        .disclaimer { 
            font-size: 12px; 
            color: #585858; 
            line-height: 1.5; 
        }
        .disclaimer a { 
            color: #585858; 
            text-decoration: underline; 
        }
        #scrollToTopBtn { 
            display: none; 
            position: fixed; 
            bottom: 30px; 
            right: 30px; 
            z-index: 99; 
            border: none; 
            outline: none; 
            background-color: var(--primary-color); 
            color: white; 
            cursor: pointer; 
            padding: 10px; 
            border-radius: 5px; 
            width: 50px; 
            height: 50px; 
            font-size: 12px; 
            font-weight: 600; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            opacity: 0; 
            transition: var(--transition); 
        }
        #scrollToTopBtn.show { 
            opacity: 1; 
        }
        #scrollToTopBtn i { 
            font-size: 16px; 
            margin-bottom: 2px; 
        }
        .popup-overlay { 
            display: none; 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0, 0, 0, 0.7); 
            z-index: 1000; 
            justify-content: center; 
            align-items: center; 
        }
        .popup-container { 
            position: relative; 
            background: var(--light-color); 
            padding: 0; 
            border-radius: 8px; 
            box-shadow: 0 5px 25px rgba(0,0,0,0.3); 
            width: 90%; 
            max-width: 700px; 
            display: flex; 
            overflow: hidden; 
            opacity: 0; 
            transform: scale(0.9) translateY(20px); 
            transition: opacity 0.3s ease, transform 0.3s ease; 
        }
        .popup-overlay.show { 
            display: flex; 
        }
        .popup-overlay.show .popup-container { 
            opacity: 1; 
            transform: scale(1) translateY(0); 
        }
        .popup-visual { 
            flex: 1; 
            position: relative; 
            overflow: hidden; 
            background-color: var(--dark-color); 
            min-width: 350px; 
        }
        .popup-visual video { 
            position: absolute; 
            top: 50%; 
            left: 50%; 
            transform: translate(-50%, -50%); 
            min-width: 100%; 
            min-height: 100%; 
            width: auto; 
            height: auto; 
        }
        .popup-content { 
            flex: 1; 
            padding: 60px; 
            text-align: center; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
        }
        .popup-close { 
            position: absolute; 
            top: 15px; 
            right: 15px; 
            font-size: 20px; 
            color: #aaa; 
            cursor: pointer; 
            transition: var(--transition); 
            z-index: 10; 
        }
        .popup-close:hover { 
            transform: scale(1.2); 
            color: var(--dark-color); 
        }
        .popup-title { 
            font-family: var(--font-heading); 
            font-size: 26px; 
            color: var(--dark-color); 
            margin-bottom: 10px; 
        }
        .popup-text { 
            font-size: 15px; 
            color: var(--text-color); 
            margin-bottom: 25px; 
            line-height: 1.5; 
        }
        .popup-cta { 
            display: inline-block; 
            background-color: #c562df; 
            color: white; 
            padding: 12px 30px; 
            border-radius: 4px; 
            font-weight: 700; 
            font-size: 15px; 
            transition: var(--transition); 
            border: 2px solid #c562df; 
        }
        .popup-cta:hover { 
            background-color: transparent; 
            border-color: #c562df; 
            color: #c562df; 
        }
        @import url('https://fonts.googleapis.com/css2?family=Anton&family=Montserrat:wght@400;700;900&display=swap');
        :root { 
            --bg-card: #e9eef2; 
            --text-light-grey: #ffffff; 
            --overlay-color: rgba(225, 235, 240, 0.55); 
        } 
        [data-theme="dark"] { 
            --bg-card: #1a1a1a; 
            --text-light-grey: #cccccc; 
            --overlay-color: rgba(0, 0, 0, 0.4); 
        }
        #integrated-banner-2 { 
            background: url('images1/img11.png') no-repeat center center; 
            background-position: center 25%; 
            background-size: cover; 
            font-family: 'Montserrat', sans-serif; 
            padding: 0; 
        }
        #integrated-banner-2 .overlay { 
            position: absolute; 
            top: 0; 
            left: 0; 
            right: 0; 
            bottom: 0; 
            background: var(--overlay-color); 
            z-index: 1; 
        }
        #integrated-banner-2 .content { 
            position: relative; 
            z-index: 2; 
            display: flex; 
            width: 100%; 
            align-items: center; 
            justify-content: space-between; 
            padding: 0 60px; 
            height: 100%; 
        }
        #integrated-banner-2 .left-content { 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            color: var(--text-light-grey); 
            max-width: 60%; 
        }
        #integrated-banner-2 .ss25-badge { 
            background: rgba(255, 255, 255, 0.6); 
            color: #333; 
            border-radius: 16px; 
            padding: 3px 15px; 
            font-size: 14px; 
            font-weight: 700; 
            display: inline-block; 
            margin-bottom: 25px; 
            width: fit-content; 
            letter-spacing: 1px; 
        }
        #integrated-banner-2 .outlet-row { 
            display: flex; 
            align-items: center; 
        }
        #integrated-banner-2 .outlet-icon { 
            width: 100px; 
            height: 145px; 
            border-radius: 50px / 72.5px; 
            margin-right: 15px; 
            border: 3px solid #333; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            position: relative; 
            background: #fff; 
        }
        #integrated-banner-2 .outlet-icon::after { 
            content: ''; 
            width: 60%; 
            height: 60%; 
            border-radius: 50%; 
            background: var(--text-light-grey); 
            opacity: 0.2; 
        }
        #integrated-banner-2 .outlet-icon.active { 
            background: #333; 
            border-color: #ccc; 
        }
        #integrated-banner-2 .outlet-text { 
            font-family: 'Anton', sans-serif; 
            font-size: 150px; 
            color: var(--text-light-grey); 
            line-height: 1; 
        }
        #integrated-banner-2 .discount-row { 
            font-family: 'Anton', sans-serif; 
            font-size: 100px; 
            color: var(--text-light-grey); 
        }
        #integrated-banner-2 .discount-row .off { 
            margin-left: 20px; 
        } 
        #integrated-banner-2 .everything { 
            font-family: 'Anton', sans-serif; 
            font-size: 40px; 
            color: var(--text-light-grey); 
            letter-spacing: 6px; 
        }
        #integrated-banner-2 .right-content { 
            font-family: 'Anton', sans-serif; 
            color: var(--text-light-grey); 
            font-size: 26px; 
            text-align: right; 
            align-self: flex-end; 
            margin-bottom: 30px; 
            line-height: 1.1; 
        }
        #integrated-banner-3 { 
            background-color: #667e6c; 
            justify-content: center; 
            align-items: center; 
            display: flex; 
        }
        #integrated-banner-3 .main-container { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            padding: 40px; 
            gap: 40px; 
            width: 100%; 
            box-sizing: border-box; 
        }
        #integrated-banner-3 .left-section { 
            text-align: left; 
            color: white; 
            flex: 0 0 350px; 
        }
        #integrated-banner-3 .left-section h1 { 
            font-size: 4em; 
            margin: 0; 
            font-weight: bold; 
            line-height: 1.1; 
        }
        #integrated-banner-3 .left-section p { 
            font-size: 1.3em; 
            margin-top: 15px; 
            letter-spacing: 1px; 
        }
        #integrated-banner-3 .center-section { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            grid-template-rows: repeat(2, 28vh); 
            gap: 25px; 
            flex-grow: 1; 
        }
        #integrated-banner-3 .center-section img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            border: 2px solid #000; 
            border-radius: 4px; 
        }
        #integrated-banner-3 .right-section { 
            font-size: 3em; 
            color: white; 
            text-align: right; 
            flex: 0 0 250px; 
        }
        #integrated-banner-4 { 
            background-color: #667e6c; 
            justify-content: center; 
            padding: 0; 
            height: 100%; 
        }
        #integrated-banner-4 .container { 
            display: flex; 
            flex-direction: row; 
            gap: 30px; 
            padding: 0; 
            align-items: stretch; 
            justify-content: center; 
            width: auto; 
            height: 100%; 
        }
        #integrated-banner-4 .left { 
            display: flex; 
            flex-direction: column; 
            gap: 0; 
        }
        #integrated-banner-4 .left img { 
            width: 500px; 
            height: 50%; 
            object-fit: cover; 
        }
        #integrated-banner-4 .left img.flipped { 
            transform: scaleY(-1); 
        }
        #integrated-banner-4 .center { 
            display: flex; 
            flex-direction: column; 
            align-items: flex-start; 
            gap: 10px; 
            margin-top: 10px; 
            color: white; 
        }
        #integrated-banner-4 .center img { 
            margin-top: 30px; 
            width: 300px; 
            height: 450px; 
            object-fit: cover; 
        }
        #integrated-banner-4 .caption { 
            font-size: 20px; 
            margin-top: 10px; 
        }
        #integrated-banner-4 .right, #integrated-banner-4 .rightss { 
            display: flex; 
            flex-direction: column; 
            gap: 10px; 
            margin-left: -14px; 
        }
        #integrated-banner-4 .right img, #integrated-banner-4 .rightss img { 
            margin-top: 100px; 
            width: 275px; 
            height: 430px; 
            object-fit: cover; 
        }
        
        /* ========== SECTION BACKGROUND COLORS ========== */
        .full-width-section {
            width: 100%;
            padding: 40px 0;
            margin: 0;
        }
        
        #new-arrivals-section {
            background-color: #FFF6CC; 
        }
        
        #latest-trend-section {
            background-color: #EAF3FF; 
        }
        
        #best-seller-section {
            background-color: #E0F9E6; 
        }
        
        #avenger-edition-section {
            background-color: #FFF6CC; 
        }
        
        #anime-edition-section {
            background-color: #E0F9E6; 
        }
        
        /* ========== PRODUCT IMAGE RATING OVERLAY STYLES ========== */
        .product-image-rating {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background-color: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            z-index: 5;
        }
        .product-image-rating .fa-star {
            color: #ffc107;
            font-size: 14px;
        }
        
        @media (max-width: 1200px) {
            .carousel-wrapper .product-card { flex: 0 0 31%; }
            #integrated-banner-3 .left-section { flex: 0 0 250px; } #integrated-banner-3 .left-section h1 { font-size: 3em; } #integrated-banner-3 .right-section { flex: 0 0 200px; font-size: 2.5em; }
            #integrated-banner-4 .left img { width: 350px; } #integrated-banner-4 .center img { width: 250px; height: 380px; } #integrated-banner-4 .right img, #integrated-banner-4 .rightss img { width: 220px; height: 350px; }
        }
        @media (max-width: 1024px) {
            .container { padding: 0 20px; }
            .banner-carousel-container { height: 60vh; } .banner-title { font-size: 32px; }
            .carousel-wrapper .product-card { flex: 0 0 45%; min-width: 260px; }
            .product-card.has-parallax:hover { box-shadow: none; }
            .product-card.has-parallax:hover .parallax-bg-wrapper, .product-card.has-parallax:hover .parallax-fg-character, .product-card.has-parallax:hover .product-info { transform: none; box-shadow: none; }
            .product-card.has-parallax:hover .parallax-bg-wrapper::after { opacity: 0; }
            .product-card.has-parallax .parallax-fg-character { opacity: 1; }
            #integrated-banner-3 .main-container { flex-direction: column; text-align: center; gap: 20px; }
            #integrated-banner-3 .left-section, #integrated-banner-3 .right-section { flex: 1; text-align: center; }
            #integrated-banner-3 .center-section { grid-template-rows: repeat(2, 20vh); gap: 15px; }
            #integrated-banner-4 .container { transform: scale(0.8); gap: 15px; }
             .chanel { flex-direction: column; padding: 20px; text-align: center; gap: 20px;}
            .chanel-left, .chanel-right { text-align: center; }
            .chanel-left span { position: static; display: block; }
        }
        @media (max-width: 768px) {
            .banner-carousel-container { height: 50vh; }
            .banner-slide { padding: 20px 0; justify-content: center; text-align: center; }
            .banner-content { max-width: 90%; }
            .banner-title { font-size: 28px; } .banner-subtitle { font-size: 14px; }
            .banner-cta { padding: 10px 20px; font-size: 13px; }
            .banner-btn { width: 40px; height: 40px; font-size: 18px; }
            .banner-prev-btn { left: 15px; } .banner-next-btn { right: 15px; }
            .section-title { font-size: 24px; }
            .carousel-wrapper .product-card { flex: 0 0 48%; }
            #integrated-banner-2 .content { flex-direction: column; justify-content: center; text-align: center; gap: 20px; padding: 0 20px; }
            #integrated-banner-2 .left-content, #integrated-banner-2 .right-content { max-width: 100%; align-self: center; margin: 0; }
            #integrated-banner-2 .outlet-row, #integrated-banner-2 .discount-row { justify-content: center; }
            #integrated-banner-2 .outlet-text, #integrated-banner-2 .discount-row { font-size: 8vw; }
            #integrated-banner-2 .everything { font-size: 5vw; }
            #integrated-banner-3 .center-section { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(3, 15vh); }
            #integrated-banner-4 .container { flex-direction: column; align-items: center; transform: none; width: 100%; height: auto; }
            #integrated-banner-4 .left, #integrated-banner-4 .right, #integrated-banner-4 .rightss, #integrated-banner-4 .center { margin: 0; }
            #integrated-banner-4 .left img, #integrated-banner-4 .center img, #integrated-banner-4 .right img, #integrated-banner-4 .rightss img { width: 80vw; max-width: 300px; height: auto; margin-top: 15px; }
            #integrated-banner-4 .left img.flipped { display: none; }
            .newsletter-container { flex-direction: column; align-items: stretch; text-align: center; padding: 40px 20px; gap: 25px; }
            .text-section h2 { font-size: 28px; }
            .popup-container { flex-direction: column; max-width: 400px; }
            .popup-visual { display: none; }
            .popup-content { padding: 50px 25px 40px 25px; }
        }
        @media (max-width: 480px) {
            .container { padding: 0 15px; }
            .banner-carousel-container { height: 45vh; }
            .banner-title { font-size: 22px; line-height: 1.3; }
            .banner-subtitle { display: none; }
            .marquee-item { font-size: 16px; padding: 10px 20px; }
            .carousel-wrapper .product-card { flex: 0 0 80%; }
            .section-title { font-size: 20px; }
            .product-info h3 { font-size: 13px; }
            .product-info p { font-size: 12px; max-height: 32px; }
            .chanel { display: flex; flex-direction: column; align-items: center; text-align: center; }
            .chanel img { width: 100%; height: auto; margin: 15px 0; order: 2; }
            .chanel-left { order: 1; margin-bottom: 10px; }
            .chanel-center { order: 3; margin-bottom: 15px; }
            .chanel-right { order: 4; }
            .text-section h2 { font-size: 24px; }
            .text-section p { font-size: 14px; }
            .signup-form { flex-direction: column; gap: 10px; }
            .signup-form input, .signup-form button { width: 100%; }
            #scrollToTopBtn { bottom: 20px; right: 20px; width: 45px; height: 45px; }
        }
    </style>
</head>
<body>
    <div id="page-container">
        <div id="content-wrap">
            <?php 
        include 'WhatsApp.php';
        ?>
    
            <?php
            include 'header.php'
            ?>
            
            <?php
            // session_start(); // This is already started in header.php, starting it again can cause issues.
            require 'db.php'; 
            
            // =======================================================
            // === START: NEW PHP TO FETCH BANNER ASSETS FROM DATABASE ===
            // =======================================================
            $banner_assets = [];
            // Define fallback paths to prevent fatal errors if an asset is missing
            $default_image_path = 'images/placeholder.png'; // Make sure you have a placeholder image at this location
            $default_video_path = ''; // Fallback video path can be empty
            $sql_assets = "SELECT asset_key, file_path, alt_text FROM banner_assets";
            $result_assets = $conn->query($sql_assets);
            if ($result_assets && $result_assets->num_rows > 0) {
                while ($row = $result_assets->fetch_assoc()) {
                    // Create an associative array for easy access in HTML, e.g., $banner_assets['wardrobe_img_1']
                    $banner_assets[$row['asset_key']] = $row;
                }
            }
            // =====================================================
            // === END: NEW PHP TO FETCH BANNER ASSETS FROM DATABASE ===
            // =====================================================
            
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
// --- START: MODIFICATION OF RENDERPRODUCTCARD FUNCTION ---
function renderProductCard($product, $type = 'carousel', $userWishlistIds = []) {
    $id = $product['id'];
    $name = htmlspecialchars($product['name']);
    $image_path = !empty($product['image_path']) ? htmlspecialchars($product['image_path']) : 'path/to/placeholder.png'; 
    // We use $product['price'] for data-attributes, but calculate display price below.
    $data_attributes = "data-id='{$id}' data-name='{$name}' data-price='{$product['price']}' data-image='{$image_path}'";
    
    // --- Price Calculation Logic ---
    $original_price = (float) $product['price'];
    $discount_percentage = (int) ($product['discount'] ?? 0); // Ensure discount exists, default to 0
    $has_discount = $discount_percentage > 0;
    
    $current_price = $original_price; // Start with original price
    if ($has_discount) {
        $discount_amount = $original_price * ($discount_percentage / 100);
        $current_price = round($original_price - $discount_amount);
    }
    // --- End Price Calculation Logic ---
    // --- Wishlist and Parallax Logic (Unchanged) ---
    $isInWishlist = in_array($id, $userWishlistIds);
    $heartClass = $isInWishlist ? 'fa-solid' : 'fa-regular';
    $hasParallax = !empty($product['parallax_bg_path']) && !empty($product['parallax_fg_path']);
    $cardClass = $hasParallax ? 'product-card has-parallax' : 'product-card';
    // --- Rating Logic (Unchanged) ---
    $avg_rating = $product['avg_rating'] ?? 0;
    $total_reviews = $product['total_reviews'] ?? 0;
    
    // --- Start Building HTML ---
    $html = "<div class='{$cardClass}' {$data_attributes} onclick=\"location.href='Description.php?id={$id}'\">";
    if ($hasParallax) {
        $parallaxBg = htmlspecialchars($product['parallax_bg_path']);
        $parallaxFg = htmlspecialchars($product['parallax_fg_path']);
        $html .= "
            <div class='product-image-container'>
                <div class='parallax-bg-wrapper' style='background-image: url(\"{$parallaxBg}\")'></div>
                <div class='parallax-fg-character' style='background-image: url(\"{$parallaxFg}\")'></div>
                <!-- Rating overlay at bottom left -->
                <div class='product-image-rating'>
                    <i class='fa-solid fa-star'></i>
                    <span>" . number_format($avg_rating, 1) . "</span>
                    
                </div>
            </div>
        ";
    } else {
        $tag = "<div class='product-tag-overlay'>NEW</div>";
        $html .= "
            <div class='product-image-container'>
                <img src='{$image_path}' alt='{$name}'>
                {$tag}
                <!-- Rating overlay at bottom left -->
                <div class='product-image-rating'>
                    <i class='fa-solid fa-star'></i>
                    <span>" . number_format($avg_rating, 1) . "</span>
                </div>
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
    $fabricTag = ($type === 'grid') ? "<div class='product-tag'>" . htmlspecialchars($product['fabric'] ?? 'Fabric') . "</div>" : "";
    
    // --- Assemble the final HTML for the card info ---
    $html .= "
        <div class='product-info'>
            <div class='product-info-header'>
                <h3>ThreadFusion®</h3>
                <i class='fa-heart {$heartClass}' onclick='event.stopPropagation()'></i>
            </div>
            <p>{$name}</p>
            {$price_html} 
            {$fabricTag}
            <!-- Removed View Details button -->
        </div>
    ";
    $html .= "</div>";
    return $html;
}
// --- END: MODIFICATION OF RENDERPRODUCTCARD FUNCTION ---
            
           function generateCarouselSection($conn, $title, $section_name, $userWishlistIds = [], $section_id = '') {
    $id_attr = $section_id ? " id='$section_id'" : "";
    echo "<div class='full-width-section'$id_attr>";
                echo '<div class="container">';
                echo '<h3 class="section-title">'.$title.'</h3>';
                echo '<div class="carousel-container"><div class="carousel-wrapper"><div class="product-grid">';
                // --- MODIFICATION: Added p.discount to ensure it's fetched, even though p.* should get it. Explicitly adding it is safer. ---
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
                        WHERE p.display_section = ? 
                        ORDER BY p.created_at DESC 
                        LIMIT 8";
                        
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $section_name);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result && $result->num_rows > 0) {
                    while ($product = $result->fetch_assoc()) {
                        echo renderProductCard($product, 'carousel', $userWishlistIds);
                    }
                } else {
                    echo '<p style="text-align:center; width:100%; color: #888;">No products to display in this section yet.</p>';
                }
                
                echo '</div></div>';
                echo '<button class="carousel-btn prev-btn"><i class="fa-solid fa-chevron-left"></i></button>';
                echo '<button class="carousel-btn next-btn"><i class="fa-solid fa-chevron-right"></i></button>';
                echo '</div></div></div>';
                $stmt->close();
            }
            ?>
            <!-- ========================================================================= -->
            <!-- === START OF DYNAMIC BANNER SECTION ===================================== -->
            <!-- ========================================================================= -->
            <div class="banner-carousel-container">
                <div class="banner-carousel">
                    
                    <!-- Banner 1: Video is now pulled from the database -->
                    <div class="banner-slide active">
                        <video autoplay loop muted playsinline class="banner-bg-image">
                            <source src="<?php echo htmlspecialchars($banner_assets['bulk_order_video']['file_path'] ?? $default_video_path); ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                        <div class="banner-content">
                            <h3 class="banner-title">BIG TEAM? BIG SAVINGS.</h3>
                            <p class="banner-subtitle">Enquire about Bulk Orders for exciting deals on 30+ units!</p>
                            <a href="Contact.php" class="banner-cta">Get a Quote</a>
                        </div>
                    </div>
                    
                    <!-- Banner 2: The Outlet Banner (This has no dynamic media, so it remains unchanged) -->
                    <div id="integrated-banner-2" class="banner-slide">
                        <div class="overlay"></div>
                        <div class="content">
                            <div class="left-content">
                                <div class="ss25-badge">SS25</div>
                                <div class="outlet-row">
                                    <div class='outlet-icon'></div>
                                    <span class='outlet-text'>UTLET</span>
                                </div>
                                <div class='discount-row'>60% - 80% <span class='off'>OFF</span></div>
                                <div class='everything'>EVERYTHING</div>
                            </div>
                            <div class='right-content'>
                                WHEN IT'S GONE<br>IT'S GONE
                            </div>
                        </div>
                    </div>
                    <!-- Banner 3: Wardrobe Essentials images are now pulled from the database -->
                    <div id="integrated-banner-3" class="banner-slide">
                        <div class="main-container">
                            <div class="left-section">
                                <h1>WARDROBE<br>ESSENTIALS</h1>
                                <p>MIX & MATCH</p>
                            </div>
                            <div class="center-section">
                                <img src="<?php echo htmlspecialchars($banner_assets['wardrobe_img_1']['file_path'] ?? $default_image_path); ?>" alt="<?php echo htmlspecialchars($banner_assets['wardrobe_img_1']['alt_text'] ?? 'Wardrobe Style'); ?>">
                                <img src="<?php echo htmlspecialchars($banner_assets['wardrobe_img_2']['file_path'] ?? $default_image_path); ?>" alt="<?php echo htmlspecialchars($banner_assets['wardrobe_img_2']['alt_text'] ?? 'Wardrobe Style'); ?>">
                                <img src="<?php echo htmlspecialchars($banner_assets['wardrobe_img_3']['file_path'] ?? $default_image_path); ?>" alt="<?php echo htmlspecialchars($banner_assets['wardrobe_img_3']['alt_text'] ?? 'Wardrobe Style'); ?>">
                                <img src="<?php echo htmlspecialchars($banner_assets['wardrobe_img_4']['file_path'] ?? $default_image_path); ?>" alt="<?php echo htmlspecialchars($banner_assets['wardrobe_img_4']['alt_text'] ?? 'Wardrobe Style'); ?>">
                                <img src="<?php echo htmlspecialchars($banner_assets['wardrobe_img_5']['file_path'] ?? $default_image_path); ?>" alt="<?php echo htmlspecialchars($banner_assets['wardrobe_img_5']['alt_text'] ?? 'Wardrobe Style'); ?>">
                                <img src="<?php echo htmlspecialchars($banner_assets['wardrobe_img_6']['file_path'] ?? $default_image_path); ?>" alt="<?php echo htmlspecialchars($banner_assets['wardrobe_img_6']['alt_text'] ?? 'Wardrobe Style'); ?>">
                            </div>
                            <div class="right-section">
                                DESIGN STUDIO
                            </div>
                        </div>
                    </div>
                    <!-- Banner 4: Back to Basics images are now pulled from the database -->
                    <div id="integrated-banner-4" class="banner-slide">
                        <div class="container">
                            <div class="left">
                                <img src="<?php echo htmlspecialchars($banner_assets['basics_left_1']['file_path'] ?? $default_image_path); ?>" alt="<?php echo htmlspecialchars($banner_assets['basics_left_1']['alt_text'] ?? 'Fashion Model'); ?>">
                                <img src="<?php echo htmlspecialchars($banner_assets['basics_left_2']['file_path'] ?? $default_image_path); ?>" class="flipped" alt="<?php echo htmlspecialchars($banner_assets['basics_left_2']['alt_text'] ?? 'Fashion Model'); ?>">
                            </div>
                            <div class="center">
                                <img src="<?php echo htmlspecialchars($banner_assets['basics_center']['file_path'] ?? $default_image_path); ?>" alt="<?php echo htmlspecialchars($banner_assets['basics_center']['alt_text'] ?? 'Fashion Model'); ?>">
                                <div class="caption">NEW SEASON IS SERVED</div>
                            </div>
                            <div class="right">
                                <img src="<?php echo htmlspecialchars($banner_assets['basics_right_1']['file_path'] ?? $default_image_path); ?>" alt="<?php echo htmlspecialchars($banner_assets['basics_right_1']['alt_text'] ?? 'Fashion Model'); ?>">
                            </div>
                            <div class="rightss">
                                <img src="<?php echo htmlspecialchars($banner_assets['basics_right_2']['file_path'] ?? $default_image_path); ?>" alt="<?php echo htmlspecialchars($banner_assets['basics_right_2']['alt_text'] ?? 'Fashion Model'); ?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="banner-dots"></div>
                <button class="banner-btn banner-prev-btn"><i class="fa-solid fa-chevron-left"></i></button>
                <button class="banner-btn banner-next-btn"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
            <!-- ========================================================================= -->
            <!-- === END OF DYNAMIC BANNER SECTION ======================================= -->
            <!-- ========================================================================= -->
            <!-- Marquee Categories Section -->
           <div class="marquee-container">
                <div class="marquee-content">
                  <div class="marquee-item">motivation</div>
                  <div class="marquee-item">art</div>
                  <div class="marquee-item">graphic</div>
                  <div class="marquee-item">fitness</div>
                  <div class="marquee-item">sports</div>
                  <div class="marquee-item">travel</div>
                  <div class="marquee-item">anime</div>
                  <div class="marquee-item">funny</div>
                  <div class="marquee-item">college</div>
                  <div class="marquee-item">corporate</div>
                  <div class="marquee-item">motivation</div>
                  <div class="marquee-item">art</div>
                  <div class="marquee-item">graphi</div>
                  <div class="marquee-item">fitness</div>
                  <div class="marquee-item">sports</div>
                  <div class="marquee-item">travel</div>
                  <div class="marquee-item">anime</div>
                  <div class="marquee-item">funny</div>
                  <div class="marquee-item">college</div>
                  <div class="marquee-item">corporate</div>
                </div>
            </div>
            <main>
                
                <?php
                    generateCarouselSection($conn, 'New Arrivals', 'new_arrivals', $userWishlistIds,'new-arrivals-section');
                    generateCarouselSection($conn, 'Latest Trend', 'latest_trend', $userWishlistIds, 'latest-trend-section');
                ?>
                
                <?php
                    generateCarouselSection($conn, 'Best Seller', 'best_seller', $userWishlistIds,'best-seller-section');
                    generateCarouselSection($conn, 'Avenger Edition', 'avenger_edition', $userWishlistIds, 'avenger-edition-section');
                ?>
                <div class="chanel">
  <div class="chanel-left">
    THREADFUSION <span>OF THE MONTH</span>
  </div>
  <img src="images/w.webp" alt="ThreadFusion Banner">
  <div class="chanel-center">
    <h2>BUY ANY</h2>
    <h1>THREADFUSION</h1>
    <h2>COLLECTION</h2>
  </div>
  <div class="chanel-right">
    TO BE IN WITH A CHANCE TO <br>
    WIN 1 OF 10 ₹100 THREADFUSION <br>
    GIFT VOUCHERS
  </div>
</div>

                <?php
                    generateCarouselSection($conn, 'Anime Edition', 'anime_edition', $userWishlistIds, 'anime-edition-section');
                ?>
            </main>
            
            <?php 
            $conn->close();
            ?>
        
        </div><!-- End #content-wrap -->
        
         <div class="newsletter-container"id="fa">
    <div class="text-section">
        <h2>Let's get to know each other</h2>
        <p>Sign up to receive emails from us, so you never miss out on the good stuff.</p>
    </div>
    <div class="form-section">
        <!-- Added id="newsletter-form" and changed action to "subscribe.php" -->
        <form class="signup-form" id="newsletter-form" action="subscribe.php" method="post">
            <input type="email" name="email" placeholder="Please enter your email address" required>
            <button type="submit">SUBSCRIBE</button>
        </form>
        <!-- Added div for messages -->
        <div id="newsletter-message" style="margin-top: 10px; font-size: 14px; text-align: center; color: var(--primary-color);"></div>
        <p class="disclaimer">
            By submitting your details, you agree to receive marketing communications from ThreadFusion & our Family of Brands by email. You can unsubscribe at any point. You also consent to the use of your details in accordance with our <a href="#">Privacy Policy</a>.
        </p>
    </div>
</div>
        
        <?php 
        include 'footer.php';
        ?>
    </div><!-- End #page-container -->
    
    <button id="scrollToTopBtn" title="Go to top">
        <i class="fa-solid fa-arrow-up"></i>
        <span>TOP</span>
    </button>
    
    <!-- ========== START: POPUP HTML ========== -->
    <div class="popup-overlay" id="welcomePopupOverlay">
        <div class="popup-container">
            <div class="popup-visual">
                <video autoplay loop muted playsinline>
                    <source src="images/in1.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
            <div class="popup-content">
                <i class="fa-solid fa-xmark popup-close" id="popupCloseBtn"></i>
                <h2 class="popup-title">Unleash Your Creativity!</h2>
                <p class="popup-text">
                    Have an idea? Bring it to life on our high-quality tees. 
                    It's fast, easy, and uniquely yours.
                </p>
                <a href="Templates.php" class="popup-cta">Start Designing Now</a>
            </div>
        </div>
    </div>
    <!-- ========== END: POPUP HTML ========== -->
   
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- SCRIPT TO DUPLICATE MARQUEE CONTENT FOR SEAMLESS SCROLL ---
        const marqueeContent = document.querySelector('.marquee-content');
        if (marqueeContent) {
            const items = Array.from(marqueeContent.children);
            items.forEach(item => {
                const clone = item.cloneNode(true);
                marqueeContent.appendChild(clone);
            });
        }
        
        const bannerContainer = document.querySelector('.banner-carousel-container');
        if (bannerContainer) {
            const slides = bannerContainer.querySelectorAll('.banner-slide');
            const dotsContainer = bannerContainer.querySelector('.banner-dots');
            const prevBtn = bannerContainer.querySelector('.banner-prev-btn');
            const nextBtn = bannerContainer.querySelector('.banner-next-btn');
            let currentSlide = 0;
            let slideInterval;
            if(slides.length > 0 && dotsContainer) {
                slides.forEach((_, i) => {
                    const dot = document.createElement('button');
                    dot.classList.add('banner-dot');
                    if (i === 0) dot.classList.add('active');
                    dot.addEventListener('click', () => {
                        goToSlide(i);
                        resetInterval();
                    });
                    dotsContainer.appendChild(dot);
                });
                const dots = dotsContainer.querySelectorAll('.banner-dot');
                const banner2Icon = document.querySelector('#integrated-banner-2 .outlet-icon');
                const root = document.documentElement;
                let banner2ThemeInterval;
                function startBanner2ThemeToggle() {
                    if (banner2Icon) {
                        if (banner2ThemeInterval) clearInterval(banner2ThemeInterval);
                        banner2ThemeInterval = setInterval(() => {
                            const isDark = root.getAttribute('data-theme') === 'dark';
                            root.setAttribute('data-theme', isDark ? 'light' : 'dark');
                            banner2Icon.classList.toggle('active', !isDark);
                        }, 1000);
                    }
                }
                function stopBanner2ThemeToggle() {
                    if (banner2Icon) {
                        clearInterval(banner2ThemeInterval);
                        root.setAttribute('data-theme', 'light');
                        banner2Icon.classList.remove('active');
                    }
                }
                function goToSlide(slideIndex) {
                    slides[currentSlide].classList.remove('active');
                    dots[currentSlide].classList.remove('active');
                    if (currentSlide === 1) { stopBanner2ThemeToggle(); }
                    currentSlide = slideIndex;
                    slides[currentSlide].classList.add('active');
                    dots[currentSlide].classList.add('active');
                    if (currentSlide === 1) { startBanner2ThemeToggle(); }
                }
                function nextSlide() { goToSlide((currentSlide + 1) % slides.length); }
                function prevSlide() { goToSlide((currentSlide - 1 + slides.length) % slides.length); }
                function resetInterval() {
                    clearInterval(slideInterval);
                    slideInterval = setInterval(nextSlide, 5000);
                }
                
                if (prevBtn && nextBtn) {
                    prevBtn.addEventListener('click', () => { prevSlide(); resetInterval(); });
                    nextBtn.addEventListener('click', () => { nextSlide(); resetInterval(); });
                }
                resetInterval();
            }
        }
        const scrollToTopBtn = document.getElementById('scrollToTopBtn');
        window.onscroll = () => {
            if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
                scrollToTopBtn.style.display = "flex";
                setTimeout(() => scrollToTopBtn.classList.add('show'), 10);
            } else {
                scrollToTopBtn.classList.remove('show');
                setTimeout(() => { if (!scrollToTopBtn.classList.contains('show')) { scrollToTopBtn.style.display = "none"; } }, 300);
            }
        };
        scrollToTopBtn.addEventListener('click', () => { window.scrollTo({ top: 0, behavior: 'smooth' }); });
        const carousels = document.querySelectorAll('.carousel-container');
        carousels.forEach(carousel => {
            const productGrid = carousel.querySelector('.product-grid');
            const prevBtn = carousel.querySelector('.prev-btn');
            const nextBtn = carousel.querySelector('.next-btn');
            const updateButtons = () => {
                const scrollLeft = Math.ceil(productGrid.scrollLeft);
                const scrollWidth = productGrid.scrollWidth;
                const clientWidth = productGrid.clientWidth;
                prevBtn.classList.toggle('hidden', scrollLeft <= 0);
                nextBtn.classList.toggle('hidden', scrollLeft >= scrollWidth - clientWidth);
            };
            nextBtn.addEventListener('click', () => {
                const card = productGrid.querySelector('.product-card');
                if (card) productGrid.scrollLeft += card.offsetWidth + parseInt(window.getComputedStyle(productGrid).gap);
            });
            prevBtn.addEventListener('click', () => {
                const card = productGrid.querySelector('.product-card');
                if (card) productGrid.scrollLeft -= card.offsetWidth + parseInt(window.getComputedStyle(productGrid).gap);
            });
            productGrid.addEventListener('scroll', updateButtons);
            window.addEventListener('resize', updateButtons);
            updateButtons();
        });
        document.querySelector('main').addEventListener('click', (event) => {
            const heartIcon = event.target.closest('.fa-heart');
            if (!heartIcon) return;
            event.preventDefault();
            event.stopPropagation();
            
            const card = heartIcon.closest('.product-card');
            const productId = card ? card.dataset.id : null;
            if (!productId) { 
                console.error('Could not find product ID'); 
                return; 
            }
            
            const isAdding = heartIcon.classList.contains('fa-regular');
            heartIcon.classList.toggle('fa-solid', isAdding);
            heartIcon.classList.toggle('fa-regular', !isAdding);
            
            const formData = new FormData();
            formData.append('product_id', productId);
            
            fetch('toggle_wishlist.php', { 
                method: 'POST', 
                body: formData 
            })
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
        const popupOverlay = document.getElementById('welcomePopupOverlay');
        const closeBtn = document.getElementById('popupCloseBtn');
        const fiveMinutesInMillis = 5 * 60 * 1000; // 5 minutes in milliseconds
        const showPopup = () => {
            if (popupOverlay) {
                popupOverlay.classList.add('show');
                // Store the current time in sessionStorage when the popup is shown
                sessionStorage.setItem('lastPopupTime', new Date().getTime().toString());
            }
        };
        const hidePopup = () => {
            if (popupOverlay) {
                popupOverlay.classList.remove('show');
            }
        };
        const checkAndShowPopup = () => {
            // Get the last time the popup was shown from sessionStorage
            const lastPopupTime = sessionStorage.getItem('lastPopupTime');
            const currentTime = new Date().getTime();
            // If it has never been shown in this session, or if 5 minutes have passed
            if (!lastPopupTime || (currentTime - parseInt(lastPopupTime) > fiveMinutesInMillis)) {
                // Show the popup after a 1-second delay
                setTimeout(showPopup, 1000); 
            }
        };
        // Run the check when the page loads
        checkAndShowPopup();
        // Attach event listeners for closing the popup
        if (closeBtn) closeBtn.addEventListener('click', hidePopup);
        if (popupOverlay) {
            popupOverlay.addEventListener('click', (event) => {
                // Close popup only if the overlay itself (the background) is clicked
                if (event.target === popupOverlay) {
                    hidePopup();
                }
            });
        }
    });
    
    // Newsletter Subscription Form Handler
    const newsletterForm = document.getElementById('newsletter-form');
    const newsletterMessage = document.getElementById('newsletter-message');
    if (newsletterForm && newsletterMessage) {
        newsletterForm.addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent default form submission
            const emailInput = this.querySelector('input[name="email"]');
            const email = emailInput.value;
            if (!email) {
                newsletterMessage.style.color = 'red';
                newsletterMessage.textContent = 'Please enter your email address.';
                return;
            }
            // Send the email to subscribe.php
            fetch('subscribe.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `email=${encodeURIComponent(email)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    newsletterMessage.style.color = 'green';
                    newsletterMessage.textContent = 'Thank you for subscribing!';
                    emailInput.value = ''; // Clear the input field
                } else {
                    newsletterMessage.style.color = 'red';
                    newsletterMessage.textContent = data.message;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                newsletterMessage.style.color = 'red';
                newsletterMessage.textContent = 'An error occurred. Please try again later.';
            });
        });
    }
    </script>
</body>
</html>