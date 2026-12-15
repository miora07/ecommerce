<?php

function produits_par_categorie($idCategorie){
    $db = new PDO('sqlite' ._DIR_ . '/../../data/shop.db');
    $stmt = $db->prepare("SELECT * FROM produit WHERE categorie_id = ?");
    $stmt ->execute([$idCategorie]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}