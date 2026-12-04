<?php 

$hostname = "localhost";
$username = "root";
$password = "";
$db_name = "resort_db";

$conn = new mysqli($hostname, $username, $password, $db_name);

if ($conn) {
    // echo "Successfully connected!";
} else {
    echo "Failed to connect: ".$conn->error;
    }
