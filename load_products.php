<?php
include "db.php";

$category = $_GET['category'];

if($category == "all"){
    $query = "SELECT * FROM products";
} else {
    $query = "SELECT * FROM products WHERE category='$category'";
}

$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){
?>

<div class="col-md-4 mt-3">
    <div class="card text-center shadow-sm">
        <img src="images/<?php echo $row['image']; ?>">
        <div class="card-body">
            <h5><?php echo $row['name']; ?></h5>
            <p class="text-danger">Rs. <?php echo $row['price']; ?></p>
        </div>
    </div>
</div>

<?php } ?>