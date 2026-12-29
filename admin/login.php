<?php

require_once __DIR__ . '/controllers/AuthController.php';

AuthController::guestOnly();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$message = "";
$email_error = false;
$password_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = AuthController::login(
        $_POST['email'] ?? '',
        $_POST['password'] ?? ''
    );

    $message = $result['message'];
    $email_error = $result['email_error'];
    $password_error = $result['password_error'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Your Website</title>

    <link rel="stylesheet" href="../assets/css/admin_login.css?v=32">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <canvas class="dna-background" aria-hidden="true"></canvas>

    <main class="auth-wrapper">

        <section class="brand-panel">
           
            <div class="brand-content">


                <h1>
                    Everything<br>
                    starts with<br>
                    <span>one login.</span>
                </h1>

                <p>
                    Access your administration panel and
                    manage your website securely.
                </p>

            </div>

        </section>


        <section class="form-panel">

            <div class="mobile-logo" aria-label="Alfredson Dizon logo">
                <img src="../assets/images/image.png" alt="Alfredson Dizon logo">
            </div>

            <div class="login-container">

                <div class="login-heading">
                    <h2>Welcome back.</h2>
                    <span class="form-label">ADMIN ACCOUNT ACCESS</span>
                </div>

                <?php if (!empty($message)): ?>

                    <div class="login-alert error-alert" id="login-error" role="alert" aria-live="assertive">
                        <span class="alert-icon">!</span>

                        <span class="alert-text">
                            <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </div>

                <?php endif; ?>

                <form method="POST" action="login.php" novalidate>

                    <div class="form-group">

                        <label for="email">Email address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="name@example.com"
                            autocomplete="username"
                            value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            aria-invalid="<?php echo $email_error ? 'true' : 'false'; ?>"
                            <?php echo $email_error ? 'aria-describedby="login-error"' : ''; ?>
                            required>

                    </div>

                    <div class="form-group">

                        <div class="password-heading">
                            <label for="password">Password</label>
                        </div>

                        <div class="password-wrapper">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                aria-invalid="<?php echo $password_error ? 'true' : 'false'; ?>"
                                <?php echo $password_error ? 'aria-describedby="login-error"' : ''; ?>
                                required>

                            <button
                                type="button"
                                id="togglePassword"
                                class="toggle-password">
                                SHOW
                            </button>

                        </div>

                    </div>

                    <div class="remember-row">

                        <label class="remember-label">
                            <input type="checkbox" name="remember">
                            <span>Remember me</span>
                        </label>

                    </div>

                    <button type="submit" class="login-button">
                        <span class="button-text">Sign in </span>
                    </button>

                </form>

            </div>

        </section>

    </main>

    <script src="../assets/js/hide.js?v=1" defer></script>
    <script src="../assets/js/script.js?v=32" defer></script>

</body>

</html>