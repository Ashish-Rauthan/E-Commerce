<?php
// returns.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Return & Cancellation Policy</title>
  <style>
    body {
      margin: 0;
      font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
      background-color: #fff;
      color: #333;
    }
    header {
      background: #f2fbfa;
      padding: 40px 20px;
      text-align: center;
    }
    header h1 {
      font-size: 32px;
      margin: 0;
    }
    header p {
      margin: 8px 0;
      color: #666;
    }
    .container {
      display: flex;
      padding: 20px;
      max-width: 1200px;
      margin: auto;
    }
    .sidebar {
      width: 25%;
      border-right: 1px solid #eee;
      padding-right: 20px;
    }
    .sidebar ul {
      list-style: none;
      padding: 0;
    }
    .sidebar li {
      margin: 15px 0;
    }
    .sidebar a {
      text-decoration: none;
      color: #333;
      font-size: 15px;
    }
    .sidebar a.active {
      font-weight: bold;
      border-left: 3px solid black;
      padding-left: 8px;
    }
    .content {
      width: 75%;
      padding-left: 30px;
    }
    .content h2 {
      margin-top: 0;
      font-size: 22px;
    }
    .content p {
      line-height: 1.6;
      margin-bottom: 20px;
    }
    .content ul {
      margin-left: 20px;
    }
    @media (max-width: 768px) {
      .container {
        flex-direction: column;
      }
      .sidebar, .content {
        width: 100%;
        padding: 0;
      }
    }
  </style>
</head>
<body>

<header>
  <h1>Return & Cancellation Policy</h1>
  <p>Guidelines on product returns and order cancellations</p>
  <p><small>Updated: March 2, 2023</small></p>
</header>

<div class="container">
  <!-- Sidebar -->
  <nav class="sidebar">
    <ul>
      <li><a href="#intro" class="active">Introduction</a></li>
      <li><a href="#eligibility">Return Eligibility</a></li>
      <li><a href="#process">Return Process</a></li>
      <li><a href="#refunds">Refunds</a></li>
      <li><a href="#cancellations">Order Cancellations</a></li>
      <li><a href="#exceptions">Exceptions</a></li>
      <li><a href="#contact">Contact Us</a></li>
    </ul>
  </nav>

  <!-- Main Content -->
  <main class="content">
    <section id="intro">
      <h2>Introduction</h2>
      <p>We strive to ensure that our customers are fully satisfied with their purchases. This policy outlines the terms and conditions for returns, refunds, and cancellations.</p>
    </section>

    <section id="eligibility">
      <h2>Return Eligibility</h2>
      <p>Items may be returned within <strong>14 days</strong> of delivery if they meet the following criteria:</p>
      <ul>
        <li>The product is unused and in its original packaging.</li>
        <li>Proof of purchase (invoice or receipt) is provided.</li>
        <li>The item is not part of the non-returnable category (see exceptions).</li>
      </ul>
    </section>

    <section id="process">
      <h2>Return Process</h2>
      <p>To initiate a return:</p>
      <ol>
        <li>Contact our support team at <b>support@yourcompany.com</b>.</li>
        <li>Provide order details and reason for return.</li>
        <li>Ship the product back to our return address (provided by support).</li>
      </ol>
    </section>

    <section id="refunds">
      <h2>Refunds</h2>
      <p>Refunds will be processed within <strong>7-10 business days</strong> after we receive and inspect the returned product. Refunds will be made to the original payment method used during purchase.</p>
    </section>

    <section id="cancellations">
      <h2>Order Cancellations</h2>
      <p>Orders can be cancelled within <strong>24 hours</strong> of placement. If the order has already been shipped, cancellation is not possible. In such cases, you may request a return once the product is delivered.</p>
    </section>

    <section id="exceptions">
      <h2>Exceptions</h2>
      <p>The following items cannot be returned or refunded:</p>
      <ul>
        <li>Customized or personalized products.</li>
        <li>Items purchased on clearance or final sale.</li>
        <li>Digital goods or downloadable items.</li>
      </ul>
    </section>

    <section id="contact">
      <h2>Contact Us</h2>
      <p>If you have any questions regarding this Return & Cancellation Policy, please contact us at <b>support@yourcompany.com</b>.</p>
    </section>
  </main>
</div>

</body>
</html>