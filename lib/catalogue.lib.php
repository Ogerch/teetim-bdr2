<?php

/**** 
 * 
 * */;


/**
 * Obtient le tableau des themes
 * @param PDO $cnx Objet de connexion
 * @return object[] Tableau des thèmes (chaque theme est un objet PHP ayant les props id et nom)
 *  
 */
function obtenirThemes($cnx)
{
    $cnx = connexion();
    return lire($cnx, "SELECT * FROM theme");
}

function obtenirProduits($cnx, $filtre, $tri)
{
    // On filtre uniquement si $filtre est un entier
    $clauseWhere = is_int($filtre != 'tous') ? "WHERE thm_id = ?" : "";

    // Liste des tris autorisés (whitelist)
    $trisAcceptables = [
        'prix DESC',
        'prix ASC',
        'nom DESC',
        'nom ASC',
        'ventes DESC',
        'dac DESC'
    ];

    // On vérifie que le tri est autorisé
    $tri = in_array($tri, $trisAcceptables, true) ? $tri : 'RAND()';

    // Paramètres de la requête
    $param = is_int($filtre != 'tous') ? [$filtre] : [];

    // Exécution de la requête
    return lire(
        $cnx,
        "SELECT * FROM produit $clauseWhere ORDER BY $tri",
        $param
    );
}
