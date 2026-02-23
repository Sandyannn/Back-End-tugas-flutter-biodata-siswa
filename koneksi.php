<?php
header("Access-Control-Allow-Origin: *");

$host = "localhost";
$db_name = "biodata";
$username = "root";
$password = "";

$pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); 
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

?>