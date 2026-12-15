<?php
// routes/front.php : pages publiques

Flight::route('/', function () {
    $sections = [];
    foreach (liste_categories() as $cat) {
        $sections[] = ['categorie' => $cat, 'produits' => produits_par_categorie($cat['id'], 4)];
    }
    page('home', ['sections' => $sections], 'Accueil');
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = trouver_categorie($id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    page('produits', [
        'categorie' => $categorie,
        'produits'  => produits_par_categorie($id),
    ], $categorie['nom']);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    page('fiche', [
        'produit' => $produit,
        'photos'  => photos_produit($id),
    ], $produit['nom']);
});
