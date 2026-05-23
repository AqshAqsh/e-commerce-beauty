<!DOCTYPE html>
<html>
<head>

<title>Face Products</title>

<link href="style.css" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    font-family: Arial;
}

.top-section{
    background-color: rgb(231, 147, 147);
    text-align:center;
    padding:25px 15px;
}

.price{
    color:#fa045e;
    margin-top:8px;
}

.card img{
    width:100%;
    height:280px;
    object-fit:cover;
    border-radius:5px;
}

a{
    text-decoration:none;
    color:inherit;
}

</style>

</head>

<body>

<!-- HEADER -->
<div id="header 2"></div>

<script>
fetch("header 2.html")
.then(res => res.text())
.then(data => {
    document.getElementById("header 2").innerHTML = data;
});
</script>

<!-- TOP SECTION -->
<div class="top-section">
    <h2>FACE</h2>
    <p>
        Complexion essentials that glide on with skin-loving ingredients. <br>
        Flawless skin starts here—perfect for South Asian skin tones.
    </p>
</div>

<!-- PRODUCTS GRID -->
<div class="container my-4">
<div class="row g-4">

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="yo.webp">
            <h4>Beauty Sunscreen</h4>
            <p class="price">Rs.2,375</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="po.webp">
            <h4>Softlight HD Setting</h4>
            <p class="price">Rs.2,895</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="Cleaner.webp">
            <h4>Brightening Foam Cleanser</h4>
            <p class="price">Rs.3,995</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="Makeup.webp">
            <h4>Makeup Setting Spray</h4>
            <p class="price">Rs.2,375</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="Huda.webp">
            <h4>Huda Beauty</h4>
            <p class="price">Rs.2,895</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="high.webp">
            <h4>Highlighter</h4>
            <p class="price">Rs.3,995</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="blush.webp">
            <h4>Blush Crush</h4>
            <p class="price">Rs.2,375</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="glass.jpg">
            <h4>Glass Skin Kit</h4>
            <p class="price">Rs.2,895</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="pic.webp">
            <h4>Beauty Product</h4>
            <p class="price">Rs.3,995</p>
        </div>
    </div>

    <!-- LAST SINGLE PRODUCT -->
   </div>
</div>

<!-- FOOTER -->
<div id="footer1"></div>

<script>
fetch("footer1.html")
.then(res => res.text())
.then(data => {
    document.getElementById("footer1").innerHTML = data;
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>