<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($titre ?? 'Backoffice') ?> - Backoffice</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/font-awesome.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <a class="navbar-brand" href="/admin/produits">Backoffice</a>
    <ul class="navbar-nav mr-auto">
        <li class="nav-item"><a class="nav-link" href="/admin/produits">Produits</a></li>
        <li class="nav-item"><a class="nav-link" href="/admin/categories">Categories</a></li>
    </ul>
    <a class="btn btn-outline-light btn-sm" href="/">Voir la boutique</a>
</nav>
<div class="container">
    <?php foreach ($flash as $f): ?>
        <div class="alert alert-<?= h($f['type']) ?>"><?= h($f['message']) ?></div>
    <?php endforeach; ?>
    <?= $contenu ?>
</div>
</body>
</html>
