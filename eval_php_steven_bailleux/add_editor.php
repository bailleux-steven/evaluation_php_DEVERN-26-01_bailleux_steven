
<!-- Import des fichiers "navbar.php" et "model/editor.php" -->
<?php

include 'navbar.php';
include 'model/editor.php';
?>

<!-- Création du formulaire -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add_editor</title>
</head>
<body>
    <h1>Ajouter un éditeur</h1>
    <form action="" method="post">
        <label for="nom">Saisir le nom de l'éditeur : </label>
        <input type="text" name="nom">
        <input type="submit" value="Envoyer" name="submit">
        <p><?= $message ?? "" ?></p>
    </form>
</body>
</html>
