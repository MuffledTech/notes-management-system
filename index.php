<?php
// index.php
session_start();
require_once 'includes/auth.php';

// If logged in, auth.php redirectIfLoggedIn will send to correct dashboard
redirectIfLoggedIn();

// Otherwise, go to login
header("Location: login.php");
exit();
?>
