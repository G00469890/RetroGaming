
/* Consoles section */

function updateConsoleList() {

    fetch("get_consoles.php")
        .then(response => {
            if (!response.ok) {
                throw new Error("Request failed");
            }

            return response.json();
        })

        .then(data => {

            const container =
                document.getElementById("console-cards");

            container.innerHTML = "";

            data.forEach(consoleItem => {

                const card = document.createElement("article");
                card.className = "console-card";

                const name = document.createElement("h2");
                name.textContent = consoleItem.name;

                const manufacturer = document.createElement("p");
                manufacturer.textContent = consoleItem.manufacturer;

                const year = document.createElement("p");
                year.textContent = "Released: " + consoleItem.release_year;

                const description = document.createElement("p");
                description.textContent = consoleItem.description;

                card.append(name, manufacturer, year, description);
                container.appendChild(card);
            });
        })

        .catch(error => {
            console.error(error);

            document.getElementById("console-cards")
                .textContent = "Unable to load consoles.";
        });
}


/* Games section */

function updateGameList() {

    fetch("get_games.php")
        .then(response => {
            if (!response.ok) {
                throw new Error("Request failed");
            }

            return response.text();
        })

        .then(data => {
            document.getElementById("game-list")
                .innerHTML = data;
        })

        .catch(error => {
            console.error(error);

            document.getElementById("game-list")
                .textContent = "Unable to load games.";
        });
}


/* Run the appropriate function for each page */

if (document.getElementById("console-cards")) {
    updateConsoleList();
}

if (document.getElementById("game-list")) {
    updateGameList();
}
