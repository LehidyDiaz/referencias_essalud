<?php
session_start(); 
include_once "controllers/index.php";

$index = new Index();
$index->Index();
