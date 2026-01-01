<?php
// ======================================================================
// EASY CONFIGURATION AREA
// ======================================================================
// Change the values below to match your store's information.

// Your Company's Details
$companyName = "Your Custom T-Shirt Co.";
$supportEmail = "support@yourwebsite.com";
$contactPageUrl = "contact.php"; // The link to your contact page

// Production & Shipping Times
$productionTime = "3-5 business days"; // Time to print the shirt
$standardShippingTime = "5-7 business days";
$expeditedShippingTime = "2-3 business days";

// Return Policy Window
$returnWindowDays = 14; // How many days a customer has to report an issue

// ======================================================================
// END OF CONFIGURATION AREA
// ======================================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping & Returns Policy - <?php echo htmlspecialchars($companyName); ?></title>
    
    <style>
        /* Embedded CSS for a modern design with a hero section */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.7;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0; /* Changed to 0 to allow hero to be full-width */
        }

        /* --- Hero Section --- */
        .hero-section {
            background-color: #2c3e50; /* A nice dark blue/grey */
            color: #ffffff;
            text-align: center;
            padding: 80px 20px;
        }
        .hero-section h1 {
            margin: 0;
            font-size: 3.5em;
            font-weight: 700;
        }
        .hero-section p {
            font-size: 1.2em;
            margin: 10px 0 0;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* --- Main Content Container --- */
        .container {
            max-width: 850px;
            /* The negative margin pulls the container up over the hero */
            margin: -60px auto 40px auto; 
            padding: 40px;
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            /* Position relative is needed for the z-index to work */
            position: relative; 
            z-index: 2; 
        }

        /* --- Typography & Elements inside the container --- */
        h2, h3 {
            color: #1a1a1a;
            font-weight: 700;
        }
        h2 {
            color: #0056b3;
            margin-top: 40px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 10px;
            font-size: 1.8em;
        }
        h2:first-of-type {
            margin-top: 0; /* Remove top margin from the very first H2 */
        }
        h3 {
            color: #333;
            margin-top: 25px;
            font-size: 1.3em;
        }
        p {
            margin-bottom: 1em;
            font-size: 1.05em;
        }
        ul, ol {
            padding-left: 25px;
        }
        li {
            margin-bottom: 12px;
        }
        strong {
            color: #000;
        }
        .highlight {
            background-color: #fff3cd;
            padding: 20px;
            border-left: 5px solid #ffc107;
            margin: 25px 0;
            border-radius: 5px;
        }
        .highlight strong {
            color: #856404;
        }
        a {
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
        }
        a:hover {
            text-decoration: underline;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5em;
            }
            .container {
                padding: 25px;
            }
        }
    </style>
</head>
<body>

    <div class="hero-section">
        <h1>Shipping & Returns</h1>
        <p>Your guide to production, delivery, and returns for custom orders.</p>
    </div>

    <div class="container">
        <p>Thank you for choosing <strong><?php echo htmlspecialchars($companyName); ?></strong>! We believe in transparency. Here you'll find all the details about how we create and deliver your custom-printed items.</p>

        <!-- ====================================================================== -->
        <!-- SHIPPING POLICY SECTION -->
        <!-- ====================================================================== -->
        <h2>Shipping Policy</h2>

        <h3>Production & Processing</h3>
        <p>
            Every product we make is printed on demand, just for you. This special process requires production time before your order can be shipped.
        </p>
        <ul>
            <li><strong>Production Time:</strong> Please allow <strong><?php echo htmlspecialchars($productionTime); ?></strong> for our team to print, quality-check, and package your order.</li>
            <li><strong>Total Delivery Time:</strong> The total time to get your order is <strong>Production Time + Shipping Time</strong>.</li>
        </ul>
        <p>We operate Monday to Friday, excluding public holidays.</p>

        <h3>Shipping Methods & Timelines</h3>
        <p>
            Once production is complete, your order will be shipped. You can select your preferred shipping method at checkout.
        </p>
        <ul>
            <li><strong>Standard Shipping:</strong> Estimated <strong><?php echo htmlspecialchars($standardShippingTime); ?></strong> for delivery.</li>
            <li><strong>Expedited Shipping:</strong> Estimated <strong><?php echo htmlspecialchars($expeditedShippingTime); ?></strong> for delivery.</li>
        </ul>
        <p><em>Note: Delivery times are estimates provided by our carriers and are not guaranteed. Delays can occur due to weather, carrier issues, or high order volumes.</em></p>

        <h3>Order Tracking</h3>
        <p>When your order ships, you will receive an email notification containing a tracking number. Please allow up to 48 hours for the tracking information to update in the carrier's system.</p>

        <h3>Incorrect Address Policy</h3>
        <p>Customers are responsible for providing a complete and accurate shipping address. <strong><?php echo htmlspecialchars($companyName); ?></strong> is not liable for orders shipped to an incorrect address provided by the customer. If an order is returned to us, the customer will be responsible for the cost of reshipment.</p>

     
    </div>

</body>
</html>