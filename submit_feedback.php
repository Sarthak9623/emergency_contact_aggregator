<?php
include("db.php");

$name = $_POST['name'];
$contact = $_POST['contact'];
$message = $_POST['message'];

$q = "INSERT INTO feedback (name,contact,message)
      VALUES ('$name','$contact','$message')";

mysqli_query($conn,$q);

echo "success";
?>