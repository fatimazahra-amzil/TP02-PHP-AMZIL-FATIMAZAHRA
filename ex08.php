<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercice 8</title>
</head>
<body>
    <h1>Exercice 8</h1>

    <h2>Nombres pairs de 0 à 20</h2>
    <?php
    $nombre = 0;

    while ($nombre <= 20) {
        if ($nombre == 10) {
            echo "<strong>10</strong> ";
        } else {
            echo $nombre . " ";
        }

        $nombre += 2;
    }
    ?>

    <h2>Comparaison while et do-while</h2>
    <?php
    $compteur = 5;
    $executionsWhile = 0;

    while ($compteur < 5) {
        $executionsWhile++;
        $compteur++;
    }

    $compteur = 5;
    $executionsDoWhile = 0;

    do {
        $executionsDoWhile++;
        $compteur++;
    } while ($compteur < 5);

    echo "<p>while : " . $executionsWhile . " exécution</p>";
    echo "<p>do-while : " . $executionsDoWhile . " exécution</p>";
    ?>

    <h2>Continue et break</h2>
    <?php
    for ($compteur = 1; $compteur <= 20; $compteur++) {
        if ($compteur % 3 == 0) {
            continue;
        }

        if ($compteur >= 16) {
            break;
        }

        echo $compteur . " ";
    }
    ?>
</body>
</html>
