<?php
session_start();

// 🔒 ID check
if (!isset($_GET['id'])) {
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'cart.php'));
    exit();
}

$id = (int) $_GET['id'];

// 🔒 ensure cart exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ➖ decrease qty
if (isset($_SESSION['cart'][$id])) {

    $_SESSION['cart'][$id]--;

    // ❌ remove if 0 or less
    if ($_SESSION['cart'][$id] <= 0) {
        unset($_SESSION['cart'][$id]);
    }
}

// 🔁 smart redirect (same page back)
$redirect = $_SERVER['HTTP_REFERER'] ?? 'cart.php';
header("Location: $redirect");
exit();
?>