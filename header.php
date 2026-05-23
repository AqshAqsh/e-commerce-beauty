<?php 
include "links.php"; 
?>

<style>

  .custom-navbar{
    background: linear-gradient(to left, #f78ca0, #f70a61);
    padding: 12px 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }

  .navbar-brand{
    font-size: 28px;
    font-weight: bold;
    color: #fff !important;
  }

  .s-img{
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #fff;
  }

  .navbar-nav .nav-link{
    color: #fff !important;
    font-size: 16px;
    font-weight: 500;
    margin: 0 8px;
    transition: 0.3s;
  }

  .navbar-nav .nav-link:hover{
    color: #000 !important;
  }

  .dropdown-menu{
    border: none;
    border-radius: 10px;
    box-shadow: 0 5px 15px hsla(334, 88%, 55%, 0.10);
  }

  .dropdown-item{
    padding: 10px 15px;
    transition: 0.3s;
  }

  .dropdown-item:hover{
    background: #f78ca0;
    color: #fff;
  }

  .cart-badge{
    background: #000;
    color: #fff;
    font-size: 12px;
    padding: 4px 7px;
    border-radius: 50%;
  }

  
  .login-btn{
    border-radius: 30px;
    padding: 6px 18px;
    border: 1px solid #fff;
    color: #fff;
    transition: 0.3s;
  }

  .login-btn:hover{
    background: #fff;
    color: #f70a61;
  }

  .signup-btn{
    border-radius: 30px;
    padding: 6px 18px;
    background: #000;
    border: none;
    color: #fff;
    transition: 0.3s;
  }

  .signup-btn:hover{
    background: #fff;
    color: #000;
  }

  .profile-icon{
    color: #fff;
    transition: 0.3s;
  }

  .profile-icon:hover{
    color: #000;
  }

</style>

<nav class="navbar navbar-expand-lg custom-navbar fixed-top">

  <div class="container">

    <!-- LOGO -->
    <a href="index.php" class="d-flex align-items-center text-decoration-none">

      <img src="images/download.png" class="s-img" alt="logo">

      <span class="navbar-brand ms-2">
        Beauty Blog
      </span>

    </a>

    <!-- MOBILE BTN -->
    <button class="navbar-toggler bg-light" 
            data-bs-toggle="collapse" 
            data-bs-target="#nav">

      <span class="navbar-toggler-icon"></span>

    </button>

    <!-- NAVBAR -->
    <div class="collapse navbar-collapse" id="nav">

      <!-- MENU -->
      <ul class="navbar-nav mx-auto align-items-lg-center">

        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="contactus.php">Contactus</a>
        </li>

        

        <li class="nav-item">
          <a class="nav-link" href="products.php">Products</a>
        </li>

        <!-- CATEGORY -->
        <li class="nav-item dropdown">

          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
            Categories
          </a>

          <ul class="dropdown-menu">

            <li>
              <a class="dropdown-item" href="products.php?category=lipglose">
                Lipglose
              </a>
            </li>

            <li>
              <a class="dropdown-item" href="products.php?category=Face">
                FacePowder 
              </a>
            </li>

            <li>
              <a class="dropdown-item" href="products.php?category=Brushes & Tools">
                Brushes & Tools
              </a>
            </li>

            <li>
              <a class="dropdown-item" href="products.php?category=Bundles">
                Foundation
              </a>
            </li>

            <li>
              <a class="dropdown-item" href="products.php?category=lipsticks">
                Lipsticks
              </a>
            </li>

            <li>
              <a class="dropdown-item" href="products.php?category=Accessories">
               Accessories
              </a>
            </li>

          </ul>

        </li>

        <!-- CART -->
        <?php if (isset($_SESSION['user'])) { ?>

        <li class="nav-item">

          <a class="nav-link" href="cart.php">

            🛒 Cart

            <?php 
              $count = isset($_SESSION['cart']) 
              ? array_sum($_SESSION['cart']) : 0;

              if ($count > 0) {
                echo "<span class='cart-badge'>$count</span>";
              }
            ?>

          </a>

        </li>

        <?php } ?>

        

        <!-- MY ORDERS -->
        <?php
        $user_id = $_SESSION['user_id'] ?? 0;

        if ($user_id) {

          $q = mysqli_query($conn,
          "SELECT COUNT(*) as total 
           FROM orders 
           WHERE user_id='$user_id'");

          $row = mysqli_fetch_assoc($q);

          if ($row['total'] > 0) {
        ?>

        <li class="nav-item">
          <a class="nav-link" href="order_history.php">
            My Orders
          </a>
        </li>

        <?php } } ?>

      </ul>

      <!-- RIGHT SIDE -->
      <div class="d-flex align-items-center">

        <?php if(isset($_SESSION['user'])) { ?>

          <!-- PROFILE -->
          <a href="profile.php" class="profile-icon me-3">

            <i class="fa fa-user-circle fa-2x"></i>

          </a>

          <!-- LOGOUT -->
          <a href="logout.php" class="btn login-btn btn-sm">
            Logout
          </a>

        <?php } else { ?>

          <!-- LOGIN -->
          <a href="login.php" class="btn login-btn btn-sm me-2">
            Login
          </a>

          <!-- SIGNUP -->
          <a href="register.php" class="btn signup-btn btn-sm">
            Signup
          </a>

          <!-- PROFILE ICON -->
          <a href="profile.php" class="profile-icon ms-3 opacity-50">

            <i class="fa fa-user-circle fa-2x"></i>

          </a>

        <?php } ?>

      </div>

    </div>

  </div>

</nav>

<div style="margin-top:95px;"></div>