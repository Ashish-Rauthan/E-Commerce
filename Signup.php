<?php
// STEP 1: This MUST be the very first line in the file.
session_start();


echo "<!-- Current Session Data: ";
var_dump($_SESSION);
echo " -->";


// STEP 2: Now, include the database connection.
require 'db.php';

// STEP 3: Handle ALL form submissions before any HTML is printed.
// If this block runs, it will always end with an exit() command.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Handle Signup Request
    if (isset($_POST['signup'])) {
        $username = $_POST['signup_username'];
        $email = $_POST['signup_email'];
        $password = $_POST['signup_password'];
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            header("Location: Signup.php?error=email_exists");
            exit();
        } else {
            $stmt_insert = $conn->prepare("INSERT INTO users (username, email, password, role, status, is_verified) VALUES (?, ?, ?, 'user', 0, 0)");
            $stmt_insert->bind_param("sss", $username, $email, $hashedPassword);
            
            if ($stmt_insert->execute()) {
                $_SESSION['otp_email'] = $email;
                $_SESSION['pending_login'] = true;
                session_write_close();
                header("Location: otp_request.php");
                exit();
            } else {
                header("Location: Signup.php?error=signup_failed");
                exit();
            }
        }
    }

    // Handle Login Request
    if (isset($_POST['login'])) {
        $email = $_POST['login_email'];
        $password = $_POST['login_password'];

        $stmt = $conn->prepare("SELECT id, username,email, password, role, status, is_verified FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        

        if ($user && password_verify($password, $user['password'])) {
            
            if ($user['is_verified'] == 0) {
                // User is not verified. Set session flags and redirect to OTP process.
                $_SESSION['otp_email'] = $user['email'];
                $_SESSION['pending_login'] = true;
                $_SESSION['login_after_verify'] = true;  
                
                  session_write_close(); 
                
                header("Location: otp_request.php");
                exit();
            }
            
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role']; 
            $_SESSION['user_status'] = $user['status'];
            
            // REMOVED: All "Remember Me" cookie logic has been removed.
            
            if ($user['status'] == 1) {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit();

        } else {
            header("Location: Signup.php?error=unauthorized");
            exit();
        }
    }
}

// STEP 4: If the script reaches this point, it's a GET request. The HTML below will be displayed.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Login & Signup</title>
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        /* --- Base & Body Styles --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
           background: linear-gradient(to right top, #7d99a3, #9ab2bb, #b8ccd6);


            overflow: hidden;
            color: #fff;
        }

        /* --- Main Container & Glassmorphism Effect --- */
        .container {
            width: 420px;
             background: linear-gradient(to right top, #0f2027, #203a43, #2c5364);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2), 0 0 40px rgba(71, 192, 225, 0.2);
            padding: 40px;
            transition: height 0.6s ease-in-out;
            position: relative;
        }

        /* --- Form Wrapper & Transitions --- */
        .form-wrapper {
            position: absolute;
            top: 40px;
            left: 40px;
            right: 40px;
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: max-height 0.6s ease-in-out, opacity 0.4s ease-in;
            text-align: center;
            visibility: hidden;
        }

        .form-wrapper.active {
            max-height: 750px; /* Increased to accommodate new elements */
            opacity: 1;
            visibility: visible;
        }
        
        .form-wrapper form {
            padding-top: 20px;
            opacity: 0;
            transform: scale(0.95);
            animation: fadeIn 0.5s ease-in-out forwards;
            animation-delay: 0.2s;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        /* --- Typography --- */
        h1 {
            font-size: 2.2em;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        p {
            margin-bottom: 25px;
            font-weight: 300;
            color: rgba(255, 255, 255, 0.8);
        }

        /* --- Input Fields & Icons --- */
        .input-group {
            position: relative;
            width: 100%;
            margin: 25px 0;
        }

        .input-group .fa-lock, 
        .input-group .fa-envelope, 
        .input-group .fa-user {
            position: absolute;
            top: 50%;
            left: 20px;
            transform: translateY(-50%);
            color: #fff;
            opacity: 0.8;
            transition: color 0.3s;
        }

        .input-group .toggle-password {
            position: absolute;
            top: 50%;
            right: 20px;
            transform: translateY(-50%);
            color: #fff;
            opacity: 0.8;
            cursor: pointer;
            transition: color 0.3s;
        }


        input {
            width: 100%;
            padding: 15px 50px 15px 50px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            color: #fff;
            font-size: 1em;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s, font-size 0.3s ease;
        }
        
        input.shrink-text {
            font-size: 0.8em;
        }


        input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        input:focus {
            border-color: #47c0e1;
            box-shadow: 0 0 15px rgba(71, 192, 225, 0.4);
        }
        
        input:focus ~ i {
            color: #47c0e1;
        }

        /* NEW: Override browser autofill styles */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-text-fill-color: #fff !important; /* Keep the text color white */
            -webkit-box-shadow: 0 0 0 40px #1a2c35 inset !important; /* Creates a fake background to match the form */
            box-shadow: 0 0 0 40px #1a2c35 inset !important;
            background-color: transparent !important;
            caret-color: #fff; /* Ensures the typing cursor remains white */
        }
        
        /* --- Buttons --- */
        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            animation: fadeIn 0.5s ease-in-out forwards;
            opacity: 0;
        }
        
        .button-group button {
            width: 150px;
        }

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(90deg, #00C9FF, #92FE9D);
            background-size: 200% auto;
            border: none;
            border-radius: 10px;
            color: #1a1a1a;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s ease-in-out;
            margin-top: 10px;
        }

        button:hover {
            background-position: right center;
            box-shadow: 0 4px 20px rgba(146, 254, 157, 0.3);
            color: #000;
        }
        
        .back-btn {
            position: absolute;
            top: -5px;
            left: 0;
            color: #fff;
            text-decoration: none;
            font-size: 0.9em;
            opacity: 0.7;
            transition: opacity 0.3s, transform 0.3s;
        }

        .back-btn:hover {
            opacity: 1;
            transform: translateX(-5px);
        }

        /* --- MODIFIED UI Elements --- */
        .options {
            text-align: right; /* Align link to the right */
            font-size: 0.9em;
            margin-top: 15px;
            color: rgba(255, 255, 255, 0.8);
        }

        .options a {
            color: #47c0e1;
            text-decoration: none;
            transition: color 0.3s;
        }

        .options a:hover {
            color: #fff;
            text-decoration: underline;
        }

        .divider {
            text-align: center;
            margin: 25px 0;
            color: rgba(255, 255, 255, 0.6);
            position: relative;
        }

        .divider::before,
        .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 35%;
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
        }

        .divider::before { left: 0; }
        .divider::after { right: 0; }
        
        .social-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .social-icons a {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: #fff;
            font-size: 1.2em;
            text-decoration: none;
            transition: background-color 0.3s, border-color 0.3s;
        }

        .social-icons a:hover {
            background-color: rgba(255, 255, 255, 0.15);
            border-color: #47c0e1;
        }

        /* --- Messages (Error/Success) --- */
        .message {
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            color: #fff;
            font-weight: 500;
            font-size: 0.9em;
            animation: fadeIn 0.3s ease;
        }

        .message.error {
            background-color: rgba(231, 76, 60, 0.5);
            border: 1px solid rgba(231, 76, 60, 0.8);
        }

        .message.success {
            background-color: rgba(46, 204, 113, 0.5);
            border: 1px solid rgba(46, 204, 113, 0.8);
        }

        .form-message-area {
             margin-top: 15px;
             min-height: 45px; /* Reserve space to prevent layout shift */
        }
    </style>
</head>
<body>

    <div class="container" id="container">

        <!-- Initial Choice Wrapper -->
        <div class="form-wrapper choice active" id="choice-wrapper">
            <h1>Welcome</h1>
            <p>Join our community or sign in to continue.</p>
            <div class="button-group">
                <button id="show-login-btn">Login</button>
                <button id="show-signup-btn">Sign Up</button>
            </div>
        </div>

        <!-- LOGIN FORM -->
        <div class="form-wrapper login" id="login-wrapper">
            <form method="POST" action="Signup.php">
                <a href="#" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
                <h1>Login</h1>
                <div class="input-group">
                    <input type="email" name="login_email" placeholder="Email" required>
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="input-group">
                    <input type="password" name="login_password" placeholder="Password" required id="login-password">
                    <i class="fas fa-lock"></i>
                    <i class="fas fa-eye-slash toggle-password"></i>
                </div>
                
                <div class="options">
                    <!-- REMOVED: "Remember Me" checkbox is gone -->
                    <!-- MODIFIED: Link now points to the new forgot_password.php file -->
                    <a href="forgot_password.php">Forgot Password?</a>
                </div>
                
                <button type="submit" name="login">Login</button>

                <div class="divider">or</div>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-google"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>

                <div class="form-message-area"></div>
            </form>
        </div>
        
        <!-- SIGNUP FORM -->
        <div class="form-wrapper signup" id="signup-wrapper">
            <form method="POST" action="Signup.php">
                <a href="#" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
                <h1>Create Account</h1>
                <div class="input-group">
                    <input type="text" name="signup_username" placeholder="Username" required>
                    <i class="fas fa-user"></i>
                </div>
                <div class="input-group">
                    <input type="email" name="signup_email" placeholder="Email" required>
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="input-group">
                    <input type="password" name="signup_password" placeholder="Password" required id="signup-password">
                    <i class="fas fa-lock"></i>
                    <i class="fas fa-eye-slash toggle-password"></i>
                </div>
                <button type="submit" name="signup">Sign Up</button>
                <div class="form-message-area"></div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('container');
            const choiceWrapper = document.getElementById('choice-wrapper');
            const loginWrapper = document.getElementById('login-wrapper');
            const signupWrapper = document.getElementById('signup-wrapper');
            const showLoginBtn = document.getElementById('show-login-btn');
            const showSignupBtn = document.getElementById('show-signup-btn');
            const backBtns = document.querySelectorAll('.back-btn');
            
            const calculateFormHeight = (form) => form.offsetHeight + 120;
            const choiceHeight = calculateFormHeight(choiceWrapper.querySelector('.button-group'));
            const loginHeight = calculateFormHeight(loginWrapper.querySelector('form'));
            const signupHeight = calculateFormHeight(signupWrapper.querySelector('form'));
            
            const urlParams = new URLSearchParams(window.location.search);
            const error = urlParams.get('error');
            const success = urlParams.get('success');
            let messageText = '';
            let messageClass = '';
            let targetFormWrapper = null;

            if (error) {
                messageClass = 'error';
                if (error === 'invalid_credentials' || error === 'unauthorized') {
                    messageText = 'Invalid email or password.';
                    targetFormWrapper = loginWrapper;
                } else if (error === 'email_exists' || error === 'signup_failed') {
                    messageText = 'That email is already registered.';
                    targetFormWrapper = signupWrapper;
                }
            } else if (success) {
                messageClass = 'success';
                if (success === 'verified') {
                    messageText = 'Account verified successfully! Please log in.';
                    targetFormWrapper = loginWrapper;
                } 
                // ADDED: New case to handle the success message from reset_password.php
                else if (success === 'password_updated') {
                    messageText = 'Password updated! You can now log in.';
                    targetFormWrapper = loginWrapper;
                }
            }

            const showLogin = () => {
                container.style.height = `${loginHeight}px`;
                choiceWrapper.classList.remove('active');
                signupWrapper.classList.remove('active');
                loginWrapper.classList.add('active');
            };

            const showSignup = () => {
                container.style.height = `${signupHeight}px`;
                choiceWrapper.classList.remove('active');
                loginWrapper.classList.remove('active');
                signupWrapper.classList.add('active');
            };
            
            const goBack = () => {
                document.querySelectorAll('.form-message-area').forEach(area => area.innerHTML = '');
                container.style.height = `${choiceHeight}px`;
                loginWrapper.classList.remove('active');
                signupWrapper.classList.remove('active');
                choiceWrapper.classList.add('active');
            };

            if (messageText && targetFormWrapper) {
                const messageArea = targetFormWrapper.querySelector('.form-message-area');
                if (messageArea) {
                    messageArea.innerHTML = `<div class="message ${messageClass}">${messageText}</div>`;
                }
                
                if (targetFormWrapper === loginWrapper) {
                    showLogin();
                } else {
                    showSignup();
                }
            } else {
                container.style.height = `${choiceHeight}px`;
            }

            showLoginBtn.addEventListener('click', (e) => { e.preventDefault(); showLogin(); });
            showSignupBtn.addEventListener('click', (e) => { e.preventDefault(); showSignup(); });
            backBtns.forEach(btn => {
                btn.addEventListener('click', (e) => { e.preventDefault(); goBack(); });
            });

            // --- Password Toggle Functionality ---
            const togglePasswordIcons = document.querySelectorAll('.toggle-password');
            togglePasswordIcons.forEach(icon => {
                icon.addEventListener('click', function () {
                    const passwordInput = this.parentElement.querySelector('input');
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            });

            // --- Shrinking Email Text Functionality ---
            const emailInputs = document.querySelectorAll('input[type="email"]');
            emailInputs.forEach(input => {
                
                input.addEventListener('blur', () => {
                    if (input.scrollWidth > input.clientWidth) {
                        input.classList.add('shrink-text');
                    } else {
                        input.classList.remove('shrink-text');
                    }
                });

                input.addEventListener('focus', () => {
                    input.classList.remove('shrink-text');
                });
            });

        });
    </script>

</body>
</html>