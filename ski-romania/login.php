<?php
session_start();
require "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$username]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["username"] = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Date de autentificare incorecte.";
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <nav class="navbar">
        <a href="index.php">Acasă</a>
    </nav>

    <h2>Autentificare</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="post" class="form-auth">
        <label>Utilizator:</label>
        <input type="text" name="username" required>
        <label>Parolă:</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p>Nu ai cont? <a href="register.php">Înregistrează-te aici</a>.</p>
</div>
</body>
</html>
