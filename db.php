<?php
$host = "localhost";
$user = "root"; 
$pass = ""; 
$dbname = "hasindu";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database Could not connect.: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>