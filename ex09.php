<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercice 9</title>
</head>
<body>
    <h1>Exercice 9</h1>

    <?php
    $notes = [
        "Amine" => 12,
        "Sara" => 16,
        "Youssef" => 8,
        "Lina" => 14,
        "Adam" => 10
    ];

    $somme = 0;
    $nombreValides = 0;
    $meilleureNote = 0;
    $meilleurEtudiant = "";

    foreach ($notes as $nomEtudiant => $note) {
        $somme += $note;

        if ($note >= 10) {
            $nombreValides++;
        }

        if ($note > $meilleureNote) {
            $meilleureNote = $note;
            $meilleurEtudiant = $nomEtudiant;
        }
    }

    $moyenne = $somme / count($notes);
    ?>

    <table border="1">
        <tr>
            <th>Étudiant</th>
            <th>Note</th>
            <th>Résultat</th>
        </tr>

        <?php
        foreach ($notes as $nomEtudiant => $note) {
            echo "<tr>";
            echo "<td>" . $nomEtudiant . "</td>";
            echo "<td>" . $note . "</td>";

            if ($note >= 10) {
                echo "<td>Validé</td>";
            } else {
                echo "<td>Non validé</td>";
            }

            echo "</tr>";
        }
        ?>
    </table>

    <p>Somme des notes : <?= $somme ?></p>
    <p>Moyenne de la classe : <?= $moyenne ?></p>
    <p>Nombre d'étudiants ayant validé : <?= $nombreValides ?></p>
    <p>Meilleure note : <?= $meilleureNote ?>, obtenue par <?= $meilleurEtudiant ?></p>
</body>
</html>
