<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <link rel="stylesheet" href="style.css">

  <title>Responsive Footer</title>

  <style>
    .footer {
    background: linear-gradient(to left, #f70a61, #f78ca0);
      border-top: 1px solid #ddd;
      width: 100%;
      color: white;
    }

    .footer-box {
      margin-bottom: 30px;
    }

    .logo {
      font-size: 32px;
      font-weight: bold;
      color: white;
      text-decoration: none;
    }

    .footer-box p {
      font-size: 14px;
      line-height: 1.8;
      color: #f1f1f1;
    }

    .footer-box h4,
    .footer-box h3 {
      font-size: 18px;
      margin-bottom: 20px;
      font-weight: bold;
      color: white;
    }

    .footer-box ul {
      list-style: none;
      padding: 0;
    }

    .footer-box ul li {
      margin-bottom: 10px;
    }

    .footer-box ul li a {
      text-decoration: none;
      color: #e4e4e4;
      transition: 0.3s;
    }

    .footer-box ul li a:hover {
      color: pink;
    }

    .social-icons {
      margin-top: 20px;
    }

    .social-icons i {
      background: #111;
      color: white;
      width: 38px;
      height: 38px;
      border-radius: 50%;
      text-align: center;
      line-height: 38px;
      margin-right: 10px;
      transition: 0.3s;
      cursor: pointer;
    }

    .social-icons i:hover {
      background: pink;
      color: black;
    }

    .footer-bottom {
      background: rgb(223, 113, 133);
      text-align: center;
      padding: 15px;
      font-size: 14px;
      color: white;
    }

    @media(max-width:768px) {
      .footer-box {
        text-align: center;
      }

      .social-icons {
        justify-content: center;
      }
    }
  </style>
</head>

<body>

  <!-- Footer Start -->
  <footer class="footer mt-5">

    <div class="container py-5">
      <div class="row">

        <!-- Left Side -->
        <div class="col-lg-4 col-md-6 col-sm-12 footer-box">
          <a href="Nav1.html" class="logo text-decoration-none">
            Beauty Blog
          </a>

          <p class="mt-3">
            A beauty blog shares simple tips, product reviews, and beauty routines
            related to skincare, makeup, and hair care. It helps readers enhance
            their natural beauty and stay updated with the latest beauty trends.
          </p>
        </div>

        <!-- Menu -->
        <div class="col-lg-4 col-md-6 col-sm-12 footer-box">
          <h4>MENU</h4>

          <ul>
            <li><a href="Shop All.html">Shop All</a></li>
            <li><a href="Bestseller.html">Bestsellers</a></li>
            <li><a href="New.Trending.html">New & Trending</a></li>
            <li><a href="Bundles1.html">Bundles</a></li>
          </ul>
        </div>

        <!-- Contact -->
        <div class="col-lg-4 col-md-12 col-sm-12 footer-box">
          <h3>CONTACT INFO</h3>

          <p>
            <i class="fa fa-envelope me-2"></i>
            info@BeautyBlog.com
          </p>

          <p>
            <i class="fa fa-phone me-2"></i>
            +92 3000528672
          </p>

          <p>
            <i class="fa fa-map-marker-alt me-2"></i>
            Main GT Road Gujranwala
          </p>

          <!-- Social Icons -->
          <div class="social-icons d-flex">
            <i class="fab fa-facebook-f"></i>
            <i class="fab fa-instagram"></i>
            <i class="fab fa-tiktok"></i>
            <i class="fab fa-youtube"></i>
          </div>

        </div>

      </div>
    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom">
      © 2026 Beauty Blog. Fashion & Quality.
    </div>

  </footer>
  <!-- Footer End -->


  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>