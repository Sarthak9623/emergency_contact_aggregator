<?php
include("db.php");

$q = "INSERT INTO emergency_services
(category,name,phone,email,address,city,state,latitude,longitude)
VALUES (
'$_POST[category]',
'$_POST[name]',
'$_POST[phone]',
'$_POST[email]',
'$_POST[address]',
'$_POST[city]',
'$_POST[state]',
'$_POST[latitude]',
'$_POST[longitude]'
)";

mysqli_query($conn,$q);
echo "added";
?>