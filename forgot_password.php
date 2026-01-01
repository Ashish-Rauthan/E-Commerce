<?php
// STEP 1: Include necessary files
session_start();
date_default_timezone_set('Asia/Kolkata');
require 'connection/PHPMailer.php';
require 'connection/SMTP.php';
require 'connection/Exception.php';
require 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = '';
$message_class = '';

// STEP 2: Handle the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_request'])) {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // STEP 3: If the email exists, generate and store an OTP
    if ($stmt->num_rows > 0) {
        $otp = rand(100000, 999999);
        $expires_at = date("Y-m-d H:i:s", time() + 10 * 60); // OTP valid for 10 minutes

        // Invalidate any previous OTPs for this email
        $stmt_delete = $conn->prepare("DELETE FROM otp_codes WHERE email = ?");
        $stmt_delete->bind_param("s", $email);
        $stmt_delete->execute();
        $stmt_delete->close();

        // Insert the new OTP into the database
        $stmt_insert = $conn->prepare("INSERT INTO otp_codes (email, otp_code, expires_at) VALUES (?, ?, ?)");
        $stmt_insert->bind_param("sss", $email, $otp, $expires_at);
        
        if ($stmt_insert->execute()) {
            // STEP 4: Send the OTP email using PHPMailer
            $mail = new PHPMailer(true);
            try {
                // Use the same server settings from your otp_request.php
                $mail->isSMTP();
                $mail->Host       = 'smtp.hostinger.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'otp@team.webarclight.com';
                $mail->Password   = 'Webarclight@123';
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('otp@team.webarclight.com', 'WebArclight Security');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Your Password Reset Code';
                $mail->Body = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd;'>
                        <h2>Password Reset</h2>
                        <p>Your One-Time Password (OTP) to reset your password is:</p>
                        <h1 style='letter-spacing: 2px;'>$otp</h1>
                        <p>This code is valid for 10 minutes. If you did not request this, please ignore this email.</p>
                    </div>
                ";
                $mail->send();
                
                // STEP 5: Redirect to the OTP verification page
                header("Location: verify_reset_otp.php?email=" . urlencode($email));
                exit();

            } catch (Exception $e) {
                $message = "Could not send email. Please try again later.";
                $message_class = "error";
            }
        }
        $stmt_insert->close();
    } else {
        // SECURITY: Show a generic message even if email doesn't exist
        $message = "If an account with that email exists, an OTP has been sent.";
        $message_class = "success";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <!-- Re-using the same CSS from your Signup.php for a consistent look -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background: linear-gradient(to right top, #7d99a3, #9ab2bb, #b8ccd6); overflow: hidden; color: #fff; }
        .container { width: 420px; background: linear-gradient(to right top, #0f2027, #203a43, #2c5364); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 16px; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2); padding: 40px; }
        h1 { font-size: 2.2em; margin-bottom: 10px; text-align: center; }
        p { margin-bottom: 25px; font-weight: 300; color: rgba(255, 255, 255, 0.8); text-align: center; }
        .input-group { position: relative; width: 100%; margin: 25px 0; }
        .input-group i { position: absolute; top: 50%; left: 20px; transform: translateY(-50%); color: #fff; }
        input { width: 100%; padding: 15px 50px; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 10px; color: #fff; font-size: 1em; outline: none; }
        button { width: 100%; padding: 15px; background: linear-gradient(90deg, #00C9FF, #92FE9D); border: none; border-radius: 10px; color: #1a1a1a; font-size: 1.1em; font-weight: 600; cursor: pointer; margin-top: 10px; }
        .message { text-align: center; padding: 12px; border-radius: 8px; color: #fff; font-weight: 500; font-size: 0.9em; }
        .message.success { background-color: rgba(46, 204, 113, 0.5); }
        .message.error { background-color: rgba(231, 76, 60, 0.5); }
        .form-message-area { margin-top: 15px; min-height: 60px; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #47c0e1; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Forgot Password</h1>
        <p>Enter your email and we'll send you an OTP to reset your password.</p>
        
        <form method="POST" action="forgot_password.php">
            <div class="input-group">
                <input type="email" name="email" placeholder="Enter your email" required>
                <i class="fas fa-envelope"></i>
            </div>
            <button type="submit" name="reset_request">Send OTP</button>
        </form>

        <div class="form-message-area">
            <?php if ($message): ?>
                <div class="message <?php echo $message_class; ?>"><?php echo $message; ?></div>
            <?php endif; ?>
        </div>
        <a href="Signup.php" class="back-link">Back to Login</a>
    </div>
</body>
</html>