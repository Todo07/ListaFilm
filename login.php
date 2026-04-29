<?php
include 'db.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM utenti WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $msg = "Login OK - ID: " . $user['id'];
    } else {
        $msg = "Credenziali errate";
    }
}
?>

<!DOCTYPE html>
<html">
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<p><?php echo $msg; ?></p>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit">Accedi</button>
</form>

</body>
</html>