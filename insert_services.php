<?php
$conn = mysqli_connect("localhost","root","","emergency_db");

$maharashtraCities = [
 ["Mumbai",19.0760,72.8777],
 ["Pune",18.5204,73.8567],
 ["Nagpur",21.1458,79.0882],
 ["Nashik",19.9975,73.7898],
 ["Aurangabad",19.8762,75.3433],
 ["Solapur",17.6599,75.9064],
 ["Amravati",20.9374,77.7796],
 ["Kolhapur",16.7050,74.2433],
 ["Sangli",16.8524,74.5815],
 ["Jalgaon",21.0077,75.5626],
 ["Akola",20.7030,77.0235],
 ["Latur",18.4088,76.5604],
 ["Dhule",20.9020,74.7776],
 ["Ahmednagar",19.0946,74.7384],
 ["Chandrapur",19.9703,79.3024],
 ["Parbhani",19.2686,76.7708],
 ["Jalna",19.8410,75.8860],
 ["Bhiwandi",19.3002,73.0588],
 ["Panvel",18.9881,73.1105],
 ["Thane",19.2183,72.9781]
];

$services = [
 ["police","Police Commissionerate","100"],
 ["fire","Fire Brigade","101"],
 ["ambulance","Ambulance Service","108"],
 ["women","Women Helpline","1091"],
 ["hospital","General Hospital","108"],
 ["disaster","Disaster Management Cell","1077"]
];

foreach ($maharashtraCities as $city) {
    foreach ($services as $s) {

        $lat = $city[1] + (rand(-25,25)/1000);
        $lng = $city[2] + (rand(-25,25)/1000);

        $sql = "INSERT INTO emergency_services 
        (category,name,phone,email,address,city,state,latitude,longitude)
        VALUES (
        '$s[0]',
        '{$city[0]} $s[1]',
        '$s[2]',
        '$s[0].".strtolower($city[0])."@gov.in',
        '$s[1], {$city[0]}',
        '{$city[0]}',
        'Maharashtra',
        '$lat',
        '$lng'
        )";

        mysqli_query($conn,$sql);
    }
}

echo "All services inserted successfully";
?>