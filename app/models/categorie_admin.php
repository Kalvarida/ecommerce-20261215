<?php
// app/models/categorie_admin.php : CRUD categories (backoffice)

function categories_avec_compte(): array
{
    return Flight::db()->query(
        'SELECT c.*, (SELECT COUNT(*) FROM produit p WHERE p.categorie_id = c.id) AS nb_produits
         FROM categorie c ORDER BY c.id'
    )->fetchAll();
}

function compter_produits_categorie($id): int
{
    $st = Flight::db()->prepare('SELECT COUNT(*) FROM produit WHERE categorie_id = ?');
    $st->execute([$id]);
    return (int) $st->fetchColumn();
}

function ajouter_categorie(string $nom): void
{
    Flight::db()->prepare('INSERT INTO categorie (nom) VALUES (?)')->execute([$nom]);
}

function modifier_categorie($id, string $nom): void
{
    Flight::db()->prepare('UPDATE categorie SET nom = ? WHERE id = ?')->execute([$nom, $id]);
}

function supprimer_categorie($id): void
{
    Flight::db()->prepare('DELETE FROM categorie WHERE id = ?')->execute([$id]);
}