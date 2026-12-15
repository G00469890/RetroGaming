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

        .catch(() => {
            document.getElementById("game-list")
                .textContent = "Unable to load games.";
        });
}

updateGameList();