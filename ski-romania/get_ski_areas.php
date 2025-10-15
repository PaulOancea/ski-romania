<?php
require 'config.php';

if (!isset($_GET['judet'])) {
    http_response_code(400);
    echo json_encode(["error" => "Lipseste parametrul judet"]);
    exit;
}

$judet = $_GET['judet'];

$stmt = $conn->prepare("SELECT * FROM ski_areas WHERE judet = ?");
$stmt->execute([$judet]);

$pârtii = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($pârtii);
?>
