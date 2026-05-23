<?php
session_start();
include "db.php";
include "header.php";
include "links.php";

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$user_id = $_SESSION['user_id'] ?? 0;

if($order_id <= 0){
    die("<h3 class='text-center text-danger mt-5'>Invalid Order ID</h3>");
}

/* GET ORDER */
$query=mysqli_query($conn,"
SELECT * FROM orders
WHERE id='$order_id'
");

if(mysqli_num_rows($query)==0){
    die("<h3 class='text-center text-danger mt-5'>Order not found</h3>");
}

$order=mysqli_fetch_assoc($query);


/* GET USER DATA */
$user=[];

if($user_id){

$user_query=mysqli_query($conn,"
SELECT * FROM users
WHERE id='$user_id'
");

$user=mysqli_fetch_assoc($user_query);
}


/* FORM VALUES */
$name = !empty($order['name']) ? $order['name'] : ($user['name'] ?? '');
$email = !empty($order['email']) ? $order['email'] : ($user['email'] ?? '');
$phone = !empty($order['phone']) ? $order['phone'] : ($user['phone'] ?? '');
$address = !empty($order['address']) ? $order['address'] : ($user['address'] ?? '');


/* UPDATE DETAILS */

if(isset($_POST['update_order'])){

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$address=$_POST['address'];

mysqli_query($conn,"
UPDATE orders SET
name='$name',
email='$email',
phone='$phone',
address='$address'
WHERE id='$order_id'
");

echo "
<script>
alert('Details updated successfully');
window.location='payment.php?order_id=$order_id';
</script>
";

exit();
}

?>

<style>

.payment-box{
max-width:700px;
margin:auto;
}

.card{
border-radius:20px;
overflow:hidden;
}

.card-header{
background:linear-gradient(to right,#f54284,#f70a61);
color:white;
padding:18px;
}

.btn-theme{
background:#f54284;
color:white;
border:none;
border-radius:30px;
padding:12px;
}

.btn-theme:hover{
background:#f70a61;
color:white;
}

.payment-btn{
font-size:16px;
font-weight:500;
}

.form-control{
border-radius:10px;
}

.form-control:focus{
border-color:#f54284;
box-shadow:0 0 8px rgba(245,66,132,.4);
}

.total-box{
font-size:22px;
font-weight:bold;
color:#f54284;
}

</style>


<div class="container my-5">

<div class="payment-box">

<div class="card shadow-lg border-0">

<div class="card-header text-center">
<h3>Checkout & Payment</h3>
</div>

<div class="card-body">

<h5>Order Summary</h5>

<p><b>Order ID:</b> #<?= $order['id'] ?></p>

<p class="total-box">
Total: Rs <?= $order['total'] ?>
</p>

<hr>

<form method="POST">

<div class="mb-3">
<label>Name</label>

<input
type="text"
name="name"
class="form-control"
value="<?= $name ?>"
required>
</div>

<div class="mb-3">
<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= $email ?>"
required>
</div>

<div class="mb-3">
<label>Phone</label>

<input
type="text"
name="phone"
class="form-control"
value="<?= $phone ?>"
required>
</div>

<div class="mb-3">
<label>Address</label>

<textarea
name="address"
rows="3"
class="form-control"
required><?= $address ?></textarea>
</div>

<button
name="update_order"
class="btn btn-theme w-100">

Update Details

</button>

</form>

<hr>

<h5 class="text-center mb-3">
Select Payment Method
</h5>

<form action="pay_process.php" method="POST">

<input
type="hidden"
name="order_id"
value="<?= $order_id ?>">

<button
name="method"
value="jazzcash"
class="btn btn-primary payment-btn w-100 mb-3">

💳 Pay with JazzCash

</button>

<button
name="method"
value="easypaisa"
class="btn btn-success payment-btn w-100 mb-3">

💵 Pay with Easypaisa

</button>
<!-- COD BUTTON -->
<button
name="method"
value="cod"
class="btn payment-btn w-100"
style="background:#ff9800;color:white;">

📦 Cash On Delivery (COD)

</button>
</form>

</div>

<div class="card-footer text-center">
🔒 Secure Payment Gateway
</div>

</div>

</div>

</div>

<?php include "footer.php"; ?>