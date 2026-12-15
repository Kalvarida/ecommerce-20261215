<h2><?= h($titre_form) ?></h2>
<?php if ($erreurs): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($erreurs as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
<form method="post" action="<?= h($action) ?>" class="bg-white p-4 border rounded">
    <div class="form-group">
        <label for="nom">Nom *</label>
        <input type="text" id="nom" name="nom" class="form-control" value="<?= h($nom) ?>">
    </div>
    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="/admin/categories" class="btn btn-secondary">Annuler</a>
</form>
