<?php

require_once "../db_connect.php";

$sql = file_get_contents("schema.sql");

if ($conn->multi_query($sql)) {

    while ($conn->more_results()) {
        $conn->next_result();
    }

    echo "Database and tables created successfully.";

} else {
    echo "Error creating database.";
}

$conn->close();