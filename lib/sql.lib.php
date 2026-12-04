<?php 
// Constante qui dépendent de chaque projet et qui doivent être secrète
// DONC : il faut les placer en dehors du chemin du site Web
// Il faut apprendre
const HOTE = "db";
const UTIL = "teetim";
const MDP = "teetim";
const BD = "teetim";



/**
 * Obtient un objet qui refere a une connexion au serveur de BD.
 * @return PDO Objet de connexion PDO.
 */
function connexion() 
{
    $dsn = "mysql:host=".HOTE.";dbname=".BD.";charset=utf8mb4";
    return new PDO($dsn, UTIL, MDP, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
    ]);
}


function requete($cnx, $req, $param=[]) 
{
    $stmt = $cnx->prepare($req);
    if($stmt === false){
        return false;
    }
    return $stmt->execute($param) ? $stmt : false;

    $res = $stmt->execute($param);
    // if($res)
    //     {
    //         return $stmt;
    //     } else {
    //         return false;
    //     }
} 

function creer($cnx, $req, $param=[]) 
{
    $res = requete($cnx, $req, $param);
    if($res === false) {
        return false;
    }
    return $cnx->lastInsertId();
} 
/**
 * Soumet une requete parametree au server DB.
 * @param PDO $cnx Objet de connexion
 * @param string $req Chaine contenant une commande SQL de type SELECT.
 * @param array $param tableau contenant les valeurs de remplacement dans la requete par defaut ce tableau est vide
 * 
 * @return object[] Un tableau contenant le jeu d'enrigstrements correspondant à la requete de lecture SELECT. Tableau vide si la requete échoue, un tableau vide est returne.
 *  */
function lire($cnx, $req, $param=[]) 
{
    $res = requete($cnx, $req, $param);
    if($res===false)
        {
            return[];
        }
        return $res->fetchAll();
} 

function modifier() 
{

} 

function supprimer() 
{

} 
?>