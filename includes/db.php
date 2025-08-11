<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$database = "skill_swap";
$port = "3307";

$conn = mysqli_connect($servername, $username, $password, $database, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

