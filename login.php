<?php 
include "db.php"; 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 🔐 Secure query
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {

            // ✅ SESSION SET
            $_SESSION['user'] = $row['name'];
            $_SESSION['user_id'] = $row['id'];

            // 🔁 REDIRECT LOGIC
            $redirect = $_SESSION['redirect_url'] ?? "index.php";
            unset($_SESSION['redirect_url']);

            header("Location: $redirect");
            exit();

        } else {
            $error = "❌ Wrong Password";
        }

    } else {
        $error = "❌ User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Login</h2>

<!-- ERROR MESSAGE -->
<?php if (!empty($error)) { ?>
    <div class="alert alert-danger">
        <?php echo $error; ?>
    </div>
<?php } ?>

<form method="POST">
    <input class="form-control mb-2" name="email" placeholder="Email" required>
    <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-success" name="login">Login</button>
</form>

<a href="register.php">Create new account</a>

</body>
</html>