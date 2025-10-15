<?php
session_start();
require 'config.php';

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nume = $_POST["nume"];
    $judet = $_POST["judet"];
    $lungime = $_POST["lungime"];
    $altitudine = $_POST["altitudine"];
    $dificultate = $_POST["dificultate"];
    $link = $_POST["link"];

    $stmt = $conn->prepare("INSERT INTO ski_areas (nume, judet, lungime_pirtie_km, altitudine, dificultate, link) VALUES (?, ?, ?, ?, ?, ?)");

    try {
        $stmt->execute([$nume, $judet, $lungime, $altitudine, $dificultate, $link]);
        $success = "Pârtia a fost adăugată cu succes!";
    } catch (PDOException $e) {
        $error = "Eroare la adăugare: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Adaugă pârtie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <nav class="navbar">
        <a href="index.php">Acasă</a>
        <a href="logout.php">Logout (<?= $_SESSION["username"] ?>)</a>
    </nav>

    <h2>Adaugă o pârtie de schi</h2>

    <?php if (isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post" class="form-auth">
        <label>Nume pârtie:</label>
        <input type="text" name="nume" required>

        <label>Județ:</label>
        <input type="text" name="judet" required>

        <label>Lungime pârtie (km):</label>
        <input type="number" step="0.1" name="lungime" required>

        <label>Altitudine (m):</label>
        <input type="number" name="altitudine" required>

        <label>Dificultate:</label>
        <select name="dificultate" required>
            <option value="Ușoară">Ușoară</option>
            <option value="Medie">Medie</option>
            <option value="Greu">Greu</option>
        </select>

        <label>Link oficial:</label>
        <input type="url" name="link">

        <button type="submit" class="btn">Adaugă pârtia</button>
    </form>
</div>
</body>
</html>
