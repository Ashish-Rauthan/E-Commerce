<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'connection/PHPMailer.php';
require_once 'connection/SMTP.php';
require_once 'connection/Exception.php';

// Check if user is admin
if (!isset($_SESSION['user_status']) || $_SESSION['user_status'] != 1 || !isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

require 'db.php'; // Your database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : null;
    $subject = trim($_POST['subject'] ?? 'New Product Announcement');
    $message = trim($_POST['message'] ?? '');
    $recipients = $_POST['recipients'] ?? [];

    if (!$productId) {
        echo json_encode(['status' => 'error', 'message' => 'Product selection is required']);
        exit;
    }

    // Fetch product details
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$product) {
        echo json_encode(['status' => 'error', 'message' => 'Product not found']);
        exit;
    }

    // Get recipient emails based on selection
    $emails = [];

    if (in_array('users', $recipients)) {
        $userResult = $conn->query("SELECT email FROM users WHERE status = 1");
        if ($userResult) {
            while ($row = $userResult->fetch_assoc()) {
                $emails[] = $row['email'];
            }
        }
    }

    if (in_array('subscribers', $recipients)) {
        $subscriberResult = $conn->query("SELECT email FROM newsletter_subscribers");
        if ($subscriberResult) {
            while ($row = $subscriberResult->fetch_assoc()) {
                $emails[] = $row['email'];
            }
        }
    }

    $emails = array_unique($emails);

    if (empty($emails)) {
        echo json_encode(['status' => 'error', 'message' => 'No recipients found']);
        exit;
    }

    // Limit to 10 emails per batch
    $batchEmails = array_slice($emails, 0, 10);

    // Prepare email content
    $siteBaseUrl = "https://lightpink-dragonfly-628120.hostingersite.com/";
    // Direct product page URL (adjust path as per your site structure)
    $productUrl = $siteBaseUrl . "Description.php?id=" . $product['id'];

    $imageUrl = htmlspecialchars($siteBaseUrl . $product['image_path'], ENT_QUOTES, 'UTF-8');
    $productName = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');
    $productDescription = nl2br(htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'));
    $productPrice = number_format((float)$product['price'], 2);

    $htmlMessage = "
        <!DOCTYPE html>
        <html>
        <head>
            <title>" . htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') . "</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .product-image { max-width: 100%; height: auto; }
                .button { display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; }
            </style>
        </head>
        <body>
            <h2>" . htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') . "</h2>
            <p>" . nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) . "</p>
            <hr>
            <h3>Featured Product: {$productName}</h3>
            <a href='{$productUrl}'>
                <img src='{$imageUrl}' alt='{$productName}' class='product-image' style='max-width: 300px;' />
            </a>
            <p>{$productDescription}</p>
            <p><strong>Price: ₹{$productPrice}</strong></p>
            <a href='{$productUrl}' class='button'>View Product</a>
            <hr>
            <p><small>You received this email because you're subscribed to our newsletter. <a href='{$siteBaseUrl}unsubscribe.php'>Unsubscribe</a></small></p>
        </body>
        </html>
    ";

    $mail = new PHPMailer(true);
    $successCount = 0;

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.hostinger.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'otp@team.webarclight.com';
        $mail->Password = 'Webarclight@123';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('otp@team.webarclight.com', 'Your Store Name');
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlMessage;

        // Prepare insert statement for logging
        $logStmt = $conn->prepare("INSERT INTO newsletter_mail_log (product_id, email, sent_at, status, error_message) VALUES (?, ?, NOW(), ?, ?)");

        foreach ($batchEmails as $email) {
            try {
                $mail->clearAddresses();
                $mail->addAddress($email);
                $mail->send();
                $successCount++;

                // Log success
                if ($logStmt) {
                    $status = 'success';
                    $errorMsg = null;
                    $logStmt->bind_param("isss", $productId, $email, $status, $errorMsg);
                    $logStmt->execute();
                }
            } catch (Exception $e) {
                // Log failure
                if ($logStmt) {
                    $status = 'failed';
                    $errorMsg = $mail->ErrorInfo;
                    $logStmt->bind_param("isss", $productId, $email, $status, $errorMsg);
                    $logStmt->execute();
                }
            }
        }

        if ($logStmt) {
            $logStmt->close();
        }

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => "Critical mailer error: {$mail->ErrorInfo}"]);
        exit;
    }

    // Mark product as notification sent only if all emails in batch sent successfully
    if ($successCount === count($batchEmails)) {
        $updateStmt = $conn->prepare("UPDATE products SET notification_sent = 'yes' WHERE id = ?");
        if ($updateStmt) {
            $updateStmt->bind_param("i", $productId);
            $updateStmt->execute();
            $updateStmt->close();
        }
    }

    echo json_encode([
        'status' => 'success',
        'message' => "Newsletter sent to $successCount recipients successfully",
        'sent_count' => $successCount,
        'batch_size' => count($batchEmails),
        'total_recipients' => count($emails)
    ]);

    $conn->close();
    exit;
}

// Fetch products for newsletter
if (isset($_GET['action']) && $_GET['action'] === 'fetchProductsForNewsletter') {
    $result = $conn->query("SELECT id, name, price FROM products WHERE notification_sent = 'no' ORDER BY created_at DESC");
    $products = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    echo json_encode($products);
    exit;
}
