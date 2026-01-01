<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms and Conditions - ThreadFusion</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root {
    --primary-blue: #1a237e; /* Matches the heading color in the image */
    --light-gray: #ffffff;   /* Background color of the main content box */
    --dark-text: #333;       /* General text color */
    --light-text: #666;      /* Lighter text for updates */
    --border-color: #ddd;    /* Border for sections */
}

body {
    font-family: 'Roboto', sans-serif;
    margin: 0;
    padding: 20px;
    background-color: #f4f7f6; /* White background for the whole page */
    color: var(--dark-text);
    line-height: 1.6;
    display: flex;
    justify-content: center;
    min-height: 100vh;
}

.container {
    width: 100%;
    max-width: 900px; /* Max width similar to the image layout */
    margin: 0 auto;
    
    padding: 0; /* Remove padding from container itself */
    box-shadow: none; /* No shadow on the main container */
}

header {
    text-align: center;
    margin-bottom: 40px;
    padding: 20px 0; /* Padding around the header content */
}

header h1 {
    color: var(--primary-blue);
    font-size: 2.5em; /* Slightly larger for emphasis */
    margin-bottom: 10px;
    font-weight: 700;
}

.last-updated {
    color: var(--light-text);
    font-size: 0.9em;
    margin-top: 5px;
}

main {
    background-color: #ffffff; /* Background for the main content area */
    border-radius: 8px; /* Slightly rounded corners for the content box */
    padding: 30px; /* Padding inside the content box */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); /* Subtle shadow for depth */
}

.intro {
    margin-bottom: 30px;
    font-size: 1.05em;
}

.intro p:first-of-type {
    margin-bottom: 15px;
}

.section-block {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border-color); /* Separator line */
}

.section-block:last-of-type {
    border-bottom: none; /* No border for the last section */
    margin-bottom: 0;
    padding-bottom: 0;
}

.section-block h2 {
    color: var(--primary-blue);
    font-size: 1.6em; /* Matches the heading size in the image */
    margin-bottom: 15px;
    font-weight: 700;
}

.section-block p {
    margin-bottom: 15px;
}

.section-block ul {
    list-style: none; /* Remove default bullet points */
    padding-left: 0;
    margin-top: 10px;
}

.section-block ul li {
    margin-bottom: 8px;
    position: relative;
    padding-left: 20px; /* Space for custom bullet */
}

.section-block ul li::before {
    content: "•"; /* Custom bullet point */
    color: var(--primary-blue);
    position: absolute;
    left: 0;
    font-size: 1.2em;
    line-height: 1.6;
}

