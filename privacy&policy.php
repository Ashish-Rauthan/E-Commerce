
<?php
// privacy.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Privacy Policy</title>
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
  <h1>Privacy Policy</h1>
  <p>How Web Arc Light handles your data</p>
  <p><small>Updated: March 2, 2023</small></p>
</header>

<div class="container">
  <!-- Sidebar -->
  <nav class="sidebar">
    <ul>
      <li><a href="#intro" class="active">Introduction</a></li>
      <li><a href="#values">Our Values</a></li>
      <li><a href="#process">Why we process your info</a></li>
      <li><a href="#rights">Your rights</a></li>
      <li><a href="#sharing">Where we share data</a></li>
      <li><a href="#retention">Data Retention</a></li>
      <li><a href="#contact">Contact Us</a></li>
    </ul>
  </nav>

  <!-- Main Content -->
  <main class="content">
    <section id="intro">
      <h2>Introduction</h2>
      <p>At Web Arc Light, we are committed to protecting your personal data and respecting your privacy...</p>
    </section>

    <section id="values">
      <h2>Our Values</h2>
      <p>We believe in transparency, user control, and ethical handling of data...</p>
    </section>

    <section id="process">
      <h2>Why we process your information</h2>
      <p>We process your information to improve our services, provide support, and ensure a safe environment...</p>
    </section>

    <section id="rights">
      <h2>Your Rights</h2>
      <ul>
        <li>Right to access</li>
        <li>Right to rectification</li>
        <li>Right to deletion</li>
        <li>Right to data portability</li>
      </ul>
    </section>

    <section id="sharing">
      <h2>Where we share your data</h2>
      <p>We may share data with trusted partners for service improvements, but we never sell your personal data...</p>
    </section>

    <section id="retention">
      <h2>Data Retention</h2>
      <p>Your information is retained only as long as necessary to provide our services or meet legal obligations...</p>
    </section>

    <section id="contact">
      <h2>Contact Us</h2>
      <p>If you have questions about this Privacy Policy, please contact us at <b>support@yourcompany.com</b></p>
    </section>
  </main>
</div>

</body>
</html>