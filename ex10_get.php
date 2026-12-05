<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Traitement GET</title>
</head>
<body>
    <h1>Résultat du formulaire GET</h1>

    <?php
    if (!isset($_GET['nom']) || !isset($_GET['prenom']) || !isset($_GET['groupe'])) {
        echo "<p>Aucune donnée n'a été envoyée. Veuillez remplir le formulaire.</p>";
    } else {
        $nom = trim($_GET['nom']);
        $prenom = trim($_GET['prenom']);
        $groupe = trim($_GET['groupe']);

        if ($nom == "" || $prenom == "" || $groupe == "") {
            echo "<p>Veuillez remplir tous les champs.</p>";
        } else {
            $nom = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
            $prenom = htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8');
            $groupe = htmlspecialchars($groupe, ENT_QUOTES, 'UTF-8');

            echo "<p>Bienvenue " . $prenom . " " . $nom . " du groupe " . $groupe . ".</p>";
        }
    }
    ?>

    <p><a href="ex10_get.html">Retour au formulaire GET</a></p>
</body>
</html>
