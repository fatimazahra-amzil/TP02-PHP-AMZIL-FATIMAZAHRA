<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercice 2</title>
</head>
<body>
    <h1>Exercice 2</h1>

    <?php
    $nom = "Amzil";
    $prenom = "Fatima Zahra";
    $age = 18;
    $formation = "Informatique";

    $presentation = "Je m'appelle " . $prenom . " " . $nom . ".";
    $presentation .= " J'ai " . $age . " ans.";
    $presentation .= " J'étudie la formation " . $formation . ".";
    $presentation .= " J'apprends PHP";

    echo "<p>" . $presentation . ".</p>";

    $note = 12;
    $Note = 16;

    echo "<p>note = " . $note . "</p>";
    echo "<p>Note = " . $Note . "</p>";
    ?>
</body>
</html>
