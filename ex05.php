<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercice 5</title>
</head>
<body>
    <h1>Exercice 5</h1>

    <?php
    $moyenne = -1;

    echo "<p>" . $moyenne . " : ";
    if ($moyenne < 0 || $moyenne > 20) {
        echo "Note invalide";
    }
    echo "</p>";

    $moyenne = 9;

    echo "<p>" . $moyenne . " : ";
    if ($moyenne < 0 || $moyenne > 20) {
        echo "Note invalide";
    } elseif ($moyenne < 10) {
        echo "Non validé";
    } elseif ($moyenne < 12) {
        echo "Passable";
    } elseif ($moyenne < 14) {
        echo "Assez bien";
    } elseif ($moyenne < 16) {
        echo "Bien";
    } else {
        echo "Très bien";
    }
    echo "</p>";

    $moyenne = 10;

    echo "<p>" . $moyenne . " : ";
    if ($moyenne < 0 || $moyenne > 20) {
        echo "Note invalide";
    } elseif ($moyenne < 10) {
        echo "Non validé";
    } elseif ($moyenne < 12) {
        echo "Passable";
    } elseif ($moyenne < 14) {
        echo "Assez bien";
    } elseif ($moyenne < 16) {
        echo "Bien";
    } else {
        echo "Très bien";
    }
    echo "</p>";

    $moyenne = 12;

    echo "<p>" . $moyenne . " : ";
    if ($moyenne < 0 || $moyenne > 20) {
        echo "Note invalide";
    } elseif ($moyenne < 10) {
        echo "Non validé";
    } elseif ($moyenne < 12) {
        echo "Passable";
    } elseif ($moyenne < 14) {
        echo "Assez bien";
    } elseif ($moyenne < 16) {
        echo "Bien";
    } else {
        echo "Très bien";
    }
    echo "</p>";

    $moyenne = 14;

    echo "<p>" . $moyenne . " : ";
    if ($moyenne < 0 || $moyenne > 20) {
        echo "Note invalide";
    } elseif ($moyenne < 10) {
        echo "Non validé";
    } elseif ($moyenne < 12) {
        echo "Passable";
    } elseif ($moyenne < 14) {
        echo "Assez bien";
    } elseif ($moyenne < 16) {
        echo "Bien";
    } else {
        echo "Très bien";
    }
    echo "</p>";

    $moyenne = 16;

    echo "<p>" . $moyenne . " : ";
    if ($moyenne < 0 || $moyenne > 20) {
        echo "Note invalide";
    } elseif ($moyenne < 10) {
        echo "Non validé";
    } elseif ($moyenne < 12) {
        echo "Passable";
    } elseif ($moyenne < 14) {
        echo "Assez bien";
    } elseif ($moyenne < 16) {
        echo "Bien";
    } else {
        echo "Très bien";
    }
    echo "</p>";

    $moyenne = 21;

    echo "<p>" . $moyenne . " : ";
    if ($moyenne < 0 || $moyenne > 20) {
        echo "Note invalide";
    }
    echo "</p>";
    ?>
</body>
</html>
