<?php
session_start();
include "db.php";
include "header.php";
include "links.php";

if (!isset($_SESSION['user'])) {
?>

<div class="container my-5 text-center">
    <h3>Please Login or Signup</h3>

    <a href="login.php" class="btn btn-primary">Login</a>
    <a href="register.php" class="btn btn-warning">Signup</a>
</div>

<?php
    include "footer.php";
    exit();
}
?>

<div class="container my-5">
    <h2>Welcome, <?php echo $_SESSION['user']; ?></h2>

    <p>This is your profile page.</p>

    <a href="logout.php" class="btn btn-danger">Logout</a>
</div>

<?php include "footer.php"; ?>