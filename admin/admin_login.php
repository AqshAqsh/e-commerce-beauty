<?php
session_start();
include("config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 col-md-4 mx-auto">
        <h3 class="text-center">Admin Login</h3>

        <form method="POST">
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

            <button name="login" class="btn btn-success w-100">Login</button>
        </form>

        <p class="mt-2 text-center">
            Don't have account? <a href="signup.php">Signup</a>
        </p>
    </div>
</div>

</body>
</html>

<?php
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(!$query){
        die("Query Failed: " . mysqli_error($conn));
    }

    if(mysqli_num_rows($query) > 0){
        $user = mysqli_fetch_assoc($query);

        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];

            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Wrong Password');</script>";
        }
    } else {
        echo "<script>alert('Email not found');</script>";
    }
}
?>