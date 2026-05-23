<?php
session_start();
include "db.php";
include "header.php";
include "links.php";

// ONLY BESTSELLERS CATEGORY
$result = $conn->query("SELECT * FROM products WHERE category='bestseller'");
?>

<style>
body{
    margin:0;
    font-family: Arial;
}

.top-section{
    background: linear-gradient(to left, #f54284, #f70a61);
    text-align:center;
    padding:30px 10px;
    color:white;
}

.price{
    color:#f54284;
    font-weight:bold;
    margin-top:8px;
}

.card img{
    width:100%;
    height:280px;
    object-fit:cover;
}
</style>

<!-- TOP -->
<div class="top-section">
    <h1>Bestsellers</h1>
    <p>Best in beauty. Inspired by you. Luxury quality, guaranteed.</p>
</div>

<!-- PRODUCTS -->
<div class="container my-5">
<div class="row g-4">

<?php while($row = $result->fetch_assoc()) { ?>

    <div class="col-12 col-md-4 col-lg-3">

        <div class="card text-center p-2 shadow-sm">

            <img src="images/<?php echo $row['image']; ?>">

            <h5 class="mt-2"><?php echo $row['name']; ?></h5>

            <p class="price">Rs. <?php echo $row['price']; ?></p>

            <a href="add_to_cart.php?id=<?php echo $row['id']; ?>"
               class="btn btn-sm w-100"
               style="background:#f54284;color:#fff;border-radius:20px;">
               🛒 Add to Cart
            </a>

        </div>

    </div>

<?php } ?>

</div>
</div>

<?php include "footer.php"; ?>