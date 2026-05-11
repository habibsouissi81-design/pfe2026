<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "helios_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connexion réussie";
?>