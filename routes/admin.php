<?php
// routes/admin.php : backoffice (/admin)

Flight::route('/admin', function () {
    Flight::redirect('/admin/produits');
});

// ======================= PRODUITS =======================

Flight::route('GET /admin/produits', function () {
    admin_page('admin/produits_liste', ['produits' => tous_les_produits()], 'Produits');
});

Flight::route('GET /admin/produits/ajout', function () {
    admin_page('admin/produit_form', [
        'titre_form'  => 'Ajouter un produit',
        'action'      => '/admin/produits/ajout',
        'valeurs'     => ['nom' => '', 'prix' => '', 'description' => '', 'note' => 3, 'categorie_id' => ''],
        'erreurs'     => [],
        'categories'  => liste_categories(),
        'photos'      => [],
        'suppr'       => [],
    ], 'Ajouter un produit');
});

Flight::route('POST /admin/produits/ajout', function () {
    $d = Flight::request()->data->getData();
    $fichiers = fichiers_envoyes();
    $erreurs = valider_produit($d, $fichiers, 0);

    if ($erreurs) {
        admin_page('admin/produit_form', [
            'titre_form' => 'Ajouter un produit',
            'action'     => '/admin/produits/ajout',
            'valeurs'    => $d,
            'erreurs'    => $erreurs,
            'categories' => liste_categories(),
            'photos'     => [],
            'suppr'      => [],
        ], 'Ajouter un produit');
        return;
    }

    ajouter_produit($d, enregistrer_fichiers($fichiers));
    flash('success', 'Produit ajoute.');
    Flight::redirect('/admin/produits');
});

Flight::route('GET /admin/produits/@id:[0-9]+/modifier', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    admin_page('admin/produit_form', [
        'titre_form' => 'Modifier le produit #' . $id,
        'action'     => '/admin/produits/' . $id . '/modifier',
        'valeurs'    => $produit,
        'erreurs'    => [],
        'categories' => liste_categories(),
        'photos'     => photos_produit($id),
        'suppr'      => [],
    ], 'Modifier un produit');
});

Flight::route('POST /admin/produits/@id:[0-9]+/modifier', function ($id) {
    if (!fiche_produit($id)) {
        Flight::notFound();
        return;
    }
    $d = Flight::request()->data->getData();
    $suppr = array_map('intval', (array) ($d['photos_suppr'] ?? []));
    $existantes = photos_produit($id);
    $gardees = 0;
    foreach ($existantes as $ph) {
        if (!in_array((int) $ph['id'], $suppr, true)) {
            $gardees++;
        }
    }

    $fichiers = fichiers_envoyes();
    $erreurs = valider_produit($d, $fichiers, $gardees);

    if ($erreurs) {
        admin_page('admin/produit_form', [
            'titre_form' => 'Modifier le produit #' . $id,
            'action'     => '/admin/produits/' . $id . '/modifier',
            'valeurs'    => $d,
            'erreurs'    => $erreurs,
            'categories' => liste_categories(),
            'photos'     => $existantes,
            'suppr'      => $suppr,
        ], 'Modifier un produit');
        return;
    }

    modifier_produit($id, $d, $suppr, enregistrer_fichiers($fichiers));
    flash('success', 'Produit modifie.');
    Flight::redirect('/admin/produits');
});

// La suppression passe par POST (jamais par un lien GET)
Flight::route('POST /admin/produits/@id:[0-9]+/supprimer', function ($id) {
    if (fiche_produit($id)) {
        supprimer_produit($id);
        flash('success', 'Produit supprime.');
    }
    Flight::redirect('/admin/produits');
});

// ======================= CATEGORIES =======================

Flight::route('GET /admin/categories', function () {
    admin_page('admin/categories_liste', ['categories' => categories_avec_compte()], 'Categories');
});

Flight::route('GET /admin/categories/ajout', function () {
    admin_page('admin/categorie_form', [
        'titre_form' => 'Ajouter une categorie',
        'action'     => '/admin/categories/ajout',
        'nom'        => '',
        'erreurs'    => [],
    ], 'Ajouter une categorie');
});

Flight::route('POST /admin/categories/ajout', function () {
    $nom = trim(Flight::request()->data->nom ?? '');
    if ($nom === '') {
        admin_page('admin/categorie_form', [
            'titre_form' => 'Ajouter une categorie',
            'action'     => '/admin/categories/ajout',
            'nom'        => $nom,
            'erreurs'    => ['Le nom est obligatoire.'],
        ], 'Ajouter une categorie');
        return;
    }
    ajouter_categorie($nom);
    flash('success', 'Categorie ajoutee.');
    Flight::redirect('/admin/categories');
});

Flight::route('GET /admin/categories/@id:[0-9]+/modifier', function ($id) {
    $cat = trouver_categorie($id);
    if (!$cat) {
        Flight::notFound();
        return;
    }
    admin_page('admin/categorie_form', [
        'titre_form' => 'Modifier la categorie #' . $id,
        'action'     => '/admin/categories/' . $id . '/modifier',
        'nom'        => $cat['nom'],
        'erreurs'    => [],
    ], 'Modifier une categorie');
});

Flight::route('POST /admin/categories/@id:[0-9]+/modifier', function ($id) {
    if (!trouver_categorie($id)) {
        Flight::notFound();
        return;
    }
    $nom = trim(Flight::request()->data->nom ?? '');
    if ($nom === '') {
        admin_page('admin/categorie_form', [
            'titre_form' => 'Modifier la categorie #' . $id,
            'action'     => '/admin/categories/' . $id . '/modifier',
            'nom'        => $nom,
            'erreurs'    => ['Le nom est obligatoire.'],
        ], 'Modifier une categorie');
        return;
    }
    modifier_categorie($id, $nom);
    flash('success', 'Categorie modifiee.');
    Flight::redirect('/admin/categories');
});

Flight::route('POST /admin/categories/@id:[0-9]+/supprimer', function ($id) {
    if (!trouver_categorie($id)) {
        Flight::notFound();
        return;
    }
    if (compter_produits_categorie($id) > 0) {
        flash('danger', 'Impossible de supprimer : cette categorie contient des produits.');
    } else {
        supprimer_categorie($id);
        flash('success', 'Categorie supprimee.');
    }
    Flight::redirect('/admin/categories');
});