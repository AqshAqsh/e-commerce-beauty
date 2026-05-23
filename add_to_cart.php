<?php
session_start();
include "db.php";

// 🔴 PRODUCT ID CHECK
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Product ID missing");
}

$id = (int) $_GET['id'];

// 🔴 CHECK PRODUCT EXISTS (SAFE QUERY)
$stmt = $conn->prepare("SELECT id FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$check = $stmt->get_result();

if ($check->num_rows == 0) {
    die("Invalid Product");
}

// 🔒 LOGIN CHECK
if (!isset($_SESSION['user'])) {

    // save current action page
    $_SESSION['redirect_url'] = "add_to_cart.php?id=" . $id;

    header("Location: login.php");
    exit();
}

// 🛒 INIT CART
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ➕ ADD / INCREASE QTY
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]++;
} else {
    $_SESSION['cart'][$id] = 1;
}

// 🔁 REDIRECT TO CART
header("Location: cart.php");
exit();
?>