<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
header('Content-Type: application/json');

require 'db.php';
require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;

$keyId     = "rzp_test_R616iaJnVZkuNY"; // Razorpay Key ID
$keySecret = "KdpGjFFI7ydfW3q1VuB7FwMa"; // Razorpay Key Secret

$api = new Api($keyId, $keySecret);

// Cart total from session
$cart_total = $_SESSION['cart_total'] ?? 0;
$discount   = $_SESSION['promo_discount_percentage'] ?? 0;
$final_total = $cart_total - ($cart_total * ($discount / 100));
$_SESSION['final_total'] = $final_total;

// Create Razorpay order
$orderData = [
    'receipt'         => 'rcptid_' . time(),
    'amount'          => $final_total * 100,
    'currency'        => 'INR',
    'payment_capture' => 1
];

$razorpayOrder = $api->order->create($orderData);

// Save order ID to session
$_SESSION['razorpay_order_id'] = $razorpayOrder['id'];

echo json_encode([
    'status'  => 'success',
    'orderId' => $razorpayOrder['id'],
    'amount'  => $final_total
]);
