<?php
session_start();

// ❌ sirf user logout karo, cart nahi
unset($_SESSION['user']);

// optional: redirect URL bhi clear
unset($_SESSION['redirect_url']);

header("Location: index.php");
exit();
?>