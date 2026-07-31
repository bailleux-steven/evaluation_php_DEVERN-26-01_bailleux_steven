<?php
// ------------------------------------------------ //
//Création de la fonction "is_editor_exists"
// ------------------------------------------------ //

function is_editor_exists(string $editor): bool {
    try {
        //1 écrire la requête
        $sql = "SELECT e.id FROM editor AS e WHERE e.editor_name = ?";
        //2 se connecter à la BDD
        $bdd = connect_bdd();
        //3 préparer la requête
        $request = $bdd->prepare($sql);
        //4 assigner le paramètre
        $request->bindValue(1, $editor, PDO::PARAM_STR);
        //5 exécuter la requête 
        $request->execute();
        $data = $request->fetch(PDO::FETCH_ASSOC);  
        //6 récupérer la réponse  
        if(!$data)  return false;
    } catch(Exception $e)  {
        echo $e->getMessage();
    }
    return true;
}
// ------------------------------------------------ //
//Création de la fonction "get_all_editors"
// ------------------------------------------------ //

function get_all_editors(): array {
    try {
        //1 Ecrire la requête
        $sql = "SELECT e.id, e.editor_name FROM editor AS e";
        //2 Se connecter à la BDD
        $bdd = connect_bdd();
        //3 Préparer la requête
        $request = $bdd->prepare($sql);
        //4 Exécuter la requête
        $request->execute();
        //5 Récupérer la réponse de la BDD
        $editors = $request->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        echo $e->getMessage();
    }
    return $editors ?? [];
}

// ------------------------------------------------ //
//Création de la fonction "add_editor"
// ------------------------------------------------ //

function add_editor(): string
{
    //test si le formulaire est soumis
    if (isset($_POST["submit"])) {
        //Test si le champ est rempli
        if (!empty($_POST["nom"])) {
            //nettoyer les données
            $lastname = sanitize($_POST["nom"]);
            //Ecrire la requête SQL
            $sql = "INSERT INTO editor(editor_name) VALUE(?)";
            try {
                //1 se connecter à la BDD
                $bdd = connect_bdd();
                //2 Préparer la requête
                $request = $bdd->prepare($sql);
                //3 Assigner les valeurs
                $request->bindValue(1, $lastname, PDO::PARAM_STR);
                //4 Exécuter la requête
                $request->execute();
                //Message
                return  "L'éditeur : " .$lastname ." a été ajouté en BDD";
            } catch (Exception $e) {
                echo $e->getMessage();
                return "Erreur enregistrement";
            }
        } return "Veuillez remplir le champ du formulaire";
    }
    return "";      
}
?>