<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
 <link href="style.css" rel="stylesheet">
    <style>
        .top-section{
            background-color: rgb(231, 147, 147);
            text-align:center;
            padding:25px 0;
        }

        .price{
            color:#fa045e;
            font-weight:bold;
        }
.card img{
    width:100%;
    height:auto;
    object-fit:contain; 
    background-color:#f8f8f8;
}

    </style>
</head>

<body>
      <div id="header 2"></div>

  <script>
    fetch("header 2.html")
      .then(res => res.text())
      .then(data => {
        document.getElementById("header 2").innerHTML = data;
      });
  </script>

<div class="top-section">
    <h2>Makeup Brushes</h2>
</div>

<div class="container mt-4">
    <div class="row g-4">

        <!-- 1 -->
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card text-center">
                <img src="brushes4.webp" class="card-img-top">
                <div class="card-body">
                    <div>★★★★★ <span>158 reviews</span></div>
                    <h5>MAKEUP BRUSH 27TG</h5>
                    <p class="price">Rs.500</p>
                </div>
            </div>
        </div>

        <!-- 2 -->
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card text-center">
                <img src="brushes32.jpg" class="card-img-top">
                <div class="card-body">
                    <div>★★★★★ <span>228 reviews</span></div>
                    <h5>BEAKEY Makeup Brushes Set</h5>
                    <p class="price">Rs.2,000</p>
                </div>
            </div>
        </div>

        <!-- 3 -->
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card text-center">
                <img src="brushes31.jpg" class="card-img-top">
                <div class="card-body">
                    <div>★★★★★ <span>150 reviews</span></div>
                    <h5>Eye Makeup Brush Set</h5>
                    <p class="price">Rs.1,895</p>
                </div>
            </div>
        </div>

              <!-- 5 -->
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card text-center">
                <img src="brushes19.jpg" class="card-img-top">
                <div class="card-body">
                    <div>★★★★★ <span>228 reviews</span></div>
                    <h5>Brush With Reusable Makeup</h5>
                    <p class="price">Rs.1,595</p>
                </div>
            </div>
        </div>

        <!-- 6 -->
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card text-center">
                <img src="brushes13.jpg" class="card-img-top">
                <div class="card-body">
                    <div>★★★★★ <span>150 reviews</span></div>
                    <h5>Large Shader Brush</h5>
                    <p class="price">Rs.1,200</p>
                </div>
            </div>
        </div>

        <!-- 7 -->
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card text-center">
                <img src="brushes5.jpg" class="card-img-top">
                <div class="card-body">
                    <div>★★★★★ <span>158 reviews</span></div>
                    <h5>Pink Makeup Brushes Set</h5>
                    <p class="price">Rs.2,375</p>
                </div>
            </div>
        </div>

        <!-- 8 -->
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card text-center">
                <img src="brushes11.jpg" class="card-img-top">
                <div class="card-body">
                    <div>★★★★★ <span>228 reviews</span></div>
                    <h5>Base Makeup Brush</h5>
                    <p class="price">Rs.600</p>
                </div>
            </div>
        </div>

        <!-- 9 -->
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card text-center">
                <img src="brushes33.png" class="card-img-top">
                <div class="card-body">
                    <div>★★★★★ <span>150 reviews</span></div>
                    <h5>Eye Makeup Brush</h5>
                    <p class="price">Rs.900</p>
                </div>
            </div>
        </div>
<div class="col-lg-4 col-md-6 col-12">
            <div class="card text-center">
                <img src="brushes28.webp" class="card-img-top">
                <div class="card-body">
                    <div>★★★★★ <span>170 reviews</span></div>
                    <h5>Makeup Brush</h5>
                    <p class="price">Rs.900</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="footer1"></div>

      <script>
        fetch("footer1.html")
          .then(res => res.text())
          .then(data => {
            document.getElementById("footer1").innerHTML = data;
          });
      </script>
</body>
</html>