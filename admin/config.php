<?php
$conn = mysqli_connect("localhost","root","","shopping");

if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>