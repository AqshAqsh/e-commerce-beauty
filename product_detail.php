<?php
include "db.php";
include "header.php";
include "links.php";

if (!isset($_GET['id'])) {
    die("Product ID missing");
}

$id = (int)$_GET['id'];

$result = $conn->query("SELECT * FROM products WHERE id=$id");

if (!$result || $result->num_rows == 0) {
    die("Product not found");
}

$product = $result->fetch_assoc();
?>

<div class="container my-5">
    <br><br><br>
    <div class="row">

        <div class="col-md-5">
            
            <img src="images/<?php echo $product['image']; ?>" class="img-fluid" style="height:400px; object-fit:cover;">
        </div>

        <div class="col-md-7">
            <h2><?php echo $product['name']; ?></h2>

            <h4 class="text-danger">
                Rs. <?php echo $product['price']; ?>
            </h4>

            <p>
                This is a high quality product with premium finishing.  
                Perfect for daily use and stylish look.
            </p>

            <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" class="btn btn" style="color:aliceblue; background-color:#ec1f67">
                Add to Cart
            </a>
        </div>

    </div>
</div>

<?php include "footer.php"; ?>