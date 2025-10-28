<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "portfolio";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Échec connexion: " . $conn->connect_error);
}
echo "Connexion réussie!<br>";

// Vérifier les tables
$result = $conn->query("SHOW TABLES");
echo "Tables dans la base 'portfolio':<br>";
while ($row = $result->fetch_array()) {
    echo "- " . $row[0] . "<br>";
}

$conn->close();
?>