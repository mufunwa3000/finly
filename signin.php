
<?php
$error = $_GET["error"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Arimo:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/main_style.css">
    <link rel="stylesheet" href="css/signup.css">

    <title>Sign In - Finly</title>
</head>

<body>

    <div class="video-bg-container">
        <video autoplay muted loop playsinline class="bg-video">
            <source src="graphics/video2.mp4" type="video/mp4">
        </video>
        <div class="video-overlay"></div>
    </div>

    <div class="content-wrapper">
        <main>

            <h1>Welcome Back!</h1>

            <form action="login.php" method="post" novalidate>

                <!-- EMAIL -->
                <label for="email">Email:</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="example@gmail.com"
                    class="<?= $error == 'notfound' ? 'input-error' : '' ?>"
                    required>

                <?php if ($error == "notfound"): ?>
                    <p class="field-error">
                        No account found with this email.
                        Please sign up.
                    </p>
                <?php endif; ?>


                <!-- PASSWORD -->
                <label for="password">Password:</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="<?= $error == 'invaliddetails' ? 'someerrorr' : '' ?>"
                    required>

                <?php if ($error == "invaliddetails"): ?>
                    <p class="field-error">Incorrect username or password. Please try again.</p>
                <?php endif; ?>


                <!-- BUTTONS -->
                <div class="btn-section">
                    <button type="reset" class="reset-btn">
                        Clear All
                    </button>

                    <button type="submit" class="login-btn">
                        Log In
                    </button>
                </div>

            </form>

        </main>
    </div>

</body>
</html>
