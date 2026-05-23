<?php
session_start();

// 🔒 ID check
if (!isset($_GET['id'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

$id = (int) $_GET['id'];

// 🔒 ensure cart exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 🗑️ remove item
if (isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

// 🔁 smart redirect (same page back)
$redirect = $_SERVER['HTTP_REFERER'] ?? 'cart.php';
header("Location: $redirect");
exit();
?>