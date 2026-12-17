
<?php
session_start();

// Remove all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to logout confirmation page
header("Location: loggedout.php");
exit;
?>
