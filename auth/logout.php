<?php
session_start(); // start the session

// Destroy all session ata
session_destroy();

// Redirect to the login page
header("Location: login.php"); // change to yor login page URL
exit();
?>