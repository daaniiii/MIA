<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "mia_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}
?>
