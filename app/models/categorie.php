<?php
// app/models/categorie.php : lecture des categories (front)

function liste_categories(): array
{
    return Flight::db()->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
}

function trouver_categorie($id)
{
    $st = Flight::db()->prepare('SELECT * FROM categorie WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}
 

