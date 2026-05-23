<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Register | Beauty Blog</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    font-family:Arial,sans-serif;
    background:#f8f8f8;
}

.register-wrapper{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px;
}

.register-box{
    width:100%;
    max-width:500px;
    background:#fff;
    padding:35px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.15);
}

.register-title{
    text-align:center;
    margin-bottom:25px;
}

.register-title h2{
    color:#f54284;
    font-weight:bold;
}

.form-control{
    border-radius:12px;
    padding:12px;
}

.form-control:focus{
    border-color:#f54284;
    box-shadow:0 0 8px rgba(245,66,132,.4);
}

.btn-register{
    width:100%;
    background:#f54284;
    color:white;
    border:none;
    padding:12px;
    border-radius:30px;
    transition:.3s;
}

.btn-register:hover{
    background:#f70a61;
    color:white;
}

.login-link{
    text-align:center;
    margin-top:15px;
}

.login-link a{
    color:#f54284;
    text-decoration:none;
    font-weight:bold;
}

</style>
</head>

<body>

<div class="register-wrapper">

<div class="register-box">

<div class="register-title">
<h2>Create Account</h2>
<p>Join Beauty Blog</p>
</div>

<form method="POST">

<input 
class="form-control mb-3" 
name="name" 
placeholder="Full Name"
required
>

<input 
class="form-control mb-3" 
type="email"
name="email" 
placeholder="Email Address"
required
>

<input 
class="form-control mb-3" 
type="text"
name="phone" 
placeholder="Phone Number"
required
>

<textarea
class="form-control mb-3"
name="address"
placeholder="Address"
required
></textarea>

<input 
class="form-control mb-3"
type="password"
name="password"
placeholder="Password"
required
>

<input 
class="form-control mb-3"
type="password"
name="confirm_password"
placeholder="Confirm Password"
required
>

<button class="btn-register" name="register">
Register
</button>

</form>

<?php

if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$address=$_POST['address'];
$password=$_POST['password'];
$confirm=$_POST['confirm_password'];

if($password != $confirm){

echo "<script>alert('Passwords do not match')</script>";

}else{

$password=password_hash($password,PASSWORD_DEFAULT);

$sql="INSERT INTO users(name,email,phone,address,password)
VALUES(
'$name',
'$email',
'$phone',
'$address',
'$password'
)";

if($conn->query($sql)){

echo "<script>
alert('Registered Successfully');
window.location='login.php';
</script>";

}else{

echo "<script>
alert('Email already exists');
</script>";

}

}

}

?>

<div class="login-link">
Already have an account?
<a href="login.php">Login</a>
</div>

</div>

</div>

</body>
</html>