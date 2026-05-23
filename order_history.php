<?php
session_start();
include "db.php";
include "header.php";

$user_id = $_SESSION['user_id'] ?? 0;

if (!$user_id) {
    header("Location: login.php");
    exit();
}

// fetch orders
$query = mysqli_query($conn, "
SELECT * FROM orders 
WHERE user_id='$user_id' 
ORDER BY id DESC
");
?>

<div class="container mt-5">

<h2>My Order History</h2>

<table class="table table-bordered text-center mt-4">

<tr>
    <th>Order ID</th>
    <th>Date</th>
    <th>Total</th>
    <th>Payment Method</th>
    <th>Payment Status</th>
    <th>Action</th>
</tr>

<?php if (mysqli_num_rows($query) > 0): ?>

<?php while($row = mysqli_fetch_assoc($query)): ?>

<tr>
    <td>#<?= $row['id'] ?></td>
    <td><?= $row['created_at'] ?></td>
    <td>Rs <?= $row['total'] ?></td>
    <td><?= ucfirst($row['payment_method']) ?></td>

    <td>
        <?php if($row['payment_status'] == 'paid'): ?>
            <span class="badge bg-success">Paid</span>
        <?php else: ?>
            <span class="badge bg-warning">Pending</span>
        <?php endif; ?>
    </td>

    <td>
        <a href="invoice.php?order_id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
            Invoice
        </a>
    </td>
</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="6">No orders found</td>
</tr>

<?php endif; ?>

</table>

</div>

<?php include "footer.php"; ?>