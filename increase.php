<?php
session_start();

// 🔒 ID check
if (!isset($_GET['id'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

$id = (int) $_GET['id'];

// 🔒 cart init
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ➕ increase qty
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]++;
} else {
    $_SESSION['cart'][$id] = 1; // optional safety
}

// 🔁 smart redirect (same page par wapas)
$redirect = $_SERVER['HTTP_REFERER'] ?? 'cart.php';
header("Location: $redirect");
exit();
?>