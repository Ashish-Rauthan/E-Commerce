<?php
session_start();
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: Signup.php');
    exit;
}

// Get order details from URL parameters
$orderId = $_GET['order_id'] ?? '';
$paymentId = $_GET['payment_id'] ?? '';

if (empty($orderId) || empty($paymentId)) {
    header('Location: cart.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Get order details from session
$amount = $_SESSION['razorpay_order']['amount'] ?? 0;
$promoCode = $_SESSION['razorpay_order']['promo_code'] ?? null;

// Store order in database
$stmt = $conn->prepare("INSERT INTO orders (user_id, razorpay_order_id, razorpay_payment_id, amount, status, created_at) VALUES (?, ?, ?, ?, 'completed', NOW())");
$stmt->bind_param("issd", $userId, $orderId, $paymentId, $amount);
$stmt->execute();
$orderDbId = $conn->insert_id;

// Move cart items to order items
$cartId = $_SESSION['cart_id'] ?? null;
if ($cartId) {
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, product_size) SELECT ?, product_id, product_name, product_price, quantity, product_size FROM cart_items WHERE cart_id = ?");
    $stmt->bind_param("ii", $orderDbId, $cartId);
    $stmt->execute();
    
    // Clear cart
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE cart_id = ?");
    $stmt->bind_param("i", $cartId);
    $stmt->execute();
}

// Mark promo code as used if applicable
if ($promoCode) {
    $stmt = $conn->prepare("UPDATE promo_codes SET used = used + 1 WHERE code = ?");
    $stmt->bind_param("s", $promoCode);
    $stmt->execute();
    
    // Record that this user has used this promo code
    $stmt = $conn->prepare("INSERT INTO user_promo_usage (user_id, promo_code) VALUES (?, ?)");
    $stmt->bind_param("is", $userId, $promoCode);
    $stmt->execute();
    
    // Clear promo code from session
    unset($_SESSION['promo_code']);
    unset($_SESSION['promo_discount_percentage']);
}

// Clear razorpay order from session
unset($_SESSION['razorpay_order']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful - TrendWear</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .success-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .success-container h2 {
            color: #28a745;
            margin-bottom: 20px;
        }
        .success-container p {
            color: #6c757d;
            margin-bottom: 10px;
        }
        .btn {
            background: #f3a73c;
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #e89a3e;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <h2>Order Successful!</h2>
        <p>Thank you for your purchase. Your order has been confirmed.</p>
        <p>Order ID: <?php echo htmlspecialchars($orderId); ?></p>
        <p>Payment ID: <?php echo htmlspecialchars($paymentId); ?></p>
        <p>Amount: ₹<?php echo number_format($amount, 2); ?></p>
        <a href="index.php" class="btn">Continue Shopping</a>
    </div>
</body>
</html>