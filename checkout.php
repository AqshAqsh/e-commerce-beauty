<?php
session_start();
include "db.php";
include "header.php";
include "links.php";

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    echo "<h3 class='text-center mt-5'>Cart is empty</h3>";
    exit();
}

$total = 0;
?>

<style>
.cart-box {
  padding: 40px 20px;
}

.qty-btn {
  padding: 2px 8px;
  border: none;
  background: #ddd;
  cursor: pointer;
}

.qty-btn:hover {
  background: #000000;
  color: #fff;
}

.continue-btn {
  color:aliceblue; 
  background:#ec1f67;
  padding: 10px 20px;
  border-radius: 25px;
  border: none;
}
</style>

<div class="container mt-5">
<br><br><br>
<h2>Checkout Page</h2>

<table class="table table-bordered text-center mt-3">

<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Subtotal</th>
    <th>Action</th>
</tr>

<?php foreach ($cart as $id => $qty): ?>

<?php
$id = (int)$id;
$qty = (int)$qty;

$stmt = $conn->prepare("SELECT name, price FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {

    $price = $row['price'];
    $subtotal = $price * $qty;
    $total += $subtotal;
?>

<tr>
    <td><?= $row['name'] ?></td>
    <td><?= $price ?></td>
    <td>
        <a href="decrease.php?id=<?php echo $id; ?>" class="qty-btn">-</a>
            <?php echo $qty; ?>
        <a href="increase.php?id=<?php echo $id; ?>" class="qty-btn">+</a>
    </td>
    <td><?= $subtotal ?></td>
    <td>
        <a href="product_detail.php?id=<?php echo $id; ?>" class="btn btn-info btn-sm">
            Detail
        </a>

        <a href="remove.php?id=<?php echo $id; ?>" class="btn btn-danger btn-sm">
            Remove
        </a>
    </td>
</tr>

<?php } ?>

<?php endforeach; ?>

</table>

<h4>Total: Rs. <?= $total ?></h4>


    <div class="text-start mt-3">
        <a href="place_order.php">
            <button class="continue-btn">Place Order</button>
        </a>
    </div>

    <?php include "footer.php"; ?>