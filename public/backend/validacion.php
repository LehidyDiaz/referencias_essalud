
<?php
// require_once "../../config/config.php";
require_once __DIR__ . "/../../config/config.php";
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}


if (!isset($_SESSION["usuario"])) {
    header("Location: ". URL_SITE ."public/login.php");
    exit();
}
?>
