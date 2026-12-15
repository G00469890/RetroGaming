<?php

require_once "db_connect.php";

$sql = "SELECT games.title,
               games.release_year,
               consoles.name AS console_name
        FROM games
        INNER JOIN consoles
        ON games.console_id = consoles.id
        ORDER BY consoles.name, games.title";

$result = $conn->query($sql);

$currentConsole = "";

while ($row = $result->fetch_assoc()) {

    if ($currentConsole != $row["console_name"]) {

        if ($currentConsole != "") {
            echo "</section>";
        }

        $currentConsole = $row["console_name"];

        echo '<section class="game-card">';
        echo "<h2>";
        echo htmlspecialchars($currentConsole);
        echo "</h2>";
    }

    echo "<p>";
    echo htmlspecialchars($row["title"]);
    echo " - ";
    echo htmlspecialchars($row["release_year"]);
    echo "</p>";
}

if ($currentConsole != "") {
    echo "</section>";
} else {
    echo "<p>No games found.</p>";
}

$conn->close();