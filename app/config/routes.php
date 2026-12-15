Flight::route('GET /categorie/@id' , function($id){
    $produits = produits_par_categorie($id);
    Flight::rendre('produits', ['produits' => $produits]);
});
