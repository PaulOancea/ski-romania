<?php
session_start();
<link rel="stylesheet" href="style.css">
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bine ai venit</title>
</head>
<body>
    <h2>Bine ai venit, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
    <a href="logout.php">Logout</a>
</body>
</html>
