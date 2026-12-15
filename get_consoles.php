<?php

require_once "db_connect.php";

header("Content-Type: application/json");

$sql = "SELECT * FROM consoles ORDER BY release_year";

$result = $conn->query($sql);

$consoles = [];

while ($row = $result->fetch_assoc()) {
    $consoles[] = $row;
}

echo json_encode($consoles);

$conn->close();