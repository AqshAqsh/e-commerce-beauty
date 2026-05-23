<?php
$conn = new mysqli("localhost", "root", "", "makeup_store");

$id = $_GET['id'];

$order = $conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();
$items = $conn->query("SELECT * FROM order_items WHERE order_id=$id");
?>

<h2>Order Details</h2>

<p><b>Name:</b> <?= $order['customer_name'] ?></p>
<p><b>Phone:</b> <?= $order['phone'] ?></p>
<p><b>Address:</b> <?= $order['address'] ?></p>
<p><b>Status:</b> <?= $order['status'] ?></p>

<h3>Products</h3>

<table border="1" cellpadding="10">
<tr>
  <th>Product</th>
  <th>Price</th>
  <th>Qty</th>
</tr>

<?php while($i = $items->fetch_assoc()) { ?>
<tr>
  <td><?= $i['product_name'] ?></td>
  <td><?= $i['price'] ?></td>
  <td><?= $i['qty'] ?></td>
</tr>
<?php } ?>
</table>