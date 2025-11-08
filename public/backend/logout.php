<?php
require_once __DIR__ . '/../../config/config.php';
session_start(); // Start the session

session_unset(); // Unset all of the session variables
session_destroy(); // Destroy the session
var_dump(URL_SITE);
header("Location: ". URL_SITE. "index.php");
exit();
?>
