<?php
include("db.php");

$search = $_GET['q'];

$q = "SELECT * FROM emergency_services 
      WHERE city LIKE '%$search%' 
      OR category LIKE '%$search%' 
      OR name LIKE '%$search%'";

$r = mysqli_query($conn,$q);

$data = [];
while($row = mysqli_fetch_assoc($r)){
    $data[] = $row;
}

echo json_encode($data);
?>