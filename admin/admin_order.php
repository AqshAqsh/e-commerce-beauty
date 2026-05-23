<?php
$conn = new mysqli("localhost", "root", "", "shopping");

$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>

<h2>All Orders</h2>

<table border="1" cellpadding="10">
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Phone</th>
  <th>Address</th>
  <th>Total</th>
  <th>Status</th>
  <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['customer_name'] ?></td>
  <td><?= $row['phone'] ?></td>
  <td><?= $row['address'] ?></td>
  <td><?= $row['total_price'] ?></td>
  <td><?= $row['status'] ?></td>
  <td>
    <a href="view_order.php?id=<?= $row['id'] ?>">View</a>
  </td>
</tr>
<?php } ?>

</table>