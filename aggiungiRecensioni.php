<?php
include 'db.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_POST['utente_id'];
    $content_id = $_POST['contenuto_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $sql = "INSERT INTO recensioni (utente_id, contenuto_id, rating, comment)
            VALUES (:utente_id, :contenuto_id, :rating, :comment)";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':utente_id', $user_id);
    $stmt->bindParam(':contenuto_id', $content_id);
    $stmt->bindParam(':rating', $rating);
    $stmt->bindParam(':comment', $comment);

    if ($stmt->execute()) {
        $msg = " Recensione salvata";
    } else {
        $msg =  "Errore";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recensione</title>
</head>
<body>

<h2>Scrivi Recensione</h2>

<p><?php echo $msg; ?></p>

<form method="POST">
    <input type="number" name="utente_id" placeholder="ID Utente" required>
    <br><br>

    <input type="number" name="contenuto_id" placeholder="ID Contenuto" required>
    <br><br>

    <input type="number" name="rating" min="1" max="5" required>
    <br><br>

    <textarea name="comment" placeholder="Commento"></textarea>
    <br><br>

    <button type="submit">Invia</button>
</form>

</body>
</html>