<?php
session_start();
include "db.php";

$cart = $_SESSION['cart'] ?? [];

// ❌ empty cart check
if (empty($cart)) {
    header("Location: cart.php");
    exit();
}

$user_id = $_SESSION['user_id'] ?? 0;

// ❌ login check
if ($user_id == 0) {
    header("Location: login.php");
    exit();
}

$total = 0;

// 🔥 calculate total
foreach ($cart as $id => $qty) {

    $id = (int)$id;
    $qty = (int)$qty;

    $stmt = $conn->prepare("SELECT price FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $total += $row['price'] * $qty;
    }
}

// 🔥 insert order (SAFE)
$insert = mysqli_query($conn, "
    INSERT INTO orders (user_id, name, phone, address, total, created_at)
    VALUES ('$user_id', '$name', '$phone', '$address', '$total', NOW())
");

if (!$insert) {
    die("Order Insert Failed: " . mysqli_error($conn));
}

// 🔥 get order id
$order_id = mysqli_insert_id($conn);

if ($order_id <= 0) {
    die("Order ID not generated. Check orders table AUTO_INCREMENT.");
}

// 🔥 insert order items
foreach ($cart as $id => $qty) {

    $id = (int)$id;
    $qty = (int)$qty;

    $stmt = $conn->prepare("SELECT price FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {

        $price = $row['price'];

        mysqli_query($conn, "
            INSERT INTO order_items (order_id, product_id, qty, price)
            VALUES ('$order_id', '$id', '$qty', '$price')
        ");
    }
}

// 🔥 clear cart
unset($_SESSION['cart']);

// 🔁 redirect to payment
header("Location: payment.php?order_id=$order_id");
exit();
?>