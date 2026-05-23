<?php
include("config.php");
session_start();

$name = $_SESSION['name'] ?? 'Admin';
$message = $_POST['message'] ?? '';

if (!empty($message)) {
    mysqli_query($conn, "INSERT INTO messages (sender_name, message) VALUES ('$name', '$message')");
}

header("Location: dashboard.php");
exit();
?>