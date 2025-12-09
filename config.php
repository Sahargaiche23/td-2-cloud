<?php
// Configuration générale du site
$servername = "localhost";
$username = "bloguser";
$password = "blogpassword";
$dbname = "blogdb";

// Connexion à la base de données
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}
?>
