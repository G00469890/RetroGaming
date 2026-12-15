<?php

require_once "db_connect.php";

$sql = "SELECT games.title,
               games.release_year,
               games.image_path,
               consoles.name AS console_name
        FROM games
        INNER JOIN consoles
        ON games.console_id = consoles.id
        ORDER BY consoles.name, games.title";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {

    echo '<article class="game-card">';

    echo '<img src="' .
        htmlspecialchars($row["image_path"] ?? "") .
        '" alt="' .
        htmlspecialchars($row["title"]) . '">';

    echo '<h2>' .
        htmlspecialchars($row["title"]) .
        '</h2>';

    echo '<p>Console: ' .
        htmlspecialchars($row["console_name"]) .
        '</p>';

    echo '<p>Released: ' .
        htmlspecialchars($row["release_year"]) .
        '</p>';

    echo '</article>';
}

$conn->close();