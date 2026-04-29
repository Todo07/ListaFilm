<?php
$host = "localhost";
$dbname = "ListaFilm";
$user = "root";
$pass = "mysql";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Errore connessione: " . $e->getMessage());
}
?>