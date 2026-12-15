<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Categories</h2>
    <a href="/admin/categories/ajout" class="btn btn-primary">+ Ajouter une categorie</a>
</div>
<table class="table table-striped table-bordered bg-white">
    <thead class="thead-dark">
        <tr><th>ID</th><th>Nom</th><th>Produits</th><th style="width:200px">Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($categories as $c): ?>
        <tr>
            <td><?= (int) $c['id'] ?></td>
            <td><?= h($c['nom']) ?></td>
            <td><?= (int) $c['nb_produits'] ?></td>
            <td>
                <a class="btn btn-sm btn-warning" href="/admin/categories/<?= (int) $c['id'] ?>/modifier">Modifier</a>
                <form method="post" action="/admin/categories/<?= (int) $c['id'] ?>/supprimer" class="d-inline"
                      onsubmit="return confirm('Supprimer cette categorie ?');">
                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
