<?php
// app/models/produit.php : lecture des produits (front)

function produits_par_categorie($idCategorie, $limite = null): array
{
    $sql = 'SELECT * FROM produit WHERE categorie_id = ? ORDER BY id';
    if ($limite) {
        $sql .= ' LIMIT ' . (int) $limite;
    }
    $st = Flight::db()->prepare($sql);
    $st->execute([$idCategorie]);
    return $st->fetchAll();
}

function fiche_produit($id)
{
    $st = Flight::db()->prepare(
        'SELECT p.*, c.nom AS categorie_nom
         FROM produit p LEFT JOIN categorie c ON c.id = p.categorie_id
         WHERE p.id = ?'
    );
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function photos_produit($idProduit): array
{
    $st = Flight::db()->prepare('SELECT * FROM photo_produit WHERE produit_id = ? ORDER BY id');
    $st->execute([$idProduit]);
    return $st->fetchAll();
}
