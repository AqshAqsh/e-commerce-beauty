<?php
session_start();
include "db.php";

require_once "vendor/autoload.php";

use Dompdf\Dompdf;

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id <= 0) {
    die("Invalid Order ID");
}

$order = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT * FROM orders WHERE id='$order_id'
"));

if (!$order) {
    die("Order not found");
}

$dompdf = new Dompdf();

ob_start();
?>

<h2 style="text-align:center;">Stylish Bags Invoice</h2>
<hr>

<p><b>Order ID:</b> #<?= $order['id'] ?></p>
<p><b>Total:</b> Rs <?= $order['total'] ?></p>
<p><b>Payment Method:</b> <?= $order['payment_method'] ?? 'N/A' ?></p>
<p><b>Status:</b> <?= $order['payment_status'] ?? 'pending' ?></p>
<p><b>Date:</b> <?= $order['created_at'] ?? date('Y-m-d') ?></p>

<hr>
<h4 style="text-align:center;">Thank you for your purchase ❤️</h4>

<?php

$html = ob_get_clean();

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

/*
IMPORTANT FIX 👇
Clear any output buffer before streaming PDF
*/
if (ob_get_length()) {
    ob_end_clean();
}

$dompdf->stream("invoice_$order_id.pdf", [
    "Attachment" => true
]);

exit;
?>