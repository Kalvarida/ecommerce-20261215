<?php
// app/models/produit_admin.php : CRUD produits + photos (backoffice)

const EXTENSIONS_OK = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

function tous_les_produits(): array
{
    return Flight::db()->query(
        'SELECT p.*, c.nom AS categorie_nom
         FROM produit p LEFT JOIN categorie c ON c.id = p.categorie_id
         ORDER BY p.id'
    )->fetchAll();
}

// Liste propre des fichiers recus dans $_FILES['photos'] (champ photos[])
function fichiers_envoyes(): array
{
    $liste = [];
    if (empty($_FILES['photos']['name'])) {
        return $liste;
    }
    foreach ((array) $_FILES['photos']['name'] as $i => $nom) {
        if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue; // champ vide
        }
        $liste[] = [
            'nom'   => $nom,
            'tmp'   => $_FILES['photos']['tmp_name'][$i],
            'erreur' => $_FILES['photos']['error'][$i],
        ];
    }
    return $liste;
}

// Retourne la liste des messages d'erreur (vide = tout est valide)
function valider_produit(array $d, array $fichiers, int $nbPhotosGardees): array
{
    $erreurs = [];

    if (trim($d['nom'] ?? '') === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }

    $prix = $d['prix'] ?? '';
    if (!is_numeric($prix) || (float) $prix <= 0) {
        $erreurs[] = 'Le prix doit etre un nombre superieur a 0.';
    }

    $note = $d['note'] ?? '';
    if (!ctype_digit((string) $note) || $note < 1 || $note > 5) {
        $erreurs[] = 'La note doit etre un entier entre 1 et 5.';
    }

    if (empty($d['categorie_id']) || !trouver_categorie($d['categorie_id'])) {
        $erreurs[] = 'Choisissez une categorie valide.';
    }

    foreach ($fichiers as $f) {
        $ext = strtolower(pathinfo($f['nom'], PATHINFO_EXTENSION));
        if ($f['erreur'] !== UPLOAD_ERR_OK) {
            $erreurs[] = 'Erreur lors de l\'envoi de ' . $f['nom'] . '.';
        } elseif (!in_array($ext, EXTENSIONS_OK, true) || @getimagesize($f['tmp']) === false) {
            $erreurs[] = $f['nom'] . ' n\'est pas une image valide (jpg, png, gif, webp).';
        }
    }

    if ($nbPhotosGardees + count($fichiers) < 2) {
        $erreurs[] = 'Il faut au minimum 2 photos.';
    }

    return $erreurs;
}

// Deplace les fichiers envoyes vers public/uploads et retourne leurs noms uniques
function enregistrer_fichiers(array $fichiers): array
{
    $noms = [];
    foreach ($fichiers as $f) {
        $ext = strtolower(pathinfo($f['nom'], PATHINFO_EXTENSION));
        $nomUnique = bin2hex(random_bytes(8)) . '.' . $ext;
        if (move_uploaded_file($f['tmp'], UPLOADS . '/' . $nomUnique)) {
            $noms[] = $nomUnique;
        }
    }
    return $noms;
}

// Supprime le fichier du disque seulement s'il est dans uploads (jamais les images du template)
function supprimer_fichier(string $fichier): void
{
    $chemin = UPLOADS . '/' . basename($fichier);
    if (is_file($chemin)) {
        unlink($chemin);
    }
}

// Garde la colonne produit.photo = premiere photo du produit
function maj_photo_principale($idProduit): void
{
    $st = Flight::db()->prepare('SELECT fichier FROM photo_produit WHERE produit_id = ? ORDER BY id LIMIT 1');
    $st->execute([$idProduit]);
    $fichier = $st->fetchColumn() ?: null;
    Flight::db()->prepare('UPDATE produit SET photo = ? WHERE id = ?')->execute([$fichier, $idProduit]);
}

function ajouter_produit(array $d, array $nomsPhotos): int
{
    $db = Flight::db();
    $st = $db->prepare(
        'INSERT INTO produit (nom, prix, description, note, categorie_id) VALUES (?, ?, ?, ?, ?)'
    );
    $st->execute([trim($d['nom']), (float) $d['prix'], trim($d['description'] ?? ''), (int) $d['note'], (int) $d['categorie_id']]);
    $id = (int) $db->lastInsertId();

    $ins = $db->prepare('INSERT INTO photo_produit (produit_id, fichier) VALUES (?, ?)');
    foreach ($nomsPhotos as $n) {
        $ins->execute([$id, $n]);
    }
    maj_photo_principale($id);
    return $id;
}

// $idsASupprimer : ids de photo_produit a retirer ; $nomsNouvelles : fichiers deja deplaces
function modifier_produit($id, array $d, array $idsASupprimer, array $nomsNouvelles): void
{
    $db = Flight::db();
    $st = $db->prepare(
        'UPDATE produit SET nom = ?, prix = ?, description = ?, note = ?, categorie_id = ? WHERE id = ?'
    );
    $st->execute([trim($d['nom']), (float) $d['prix'], trim($d['description'] ?? ''), (int) $d['note'], (int) $d['categorie_id'], $id]);

    // suppression des photos cochees (lignes + fichiers)
    $sel = $db->prepare('SELECT fichier FROM photo_produit WHERE id = ? AND produit_id = ?');
    $del = $db->prepare('DELETE FROM photo_produit WHERE id = ? AND produit_id = ?');
    foreach ($idsASupprimer as $idPhoto) {
        $sel->execute([$idPhoto, $id]);
        $fichier = $sel->fetchColumn();
        if ($fichier) {
            $del->execute([$idPhoto, $id]);
            supprimer_fichier($fichier);
        }
    }

    $ins = $db->prepare('INSERT INTO photo_produit (produit_id, fichier) VALUES (?, ?)');
    foreach ($nomsNouvelles as $n) {
        $ins->execute([$id, $n]);
    }
    maj_photo_principale($id);
}

function supprimer_produit($id): void
{
    $db = Flight::db();
    $photos = photos_produit($id);
    $db->beginTransaction();
    $db->prepare('DELETE FROM photo_produit WHERE produit_id = ?')->execute([$id]);
    $db->prepare('DELETE FROM produit WHERE id = ?')->execute([$id]);
    $db->commit();
    foreach ($photos as $p) {
        supprimer_fichier($p['fichier']);
    }
}