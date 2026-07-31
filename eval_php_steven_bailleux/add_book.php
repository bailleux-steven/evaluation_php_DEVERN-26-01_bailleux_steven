<!-- Import des fichiers "navbar.php", "category.php", "editor.php" et "book.php" -->
<?php

include 'navbar.php';
include 'model/book.php';
?>

<!-- Création du formulaire -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> add_book</title>
</head>
<body>
    <h1>Ajouter un livre</h1>
    <form action="" method="post">
        <label for="title">Saisir le nom du livre : </label>
        <input type="text" name="title">
        <label for="summary">Saisir le résumé : </label>
        <input type="text" name="summary">
        <label for="author">Saisir l'auteur : </label>
        <input type="text" name="author">
        <label for="publish_at">Saisir la date de publication </label>
        <input type="text" name="publish_at">
        <select name="category_id">
                <?php foreach ($categories as $category) : ?>
                        <option value="<?= $category["id"] ?>"><?= $category["category_name"] ?></option>
                <?php endforeach ?>
        </select>
        <select name="editor_id">
                <?php foreach ($editors as $editor) : ?>
                        <option value="<?= $editor["id"] ?>"><?= $editor["category_name"] ?></option>
                <?php endforeach ?>
        </select>
        <input type="submit" value="Envoyer" name="submit">
        <p><?= $message ?? "" ?></p>
    </form>
</body>
</html>
