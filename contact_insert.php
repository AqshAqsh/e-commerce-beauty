<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

mysqli_query($conn, "
INSERT INTO contact_messages (name,email,message,created_at)
VALUES ('$name','$email','$message',NOW())
");

header("Location: contactus.php?sent=1");
exit();
?>