<?php
session_start();
session_unset();
session_destroy();
if (isset($_COOKIE['remember_user'])) {
    unset($_COOKIE['remember_user']); 
    setcookie('remember_user', '', time() - 3600, '/'); // The '/' path ensures it's deleted site-wide
}
header("Location: index.php");
exit();
?>