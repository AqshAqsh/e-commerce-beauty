<?php include("config.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 col-md-4 mx-auto">
        <h3 class="text-center">Admin Signup</h3>

        <form method="POST">
            <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

            <button name="signup" class="btn btn-primary w-100">Signup</button>
        </form>

        <p class="mt-2 text-center">
            Already have account? <a href="login.php">Login</a>
        </p>
    </div>
</div>

</body>
</html>

<?php
if(isset($_POST['signup'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users(name,email,password) 
    VALUES('$name','$email','$password')");

    echo "<script>alert('Signup Successful'); window.location='login.php';</script>";
}
?>