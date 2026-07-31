<?php

// ------------------------------------------------ //
//Création de la fonction "connect_bdd"
// ------------------------------------------------ //

function connect_bdd() : PDO {
       return new PDO(
        'mysql:host=' . BDD_HOST . ';dbname=' . BDD_NAME,
        BDD_USERNAME,
        BDD_PASSWORD,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}

// ------------------------------------------------ //
//Création de la fonction "sanitize"
// ------------------------------------------------ //

function sanitize(string $str) : string {
    return htmlentities(
        htmlspecialchars(
            strip_tags(
                trim($str)
            )
        )
    );
}