<!-- Import des fichiers "navbar.php", "category.php", "editor.php" et "book.php" -->
<?php
include 'navbar.php';
include 'model/category.php';
include 'model/editor.php';
include 'model/book.php';
?>


<!-- Récupération des livres -->
<?php
$books = get_all_books();
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des livres</title>
</head>
<body>
    <main>
        <?php foreach ($books as $book) : ?>
            <article>
            <p id="<?= $book["id"] ?>"><?= $book["title"] ." " .$book["summary"] ." " .$book["author"] ." " .$book["publish_at"] ." " .$book["category_id"] ." " .$book["editor_id"] ?></p>
            </article>
        <?php endforeach ?>
    </main>
</body>
</html>