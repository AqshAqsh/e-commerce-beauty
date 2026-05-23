<?php
session_start();

include "db.php";
include "header.php";
include "links.php";

// Fetch products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>


<style>
.card img{
    height:250px;
    object-fit:cover;
}
.filter-btn{
    margin:5px;
    color:white;
    background:#ec1f67;
    border:1px solid #ec1f67;
    transition:0.3s;
}

/* 🔥 FIX HOVER */
.filter-btn:hover{
    background:#f70a61 !important;
    border-color:#f70a61 !important;
    color:white !important;
}

        .category-section {
            display: flex;
            justify-content: center;
            gap: 30px;
            padding: 40px 0;
        }
        .category-item {
            text-align: center;
        }

        .category-item img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            /* makes image circular */
            object-fit: cover;
            /* image proper fit */
        }

        .category-item p {
            margin-top: 15px;
            font-size: 16px;
            font-weight: 500;
        }

</style>
</head>

<body>

<div class="container mt-4">

<h2 class="text-center">Our Products</h2>

<!-- 🔥 FILTER BUTTONS -->
<div class="text-center my-3">

    <button class="btn btn filter-btn" style="color:aliceblue; background-color:#ec1f67" onclick="loadData('all')">All</button>
    <button class="btn btn filter-btn" onclick="loadData('Accessories')">Accessories</button>
    <button class="btn btn filter-btn" onclick="loadData('Brushes & Tools')">Brushes & Tools</button>
    <button class="btn btn filter-btn" onclick="loadData('lipglose')">Lipglose</button>
    <button class="btn btn filter-btn" onclick="loadData('foundation')">Foundation</button>
    <button class="btn btn filter-btn" onclick="loadData('lipsticks')">Lipsticks</button>
    <button class="btn btn filter-btn" onclick="loadData('Face')">FacePowder</button>

</div>
  
            
        

<!-- PRODUCTS SHOW AREA -->
<div class="row" id="productBox"></div>

</div>

<script>
function loadData(category){

    let url = "load_products.php?category=" + category;

    fetch(url)
    .then(res => res.text())
    .then(data => {
        document.getElementById("productBox").innerHTML = data;
    });
}

// default load
loadData('all');
</script>
<?php include "footer.php"; ?>
</body>
</html>