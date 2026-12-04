<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercice 7</title>
</head>
<body>
    <h1>Exercice 7</h1>

    <h2>Table de multiplication</h2>
    <?php
    $nombre = 7;

    for ($compteur = 1; $compteur <= 10; $compteur++) {
        echo "<p>" . $nombre . " × " . $compteur . " = " . ($nombre * $compteur) . "</p>";
    }
    ?>

    <h2>Pyramide</h2>
    <pre>
<?php
for ($ligne = 1; $ligne <= 6; $ligne++) {
    for ($etoile = 1; $etoile <= $ligne; $etoile++) {
        echo "*";
    }
    echo "\n";
}
?>
    </pre>
</body>
</html>
