<?php
@include 'config.php';

session_start();
$redirect_url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';

// Destroy session
session_unset();
session_destroy();

// Redirect to the last visited page or homepage
header("Location: $redirect_url");
exit();
?>
