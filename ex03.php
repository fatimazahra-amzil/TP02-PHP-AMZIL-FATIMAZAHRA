<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercice 3</title>
</head>
<body>
    <h1>Exercice 3</h1>

    <?php
    define("TAUX_TVA", 20);
    define("DEVISE", "MAD");

    $prixUnitaireHT = 60;
    $quantite = 3;

    $totalHT = $prixUnitaireHT * $quantite;
    $montantTVA = $totalHT * TAUX_TVA / 100;
    $totalTTC = $totalHT + $montantTVA;

    $totalTTC += 15;
    ?>

    <p>Prix unitaire HT : <?= $prixUnitaireHT ?> <?= DEVISE ?></p>
    <p>Quantité : <?= $quantite ?></p>
    <p>Total HT : <?= $totalHT ?> <?= DEVISE ?></p>
    <p>TVA (<?= TAUX_TVA ?> %) : <?= $montantTVA ?> <?= DEVISE ?></p>
    <p>Total TTC : <?= $totalHT + $montantTVA ?> <?= DEVISE ?></p>
    <p>Frais de livraison : 15 <?= DEVISE ?></p>
    <p>Montant final : <?= $totalTTC ?> <?= DEVISE ?></p>

    <?php
    if (defined("TAUX_TVA")) {
        echo "<p>La constante TAUX_TVA existe.</p>";
    }
    ?>
</body>
</html>
