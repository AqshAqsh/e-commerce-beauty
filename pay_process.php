<?php
session_start();
include "db.php";

$order_id = (int)$_POST['order_id'];
$method = $_POST['method'];


/* CASH ON DELIVERY */

if($method=="cod"){

mysqli_query($conn,"
UPDATE orders
SET
payment_method='COD',
payment_status='Pending'
WHERE id='$order_id'
");

echo "
<script>
alert('Order placed successfully with Cash On Delivery');
window.location='payment_success.php?order_id=$order_id&method=COD';
</script>
";

exit();

}


/* ONLINE PAYMENTS */

mysqli_query($conn,"
UPDATE orders
SET
payment_method='$method',
payment_status='Pending'
WHERE id='$order_id'
");


/* Payment gateway simulation */

header("Location: payment_success.php?order_id=$order_id&method=$method");

exit();

?>