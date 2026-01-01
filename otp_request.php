<?php
// STEP 1: This MUST be the very first line of the file.
session_start();


// STEP 2: Security Check. If the required session data isn't here,
// the user has no business being on this page. Redirect them away.
if (!isset($_SESSION['pending_login']) || !isset($_SESSION['otp_email'])) {
    header("Location: Signup.php?error=unauthorized");
    exit();
}

// STEP 3: If the check passes, require the other files.
date_default_timezone_set('Asia/Kolkata');
require 'connection/PHPMailer.php';
require 'connection/SMTP.php';
require 'connection/Exception.php';
require 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$email = $_SESSION['otp_email'];
$otp = rand(100000, 999999);
$expires_at = date("Y-m-d H:i:s", time() + 5 * 60); // OTP is valid for 5 minutes

// Invalidate any previous OTPs for this email to ensure only the newest one works.
$stmt_delete = $conn->prepare("DELETE FROM otp_codes WHERE email = ?");
$stmt_delete->bind_param("s", $email);
$stmt_delete->execute();
$stmt_delete->close();

// Insert the new OTP into the database.
$stmt_insert = $conn->prepare("INSERT INTO otp_codes (email, otp_code, expires_at) VALUES (?, ?, ?)");
$stmt_insert->bind_param("sss", $email, $otp, $expires_at);
$stmt_insert->execute();
$stmt_insert->close();

// Send the new OTP via email.
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.hostinger.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'otp@team.webarclight.com';
    $mail->Password   = 'Webarclight@123';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('otp@team.webarclight.com', 'WebArclight Verification');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = 'Your WebArclight Verification Code';
    $mail->Body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd;'>
            <h2>OTP Verification</h2>
            <p>To complete the process, use the following <strong>One Time Password (OTP)</strong>:</p>
            <h1 style='letter-spacing: 2px;'>$otp</h1>
            <p>This OTP is valid for 5 minutes. Do not share this code with anyone.</p>
        </div>
    ";

    $mail->send();

    // After successfully sending the email, redirect to the verification page.
    header("Location: verify_otp.php");
    exit();

} catch (Exception $e) {
    // If the mail server fails, redirect back with a generic error.
    header("Location: Signup.php?error=mail_failed");
    exit();
}
?>