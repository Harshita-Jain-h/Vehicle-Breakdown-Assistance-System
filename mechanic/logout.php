<?php

session_start();

// Clear all session data
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to mechanic login page
header("Location: login.php");
exit();

?>