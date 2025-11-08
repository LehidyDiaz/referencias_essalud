<?php
require_once __DIR__ . '/../../../config/config.php';
$host = HOST;
$user = USER;
$password = PASS;
$db = DB;

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
