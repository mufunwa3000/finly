<?php
include "dbConnection.php";

// 1. Only run when the form was submitted
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: signup.php");
    exit;
}

// 2. Get the form values
$first_name       = trim($_POST["first_name"]);
$last_name        = trim($_POST["last_name"]);
$email            = strtolower(trim($_POST["email"]));
$password         = $_POST["password"];
$confirm_password = $_POST["confirm_password"];

// 3. Check the va

// 3. Validate all the form values
$errors = [];

// FIRST NAME
if ($first_name == "") {
    $errors["first_name"] = "required";
} elseif (!preg_match("/^[a-zA-Z]+$/", $first_name)) {
    $errors["first_name"] = "letters";
}

// SURNAME
if ($last_name == "") {
    $errors["last_name"] = "required";
} elseif (!preg_match("/^[a-zA-Z]+$/", $last_name)) {
    $errors["last_name"] = "letters";
}

// EMAIL
if ($email == "") {
    $errors["email"] = "required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "invalid";
}

// PASSWORD
if ($password == "") {
    $errors["password"] = "required";
} elseif (strlen($password) < 8) {
    $errors["password"] = "short";
}

// CONFIRM PASSWORD
if ($confirm_password == "") {
    $errors["confirm_password"] = "required";
} elseif ($password != $confirm_password) {
    $errors["confirm_password"] = "mismatch";
}

// CHECK IF EMAIL ALREADY EXISTS
if (!isset($errors["email"])) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $errors["email"] = "exists";
    }

    $stmt->close();
}

// IF THERE ARE ERRORS, REDIRECT BACK TO SIGNUP
if (!empty($errors)) {
    header("Location: signup.php?" . http_build_query(["errors" => $errors]));
    exit;
}

// 5. Hash the password and save the user
$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (firstname, surname, email, password_hash) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $first_name, $last_name, $email, $password_hash);
$stmt->execute();
$stmt->close();

// 6. Redirect to the sign in page
header("Location: signin.php");
exit;
$conn->close();