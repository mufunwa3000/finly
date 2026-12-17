
<?php
include "dbConnection.php";
session_start();

// 1. Only run when the form is submitted
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: signin.php");
    exit;
}

// 2. Get the form values
$email = strtolower(trim($_POST["email"]));
$password = $_POST["password"];

// 3. Retrieve the user from the database
$sql = "SELECT id, email, password_hash FROM users WHERE email = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

// 4. Check if the user exists
if ($result->num_rows == 0) {
    header("Location: signup.php?error=notfound");
    exit;
}

// 5. Retrieve the user's database information
$row = $result->fetch_assoc();

$emaildb = $row["email"];
$passworddb = $row["password_hash"];

// 6. Verify the entered password against the hashed password
if (password_verify($password, $passworddb)) {

    // Password is correct: create a login session
    $_SESSION["user_id"] = $row["id"];
    $_SESSION["email"] = $emaildb;

    // Redirect to homepage
    header("Location: overview.html");
    exit;

} else {

    // Password is incorrect
    header("Location: signin.php?error=invaliddetails");
    exit;
}

$stmt->close();
$conn->close();
?>
