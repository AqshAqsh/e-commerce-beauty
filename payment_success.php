<?php
session_start();
include "db.php";
include "header.php";
include "links.php";

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$method = $_GET['method'] ?? '';

if ($order_id == 0) {
    die("<h3 class='text-center text-danger mt-5'>Invalid Order</h3>");
}

// update status to paid
mysqli_query($conn, "
UPDATE orders 
SET payment_status='paid', payment_method='$method'
WHERE id='$order_id'
");
?>

<div class="container mt-5">
<br><br>

<div class="row justify-content-center">

    <!-- 6 COLUMN CARD -->
    <div class="col-lg-6 col-md-8 col-sm-12">

        <div class="card shadow-lg border-0">

            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">🎉 Payment Successful</h4>
            </div>

            <div class="card-body text-center">

                <h5 class="mb-3 text-success">Thank You for Your Order!</h5>

                <p><b>Order ID:</b> #<?= $order_id ?></p>
                <p><b>Payment Method:</b> <?= htmlspecialchars($method) ?></p>

                <hr>

                <p class="text-muted">Your payment has been successfully processed.</p>

                <a href="invoice.php?order_id=<?= $order_id ?>" class="btn btn-primary w-100 mb-2">
                    📄 Download Invoice
                </a>

                <a href="index.php" class="btn btn-success w-100">
                    🛍 Continue Shopping
                </a>

            </div>

            <div class="card-footer text-center text-muted">
                Secure Transaction Completed
            </div>

        </div>

    </div>

</div>

</div>

<?php include "footer.php"; ?>