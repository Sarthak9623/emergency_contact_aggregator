<?php
include("db.php");

$q = "UPDATE emergency_services SET
category='$_POST[category]',
name='$_POST[name]',
phone='$_POST[phone]',
email='$_POST[email]',
address='$_POST[address]',
city='$_POST[city]',
state='$_POST[state]',
latitude='$_POST[latitude]',
longitude='$_POST[longitude]'
WHERE id='$_POST[id]'";

mysqli_query($conn,$q);
echo "updated";
?>