a {
    color: var(--primary-blue);
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Responsive Design */
@media (max-width: 768px) {
    body {
        padding: 15px;
    }

    .container {
        padding: 0;
    }

    header {
        margin-bottom: 30px;
    }

    header h1 {
        font-size: 2em;
    }

    main {
        padding: 20px;
    }

    .section-block h2 {
        font-size: 1.4em;
    }

    .intro {
        font-size: 1em;
    }
}

@media (max-width: 480px) {
    body {
        padding: 10px;
    }

    header h1 {
        font-size: 1.8em;
    }

    main {
        padding: 15px;
    }

    .section-block h2 {
        font-size: 1.2em;
    }

    .section-block ul li {
        padding-left: 15px;
    }
}

    </style>
</head>
<body>
    
    <?php 
        include 'WhatsApp.php';
        ?>
    
       
    <div class="container">
        <header>
            <h1>Terms and Conditions</h1>
            <p class="last-updated">Last Updated: <span id="last-updated-date"></span></p>
        </header>

        <main>
            <section class="intro">
                <p>Welcome to ThreadFusion! These Terms and Conditions ("Terms," "Agreement") govern your access to and use of the ThreadFusion website and services (the "Service") operated by ThreadFusion ("us," "we," or "our"). As a leading platform for custom printing and design, we strive to provide an exceptional experience while ensuring clarity and fairness in our operations. Our services encompass everything from apparel printing to promotional products, designed to bring your unique visions to life.</p>
                <p>By accessing or using the Service, you agree to be bound by these Terms. If you disagree with any part of the terms, then you may not access the Service. Please take the time to read through this document carefully, as it contains important information regarding your rights and obligations when using ThreadFusion.</p>
            </section>

            <section class="section-block">
                <h2>1. Acceptance of Terms</h2>
                <p>By creating an account or by using any part of our Service, you confirm that you are at least [e.g., 18] years of age or the age of legal majority in your jurisdiction, whichever is greater, and that you understand and agree to be bound by these Terms. This includes acknowledging our policies on user content, intellectual property, and payment. If you are under the age of legal majority, your parent or legal guardian must agree to these Terms on your behalf, and they will be responsible for your adherence to this Agreement. Your continued use of ThreadFusion signifies your ongoing acceptance of any updates or modifications to these Terms.</p>
            </section>

            <section class="section-block">
                <h2>2. Services Offered</h2>
                <p>ThreadFusion specializes in a wide array of custom printing services, including but not limited to: custom apparel (t-shirts, hoodies, hats), promotional items (mugs, pens, bags), and various print-on-demand solutions. We offer design tools, professional design assistance, and a marketplace for user-submitted designs. We aim to provide high-quality products and efficient order fulfillment. While we strive for accuracy, slight variations in color, size, and material may occur due to the nature of printing and manufacturing processes. We reserve the right to modify or discontinue any service or product offering at our sole discretion, with reasonable notice where applicable.</p>
            </section>

            <section class="section-block">
                <h2>3. User Accounts</h2>
                <p>To access certain features of ThreadFusion, you may be required to register for an account. You agree to provide accurate, current, and complete information during the registration process and to update such information to keep it accurate, current, and complete. You are responsible for safeguarding your password and for all activities that occur under your account. You agree to notify ThreadFusion immediately of any unauthorized use of your account. We are not liable for any loss or damage arising from your failure to comply with these obligations. We reserve the right to suspend or terminate accounts that provide false information or engage in fraudulent activities.</p>
            </section>

            <section class="section-block">
                <h2>4. User Content and Intellectual Property</h2>
                <p>By using ThreadFusion, you may submit or create content, including designs, text, images, and other materials ("User Content"). You retain all rights in, and are solely responsible for, the User Content you post to ThreadFusion. By submitting User Content, you grant ThreadFusion a worldwide, non-exclusive, royalty-free, transferable license to use, reproduce, distribute, prepare derivative works of, display, and perform the User Content in connection with the Service and ThreadFusion's (and its successors' and affiliates') business, including without limitation for promoting and redistributing part or all of the Service (and derivative works thereof) in any media formats and through any media channels. You agree not to submit User Content that infringes on the intellectual property rights of others, is unlawful, defamatory, or offensive. We reserve the right to remove any User Content that violates these Terms or is otherwise objectionable.</p>
            </section>

            <section class="section-block">
                <h2>5. Ordering, Payments, and Shipping</h2>
                <p>When you place an order with ThreadFusion, you agree to provide accurate and complete payment and shipping information. All prices are listed in [Your Currency] and are subject to change. Payment is due at the time of order placement. We accept various payment methods as indicated on our website. Shipping costs and delivery times will vary depending on the destination and shipping method selected. While we strive to meet estimated delivery times, these are not guaranteed and may be affected by unforeseen circumstances. All sales are final once an order enters production, except as provided in our Return Policy. Any applicable taxes, customs duties, or fees are the responsibility of the customer.</p>
            </section>

            <section class="section-block">
                <h2>6. Return and Refund Policy</h2>
                <p>ThreadFusion aims for customer satisfaction. Due to the custom nature of our products, returns and refunds are generally only accepted for items that are defective or incorrect due to an error on our part. Please inspect your order upon reception and contact us immediately if the item is defective, damaged, or if you receive the wrong item, so that we can evaluate the issue and make it right. Claims for defects or errors must be made within [e.g., 14] days of receiving your order. We do not offer returns or refunds for buyer's remorse, incorrect size selection, or design errors made by the customer. For more detailed information, please refer to our dedicated Return Policy page.</p>
            </section>

            <section class="section-block">
                <h2>7. Disclaimer of Warranties</h2>
                <p>The ThreadFusion Service is provided on an "as is" and "as available" basis. ThreadFusion makes no representations or warranties of any kind, express or implied, as to the operation of the Service or the information, content, materials, or products included on the Service. You expressly agree that your use of the Service is at your sole risk. To the full extent permissible by applicable law, ThreadFusion disclaims all warranties, express or implied, including, but not limited to, implied warranties of merchantability and fitness for a particular purpose. ThreadFusion does not warrant that the Service, its servers, or email sent from ThreadFusion are free of viruses or other harmful components.</p>
            </section>

            <section class="section-block">
                <h2>8. Limitation of Liability</h2>
                <p>In no event shall ThreadFusion, nor its directors, employees, partners, agents, suppliers, or affiliates, be liable for any indirect, incidental, special, consequential or punitive damages, including without limitation, loss of profits, data, use, goodwill, or other intangible losses, resulting from (i) your access to or use of or inability to access or use the Service; (ii) any conduct or content of any third party on the Service; (iii) any content obtained from the Service; and (iv) unauthorized access, use or alteration of your transmissions or content, whether based on warranty, contract, tort (including negligence) or any other legal theory, whether or not we have been informed of the possibility of such damage, and even if a remedy set forth herein is found to have failed of its essential purpose.</p>
            </section>

            <section class="section-block">
                <h2>9. Governing Law and Dispute Resolution</h2>
                <p>These Terms shall be governed and construed in accordance with the laws of [Your Country/State], without regard to its conflict of law provisions. Any dispute, controversy, or claim arising out of or relating to these Terms, or the breach, termination, or invalidity thereof, shall be settled by [e.g., binding arbitration administered by the American Arbitration Association in accordance with its Commercial Arbitration Rules, and judgment on the award rendered by the arbitrator(s) may be entered in any court having jurisdiction thereof]. We encourage users to contact our customer support for any issues before resorting to formal dispute resolution.</p>
            </section>

            <section class="section-block">
                <h2>10. Changes to Terms</h2>
                <p>We reserve the right, at our sole discretion, to modify or replace these Terms at any time. If a revision is material, we will try to provide at least [e.g., 30] days' notice prior to any new terms taking effect. What constitutes a material change will be determined at our sole discretion. By continuing to access or use our Service after those revisions become effective, you agree to be bound by the revised terms. If you do not agree to the new terms, please stop using the Service. We recommend regularly reviewing these Terms to stay informed of any updates. The "Last Updated" date at the top of this page will always reflect the most recent revision.</p>
            </section>

            <section class="section-block">
                <h2>11. Contact Us</h2>
                <p>If you have any questions about these Terms, please contact us:</p>
                <ul>
                    <li>By email: <a href="#">[your support email, e.g., support@threadfusion.com]</a></li>
                    <li>By visiting this page on our website: <a href="#">[Link to your contact page, e.g.,/contact</a></li>
                    <li>By mail: [Your Company Address Here]</li>
                </ul>
                <p>Our customer support team is available [e.g., Monday to Friday, 9 AM - 5 PM ] to assist you with any inquiries regarding our services, orders, or these Terms and Conditions. We value your feedback and are always here to help.</p>
            </section>
        </main>
    </div>
    
    
     

    <script>
        document.addEventListener('DOMContentLoaded', function() {
    const lastUpdatedDateElement = document.getElementById('last-updated-date');

    if (lastUpdatedDateElement) {
        // Get the current date
        const currentDate = new Date();

        // Format the date as "Month Day, Year" (e.g., "August 16, 2025")
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        const formattedDate = currentDate.toLocaleDateString('en-US', options);

        // Update the content of the span
        lastUpdatedDateElement.textContent = formattedDate;
    }
});
    </script>
</body>
</html>