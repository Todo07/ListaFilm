<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = ($_POST['password']);;

    $sql = "INSERT INTO utenti (email, password) VALUES (:email, :password)";
    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);

    if ($stmt->execute()) {
        $msg = "Registrazione completata";
    } else {
        $msg = "Errore";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrazione</title>
</head>
<body>

<h2> Registrazione</h2>

<?php if (isset($msg)) echo "<p>$msg</p>"; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit">Registrati</button>
</form>

</body>
</html>