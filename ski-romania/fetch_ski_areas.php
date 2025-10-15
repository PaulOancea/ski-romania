<?php
require "config.php";

if (isset($_GET["judet"])) {
    $judet = $_GET["judet"];

    $stmt = $conn->prepare("SELECT * FROM ski_areas WHERE judet = ?");
    $stmt->execute([$judet]);
    $pirtie = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($pirtie) {
        echo "<h3>Domenii schiabile în județul $judet:</h3>";
        echo "<ul>";
        foreach ($pirtie as $row) {
            echo "<li><strong>" . htmlspecialchars($row["nume"]) . "</strong>";
            echo " - " . htmlspecialchars($row["lungime_pirtie_km"]) . " km";
            echo " - " . htmlspecialchars($row["dificultate"]);

            // Afișează linkul doar dacă există
            if (!empty($row["link"])) {
                $safe_link = htmlspecialchars($row["link"]);
                echo " - <a href='$safe_link' target='_blank' rel='noopener noreferrer'>Site oficial</a>";
            }

            echo "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Nu s-au găsit pârtii pentru județul selectat.</p>";
    }
} else {
    echo "<p>Județul nu a fost specificat.</p>";
}
?>
