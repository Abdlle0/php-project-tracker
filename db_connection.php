<?php

$servername = "localhost";
$username = "CHANGE_ME";
$password = "CHANGE_ME";
$database = "CHANGE_ME";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("connection failed: " . mysqli_connect_error());
}

?>