<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Traitement POST</title>
</head>
<body>
    <h1>Résultat du formulaire POST</h1>

    <?php
    if (!isset($_POST['nom']) || !isset($_POST['prenom']) || !isset($_POST['groupe'])) {
        echo "<p>Aucune donnée n'a été envoyée. Veuillez remplir le formulaire.</p>";
    } else {
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $groupe = trim($_POST['groupe']);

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

    <p><a href="ex10_post.html">Retour au formulaire POST</a></p>
</body>
</html>
