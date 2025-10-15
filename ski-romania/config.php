<?php
$host = 'sql103.infinityfree.com';
$dbname = 'if0_39169140_skiromania';
$username = 'if0_39169140';
$password = 'LMI16WtgBh'; 

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Conexiunea a eșuat: " . $e->getMessage());
}
?>