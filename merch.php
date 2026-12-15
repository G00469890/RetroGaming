
<?php
session_start();

if (!isset($_SESSION['merch_token'])) {
    $_SESSION['merch_token'] = bin2hex(random_bytes(32));
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Merchandise | Gaming Capsule</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/merch.css">
</head>

<body>

    <!-- Navigation -->

    <header>
        <a href="index.php">Gaming Capsule</a>

        <nav aria-label="Main navigation">
            <a href="index.php">Home</a>
            <a href="consoles.php">Consoles</a>
            <a href="games.php">Games</a>
            <a href="account.php">Account</a>
            <a href="merch.php" aria-current="page">Merch</a>
        </nav>
    </header>

    <main class="merch-page"
          id="merch-page"
          data-token="<?= htmlspecialchars($_SESSION['merch_token'], ENT_QUOTES, 'UTF-8') ?>">

        <!-- Merchandise introduction -->

        <section class="merch-intro">

            <h1>Retro Gaming Merch</h1>

            <p>
                Discover our collection of pixel-art T-shirts,
                mini cartridge keyrings and retro gaming posters.
            </p>

            <p>This is a demo shop.</p>

        </section>

        <div class="merch-layout">

            <section class="merchandise-section">

                <h2>Shop our Merch</h2>

                <!-- Category filters -->

                <div id="merch-filters"
                     role="group"
                     aria-label="Filter merchandise">

                    <button type="button"
                            data-filter="all"
                            aria-pressed="true">
                        All
                    </button>

                    <button type="button"
                            data-filter="shirts"
                            aria-pressed="false">
                        T-shirts
                    </button>

                    <button type="button"
                            data-filter="keyrings"
                            aria-pressed="false">
                        Keyrings
                    </button>

                    <button type="button"
                            data-filter="posters"
                            aria-pressed="false">
                        Posters
                    </button>

                </div>

                <!-- Products retrieved from MySQL -->

                <div id="merch-products" aria-live="polite">
                    Loading merchandise...
                </div>

            </section>

            <!-- Shopping basket -->

            <aside class="shopping-cart">

                <h2>
                    Your Basket
                    (<span id="cart-count">0</span>)
                </h2>

                <p id="cart-status" role="status"></p>

                <ul id="cart-items">
                    <li>Your shopping basket is empty.</li>
                </ul>

                <div class="cart-summary">

                    <p>
                        Items:
                        <span id="cart-quantity">0</span>
                    </p>

                    <p>
                        <strong>
                            Total: €<span id="cart-total">0.00</span>
                        </strong>
                    </p>

                    <button type="button"
                            class="checkout-button"
                            disabled>
                        Proceed to Checkout
                    </button>

                    <p class="merch-note">
                        Checkout is currently in development.
                    </p>

                </div>

            </aside>

        </div>

    </main>

    <footer>
        <p>&copy; Gaming Capsule. All rights reserved.</p>
    </footer>

    <script src="js/merch.js"></script>

</body>
</html>
