<?php
$errors = $_GET["errors"] ?? [];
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
    <title>Sign Up - Finly</title>
</head>
<body>

    <div class="video-bg-container">
        <video autoplay muted loop playsinline class="bg-video">
            <source src="graphics/video2.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="video-overlay"></div>
    </div>

    <div class="content-wrapper">
        <header>
            <h1>Create An Account...</h1>
        </header>
        <main>
            <!-- SIGN UP FORM-->
            <form action="register.php" method="post" novalidate>

                <!-- FIRST NAME -->
                <label for="first_name">Name:</label>
                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    placeholder="What's your name?"
                    class="<?= isset($errors['first_name']) ? 'input-error' : '' ?>"
                    required>

                <?php if (isset($errors['first_name'])): ?>
                    <p class="field-error">
                        <?= $errors['first_name'] == "required"
                            ? "First name is required."
                            : "First name must contain letters only." ?>
                    </p>
                <?php endif; ?>


                <!-- SURNAME -->
                <label for="last_name">Surname:</label>
                <input
                    type="text"
                    id="last_name"
                    name="last_name"
                    placeholder="What's your surname?"
                    class="<?= isset($errors['last_name']) ? 'input-error' : '' ?>"
                    required>

                <?php if (isset($errors['last_name'])): ?>
                    <p class="field-error">
                        <?= $errors['last_name'] == "required"
                            ? "Surname is required."
                            : "Surname must contain letters only." ?>
                    </p>
                <?php endif; ?>


                <!-- EMAIL -->
                <label for="email">Email:</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="example@gmail.com"
                    class="<?= isset($errors['email']) ? 'input-error' : '' ?>"
                    required>

                <?php if (isset($errors['email'])): ?>
                    <p class="field-error">
                        <?php
                        if ($errors['email'] == "required") {
                            echo "Email address is required.";
                        } elseif ($errors['email'] == "invalid") {
                            echo "Please enter a valid email address.";
                        } elseif ($errors['email'] == "exists") {
                            echo "This email is already registered.";
                        }
                        ?>
                    </p>
                <?php endif; ?>


                <!-- PASSWORD -->
                <label for="password">Password:</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    class="<?= isset($errors['password']) ? 'input-error' : '' ?>"
                    required
                >

                <?php if (isset($errors['password'])): ?>
                    <p class="field-error">
                        <?= $errors['password'] == "required"
                            ? "Password is required."
                            : "Password must be at least 8 characters." ?>
                    </p>
                <?php endif; ?>


                <!-- CONFIRM PASSWORD -->
                <label for="confirm_password">Confirm Password:</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    class="<?= isset($errors['confirm_password']) ? 'input-error' : '' ?>"
                    required>

                <?php if (isset($errors['confirm_password'])): ?>
                    <p class="field-error">
                        <?= $errors['confirm_password'] == "required"
                            ? "Please confirm your password."
                            : "Passwords do not match." ?>
                    </p>
                <?php endif; ?>

                <!-- BUTTONS -->
                <div class="btn-section">
                    <button type="reset" class="reset-btn">Clear All</button>
                    <button type="submit" class="next-btn">Submit</button>
                </div>
            </form>

            </main>
        </div>

    </body>
</html>