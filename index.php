<style>
  body {
    margin: 0;
    padding: 0;
    overflow-x: hidden;
    font-family: Arial, sans-serif;
    background: #fff;
  }

  /* HERO SECTION */
  .hero-section {
    background: linear-gradient(to left, #f70a61, #df7185);
    padding: 40px 20px;
    text-align: center;
    color: #fff;
  }

  .hero-section h1 {
    font-size: 50px;
    font-weight: bold;
  }

  .hero-section p {
    font-size: 18px;
  }

  /* CATEGORY SECTION */
  .category-section {
    display: flex;
    justify-content: center;
    gap: 40px;
    padding: 50px 0;
    flex-wrap: wrap;
  }

  .category-item {
    text-align: center;
    transition: 0.3s;
  }

  .category-item:hover {
    transform: translateY(-5px);
  }

  .category-item img {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #f8d7da;
  }

  .category-item p {
    margin-top: 12px;
    font-size: 16px;
    font-weight: 600;
    color: #333;
  }

  /* PRODUCT CARD */
  .product-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    transition: 0.3s ease;
    background: #fff;
  }

  .product-card:hover {
    transform: translateY(-5px);
  }

  .product-card img {
    height: 280px;
    width: 100%;
    object-fit: cover;
  }

  .product-card h5 {
    font-size: 18px;
    margin-top: 10px;
    font-weight: 600;
  }

  .price {
    color: #fa045e;
    font-size: 18px;
    font-weight: bold;
  }

  /* BUTTON */
  /* BUTTON */
.product-card .btn {
  background-color: #f54284;
  color: #fff;
  border: 1px solid #f54284;
  transition: 0.3s ease;
  border-radius: 30px;
  font-weight: 500;
}

.product-card .btn:hover {
  background-color: #f70a61;
  border-color: #f70a61;
  color: #fff;
}

/* OUTLINE BUTTON */
.product-card .btn-outline-dark {
  background-color: transparent;
  color: #f54284;
  border: 1px solid #f54284;
}

.product-card .btn-outline-dark:hover {
  background-color: #f70a61;
  border-color: #f70a61;
  color: #fff;
}
  .section-title {
    text-align: center;
    margin-bottom: 40px;
    font-weight: bold;
    font-size: 40px;
  }
</style>

<?php
session_start();

include "db.php";
include "header.php";
include "links.php";

// Fetch products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<div class="hero-section">
  <h1>Shop All</h1>
  <p>International Luxury Quality. Award-winning Brand. Proudly Pakistani.</p>
</div>

  
<div class="container">
    <div class="category-section">

        <div class="category-item" onclick="loadData('')">
            <img src="images/brushes33.png" alt="Exclusive Bundles">
            <p>Exclusive Bundles</p>
        </div>

        <div class="category-item" onclick="loadData('')">
            <img src="images/facecleansing1.jpg" alt="New!">
            <p>New!</p>
        </div>

        <div class="category-item" onclick="loadData('')">
            <img src="images/facepowder10.jpg" alt="Face">
            <p>Face</p>
        </div>

        <div class="category-item" onclick="loadData('')">
            <img src="images/brushes11.jpg" alt="Brushes & Tools">
            <p>Brushes & Tools</p>
        </div>

        <div class="category-item" onclick="loadData('')">
            <img src="images/liplose1.webp" alt="Lips">
            <p>Lips</p>
        </div>

    </div>
</div>

<!-- PRODUCTS -->
<div class="container my-5">

  <h2 class="section-title">New & Trending</h2>

  <div class="row">

    <?php while($row = $result->fetch_assoc()) { ?>

      <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

        <div class="card product-card shadow-sm h-100">

          <img src="images/<?php echo $row['image']; ?>">

          <div class="card-body text-center">

            <div class="mb-2 text-warning">
              ★★★★★
            </div>

            <h5><?php echo $row['name']; ?></h5>

            <p class="price">
              Rs. <?php echo $row['price']; ?>
            </p>

            <a href="product_detail.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-sm w-100 mb-2">
               View Detail
            </a>

            <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-outline-dark btn-sm w-100">
               🛒 Add to Cart
            </a>

          </div>

        </div>

      </div>

    <?php } ?>

  </div>

</div>

<?php include "footer.php"; ?>