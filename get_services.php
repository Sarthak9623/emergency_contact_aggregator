<?php
include("db.php");

$q = "SELECT * FROM emergency_services";
$r = mysqli_query($conn,$q);

$data = [];
while($row = mysqli_fetch_assoc($r)){
    $data[] = $row;
}

echo json_encode($data);
?>