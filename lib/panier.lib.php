<?php

function validerPanierSession($cnx) {
    if(!isset($_SESSION['idPanier'])) {
        $idPanier = 0;
        if(isset($_COOKIE['teetim-panier'])) {
            // Valider que la valeur de ce cookie correspond bien à un code
            // de panier qui se trouve dans la BD (table panier)
            $numeroPanier = $_COOKIE['teetim-panier'];
            $idPanier = obtenirIdPanier($cnx, $numeroPanier);
        }
        if($idPanier===0) {
            $numeroPanier = uniqid("teetim", true);
            // Le sauvegarder en cookie
            setcookie("teetim-panier", $numeroPanier, time() + 365*24*3600);
            // Et sur la BD (insérer un enregistrement)
            creer($cnx, "INSERT INTO panier VALUES (NULL, ?, NOW())", [$numeroPanier]);
        }

        $_SESSION['idPanier'] = $idPanier;
    }
    return $_SESSION['idPanier'];
}

function obtenirIdPanier($cnx, $code) {
    $res = lire($cnx, "SELECT id FROM panier WHERE code = ?", [$code]);
    if(count($res) > 0) {
        return $res[0]->id;
    }
    return 0;
}

    
function ajouterArticle($cnx, $idPanier, $idProduit) {
    return creer($cnx, "INSERT INTO panier_article VALUES (NULL, ?, 1, ?)", [$idProduit, $idPanier]);
}

function obtenirDetailPanier($cnx, $idPanier)
{
    $req = "SELECT panier_article.*,
        nom,
        prix,
        fichier_image 
        FROM panier_article JOIN produit ON prd_id = produit.id
        WHERE pan_id=?";

    return lire($cnx,$req, [$idPanier]);

}
?>