<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = NULL;
$port = 3306;

$conn = new mysqli(
    $servername,
    $username,
    $password,
    $dbname,
    $port
);

if ($conn->connect_error) {
    die("Connection failed");
}

$conn->set_charset("utf8mb4");