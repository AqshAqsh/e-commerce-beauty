<?php
session_start();
include "db.php";
include "header.php";
include "links.php";
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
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
  background: #ec1f67;
  color: #fff;
}

.continue-btn {
  background: #ec1f67;
  color: white;
  padding: 10px 20px;
  border-radius: 25px;
  border: none;
}
</style>

<div class="container cart-box">

<?php if (empty($cart)) { ?>

    <!-- EMPTY CART -->
    <div class="text-center">
        <h2>Your cart is empty 🛒</h2>
        <table class="table table-bordered text-center">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
            <th>Action</th>
        </tr>
        </table>

        

        

        <a href="index.php">
            <button class="continue-btn">Continue Shopping</button>
        </a>
    </div>

<?php } else { ?>

    <!-- CART TABLE -->
    <h2 class="mb-4">Your Cart</h2>

    <table class="table table-bordered text-center">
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

        if ($qty <= 0) continue;

        $stmt = $conn->prepare("SELECT name, price FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {

            $price = (float)$row['price'];
            $subtotal = $price * $qty;
            $total += $subtotal;
        ?>

        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $price; ?></td>

            <!-- QTY CONTROL -->
            <td>
                <a href="decrease.php?id=<?php echo $id; ?>" class="qty-btn">-</a>
                <?php echo $qty; ?>
                <a href="increase.php?id=<?php echo $id; ?>" class="qty-btn">+</a>
            </td>

            <td><?php echo $subtotal; ?></td>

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


    <div class="text-start mt-3">
        <a href="checkout.php">
            <button class="continue-btn">Proceed to Checkout</button>
        </a>
    </div>

<?php } ?>

</div>

<?php include "footer.php"; ?>