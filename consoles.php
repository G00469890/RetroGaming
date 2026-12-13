<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>History | Gaming Capsule</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap">
</head>
<body>
    <header>
        <a href="index.php">Gaming Capsule</a>

        <nav aria-label="Main navigation">
            <a href="index.php">Home</a>
            <a href="history.php">History</a>
            <a href="consoles.php">Consoles</a>
            <a href="account.php">Account</a>
            <a href="cart.php">Cart</a>
        </nav>
    </header>

    <main>
        <h1>Retro Gaming Consoles</h1>

        <p>
            Explore the handheld systems that changed where and how people play.
            Each console profile covers its maker, debut year and the features that
            made it stand out.
        </p>

        <section aria-labelledby="catalogue-title">
            <h2 id="catalogue-title">Console catalogue</h2>
            <p>
                Open a console profile to learn about its hardware and place in
                handheld gaming history.
            </p>

            <p id="cart-status" role="status"></p>

            <div id="console-cards">
                <!-- The console cards retrieved from MySQL will appear here. -->
            </div>
        </section>

        <section aria-labelledby="favourites-title">
            <h2 id="favourites-title">Build your favourites list</h2>
            <p>
                Save up to five consoles to your account. Your list gives you a
                quick way back to the profiles you want to revisit.
            </p>
            <p><a href="account.php">Go to your account</a></p>
        </section>
    </main>

    <footer class="py-4 mt-4">
        <ul class="nav justify-content-center pb-3 mb-3 border-bottom">
            <li class="nav-item"><a href="index.php" class="nav-link px-2 text-muted">Home</a></li>
            <li class="nav-item"><a href="history.php" class="nav-link px-2 text-muted">History</a></li>
            <li class="nav-item"><a href="consoles.php" class="nav-link px-2 text-muted">Consoles</a></li>
            <li class="nav-item"><a href="account.php" class="nav-link px-2 text-muted">Account</a></li>
            <li class="nav-item"><a href="cart.html" class="nav-link px-2 text-muted">Cart</a></li>
        </ul>
        <p class="text-center text-muted mb-0">&copy; Retro Gaming. All rights reserved.</p>
    </footer>
</body>
</html>