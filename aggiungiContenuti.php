<?php
include 'db.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['titolo'];
    $genre = $_POST['genere'];
    $description = $_POST['descrizione'];

    $sql = "INSERT INTO contenuti (titolo, genere, descrizione)
            VALUES (:titolo, :genere, :descrizione)";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':titolo', $title);
    $stmt->bindParam(':genere', $genre);
    $stmt->bindParam(':descrizione', $description);

    if ($stmt->execute()) {
        $msg = "Contenuto aggiunto";
    } else {
        $msg = "Errore";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aggiungi Contenuto</title>
</head>
<body>

<h2>Aggiungi Film/Serie</h2>

<p><?php echo $msg; ?></p>

<form method="POST">
    <input type="text" name="titolo" placeholder="Titolo" required>
    <br><br>

    <input type="text" name="genre" placeholder="Genere" required>
    <br><br>

    <textarea name="descrizione" placeholder="Descrizione"></textarea>
    <br><br>

    <button type="submit">Aggiungi</button>
</form>

</body>
</html>