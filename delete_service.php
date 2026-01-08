<?php
include("db.php");

$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM emergency_services WHERE id=$id");

echo "deleted";
?>