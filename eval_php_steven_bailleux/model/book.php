<?php

// ------------------------------------------------ //
//Création de la fonction "get_all_books"
// ------------------------------------------------ //

function get_all_books(): array {
    try {
        //1 Ecrire la requête
        $sql = "SELECT b.id, b.title, b.summary, b.author, b.publish_at, c.category_name, e.editor_name FROM book AS b
        JOIN category as c ON (c.id = b.category_id )
        JOIN editor as e ON (e.id = b.editor_id )";
        //2 Se connecter à la BDD
        $bdd = connect_bdd();
        //3 Préparer la requête
        $request = $bdd->prepare($sql);
        //4 Exécuter la requête
        $request->execute();
        //5 Récupérer la réponse de la BDD
        $categories = $request->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        echo $e->getMessage();
    }
    return $categories ?? [];
}


// ------------------------------------------------ //
//Création de la fonction "add_book"
// ------------------------------------------------ //

function add_book(): string
{
    //test si le formulaire est soumis
    if (isset($_POST["submit"])) {
        //Test si les champs sont remplis
        if 
        (!empty($_POST["title"]) && 
        !empty($_POST["summary"]) && 
        !empty($_POST["author"]) && 
        !empty($_POST["publish_at"])) {
            //nettoyer les données
            $livre = sanitize($_POST["title"]);
            $resume = sanitize($_POST["summary"]);
            $auteur = sanitize($_POST["author"]);
            $date_publication = sanitize($_POST["publish_at"]);
            //Ecrire la requête SQL
            $sql = "INSERT INTO book(title, summary, author, publish_at ) VALUE(?,?,?,?)";
            try {
                //1 se connecter à la BDD
                $bdd = connect_bdd();
                //2 Préparer la requête
                $request = $bdd->prepare($sql);
                //3 Assigner les valeurs
                $request->bindValue(1, $livre, PDO::PARAM_STR);
                $request->bindValue(2, $resume, PDO::PARAM_STR);
                $request->bindValue(3, $auteur, PDO::PARAM_STR);
                $request->bindValue(4, $date_publication, PDO::PARAM_STR);
                //4 Exécuter la requête
                $request->execute();
                //Message
                return  "Le livre : " .$livre ." a été ajouté en BDD";
            } catch (Exception $e) {
                echo $e->getMessage();
                return "Erreur enregistrement";
            }
        } return "Veuillez remplir les champs du formulaire";
    }
    return "";      
}
?>