<!DOCTYPE html>
<html>
<head>

<title>Bundles</title>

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
    padding:25px 0;
}

.price{
    color:#fa045e;
    margin-top:8px;
}

.card img{
    width:100%;
    height:300px;
    object-fit:cover;
}
</style>

</head>

<body>

<!-- HEADER -->
<div id="header"></div>

<script>
fetch("header 2.html")
.then(res => res.text())
.then(data => {
  document.getElementById("header").innerHTML = data;
});
</script>

<!-- TITLE -->
<div class="top-section">
    <h2>BUNDLES</h2>
    <p>Bundles made for beauty lovers! Carefully curated for the best value.</p>
</div>

<!-- PRODUCTS GRID -->
<div class="container my-4">
<div class="row g-4">

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="makeupbag1.webp">
            <h4>Makeup Fixer Spray</h4>
            <p class="price">Rs.2,375</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="blusher7.jpg">
            <h4>Blush Makeup Tray</h4>
            <p class="price">Rs.2,895</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="lipstick6.webp">
            <h4>Almay Hydrating Lip Gloss</h4>
            <p class="price">Rs.3,995</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card p-2 text-center">
            <img src="brushes12.jpg">
            <h4>Lip Liner</h4>
            <p class="price">Rs.3,995</p>
        </div>
    </div>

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