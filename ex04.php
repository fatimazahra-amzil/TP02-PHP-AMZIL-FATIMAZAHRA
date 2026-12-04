<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercice 4</title>
</head>
<body>
    <h1>Exercice 4</h1>

    <?php
    $entier = 42;
    $texte = "42";
    $decimal = 15.8;
    $vrai = true;
    $faux = false;
    $vide = null;
    ?>

    <h2>Types et valeurs</h2>
    <pre>
<?php
var_dump($entier);
var_dump($texte);
var_dump($decimal);
var_dump($vrai);
var_dump($faux);
var_dump($vide);
?>
    </pre>

    <h2>Conversions</h2>
    <?php
    $entierDepuisTexte = (int) $texte;
    $entierDepuisDecimal = (int) $decimal;
    $texteDepuisEntier = (string) $entier;

    echo "<p>\"42\" en entier : " . $entierDepuisTexte . " (" . gettype($entierDepuisTexte) . ")</p>";
    echo "<p>15.8 en entier : " . $entierDepuisDecimal . " (" . gettype($entierDepuisDecimal) . ")</p>";
    echo "<p>42 en chaîne : " . $texteDepuisEntier . " (" . gettype($texteDepuisEntier) . ")</p>";

    echo "<p>true avec echo : " . $vrai . "</p>";
    echo "<p>false avec echo : " . $faux . "</p>";

    echo "<p>true avec var_dump : ";
    var_dump($vrai);
    echo "</p>";

    echo "<p>false avec var_dump : ";
    var_dump($faux);
    echo "</p>";

    $booleenZero = (bool) 0;
    $booleenTexteZero = (bool) "0";
    $booleenTexte = (bool) "PHP";
    $booleenTableau = (bool) [];
    ?>

    <h2>Conversions en booléen</h2>
    <pre>
<?php
var_dump($booleenZero);
var_dump($booleenTexteZero);
var_dump($booleenTexte);
var_dump($booleenTableau);
?>
    </pre>
</body>
</html>
