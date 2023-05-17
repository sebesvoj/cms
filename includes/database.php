<?php

$servername = "md336.wedos.net";
$username = "w300531_cms";
$password = "mJwfSwhu";
$database_name = "d300531_cms";

//$servername = "localhost";
//$username = "cms";
//$password = "secret";
//$database_name = "cms";


$connect = mysqli_connect("$servername", "$username", "$password", "$database_name");

if (mysqli_connect_errno()) {
    exit("Failed to connect to MySQL: " . mysqli_connect_error());
}