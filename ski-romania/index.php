<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Domenii schiabile din România</title>
    <link rel="stylesheet" href="style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
<footer style="background-color: #f0f0f0; padding: 20px; text-align: center;">
  <ul style="list-style: none; padding: 0; margin: 10px 0;">
    <li><a href="https://scanstart.ro/" target="_blank">scanstart.ro</a></li>
    <li><a href="http://csac.ulbsibiu.ro/" target="_blank">csac.ro</a></li>
    <li><a href="https://www.instagram.com/cie.engineering_ulbs/?hl=en" target="_blank">Cie Instagram</a></li>
  </ul>
</footer>
<div class="container">
    <nav class="navbar">
        <a href="index.php">Acasă</a>
        <?php if (isset($_SESSION["username"])): ?>
        <a href="add_ski_area.php">Adaugă pârtie</a>
            <a href="logout.php">Logout (<?= $_SESSION["username"] ?>)</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>

    <h1>Domenii schiabile din România</h1>
<img src="img/images.png" alt="Harta României" onclick="selectRegionFromClick(event)" width="1000">
    <p>Selectează o regiune istorică:</p>
    <button class="btn" onclick="selectRegion('Transilvania')">Transilvania</button>
    <button class="btn" onclick="selectRegion('Moldova')">Moldova</button>
    <button class="btn" onclick="selectRegion('Muntenia')">Muntenia</button>
    <button class="btn" onclick="selectRegion('Oltenia')">Oltenia</button>
    <button class="btn" onclick="selectRegion('Dobrogea')">Dobrogea</button>
    <button class="btn" onclick="selectRegion('Banat')">Banat</button>
    <button class="btn" onclick="selectRegion('Crisana')">Crisana</button>
    <button class="btn" onclick="selectRegion('Bucovina')">Bucovina</button>
    <button class="btn" onclick="selectRegion('Maramures')">Maramures</button>

    <div id="judete"></div>
</div>
</body>
</html>
