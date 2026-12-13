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
        <h1>Your Gaming Capsule Account</h1>
        <p>Sign in or create an account to keep your favourite consoles in one place.</p>

        <nav aria-label="Account options">
            <a href="#sign-in">Sign in</a>
            <a href="#sign-up">Create an account</a>
        </nav>

        <section aria-labelledby="sign-in">
            <h2 id="sign-in">Sign in</h2>
            <p>Enter the username and password you chose when you signed up.</p>

            <form method="post" action="account.php" aria-labelledby="sign-in">
                <p>
                    <label for="login-username">Username</label><br>
                    <input
                        type="text"
                        id="login-username"
                        name="username"
                        placeholder="e.g. pixelplayer"
                        autocomplete="username"
                        autocapitalize="none"
                        maxlength="24"
                        required>
                </p>

                <p>
                    <label for="login-password">Password</label><br>
                    <input
                        type="password"
                        id="login-password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required>
                </p>

                <button type="submit" name="action" value="login">Sign in</button>
            </form>

            <p>New to Gaming Capsule? <a href="#sign-up">Create an account</a>.</p>
        </section>

        <section aria-labelledby="sign-up">
            <h2 id="sign-up">Create an account</h2>
            <p>All fields in this form are required.</p>

            <form method="post" action="account.php" aria-labelledby="sign-up">
                <p>
                    <label for="display-name">Display name</label><br>
                    <small id="display-name-help">Enter the name you want shown on your account page.</small><br>
                    <input
                        type="text"
                        id="display-name"
                        name="display_name"
                        placeholder="e.g. Alex"
                        autocomplete="nickname"
                        maxlength="80"
                        aria-describedby="display-name-help"
                        required>
                </p>

                <p>
                    <label for="signup-username">Username</label><br>
                    <small id="username-help">Use 3 to 24 letters, numbers or underscores.</small><br>
                    <input
                        type="text"
                        id="signup-username"
                        name="username"
                        placeholder="e.g. pixelplayer"
                        autocomplete="username"
                        autocapitalize="none"
                        minlength="3"
                        maxlength="24"
                        pattern="[A-Za-z0-9_]{3,24}"
                        aria-describedby="username-help"
                        required>
                </p>

                <p>
                    <label for="signup-email">Email address</label><br>
                    <input
                        type="email"
                        id="signup-email"
                        name="email"
                        placeholder="e.g. alex@example.com"
                        autocomplete="email"
                        maxlength="254"
                        required>
                </p>

                <p>
                    <label for="signup-password">Password</label><br>
                    <small id="password-help">Use at least eight characters.</small><br>
                    <input
                        type="password"
                        id="signup-password"
                        name="password"
                        placeholder="Create a password"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        aria-describedby="password-help"
                        required>
                </p>

                <p>
                    <label for="confirm-password">Confirm password</label><br>
                    <input
                        type="password"
                        id="confirm-password"
                        name="confirm_password"
                        placeholder="Re-enter your new password"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        required>
                </p>

                <button type="submit" name="action" value="register">Create account</button>
            </form>

            <p>Already have an account? <a href="#sign-in">Sign in</a>.</p>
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