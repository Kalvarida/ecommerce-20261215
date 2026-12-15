<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Produits</h2>
    <a href="/admin/produits/ajout" class="btn btn-primary">+ Ajouter un produit</a>
</div>
<table class="table table-striped table-bordered bg-white">
    <thead class="thead-dark">
        <tr><th>ID</th><th>Photo</th><th>Nom</th><th>Prix</th><th>Categorie</th><th style="width:200px">Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($produits as $p): ?>
        <tr>
            <td><?= (int) $p['id'] ?></td>
            <td><img src="<?= h(url_photo($p['photo'])) ?>" alt="" style="height:50px"></td>
            <td><?= h($p['nom']) ?></td>
            <td><?= h(prix($p['prix'])) ?></td>
            <td><?= h($p['categorie_nom']) ?></td>
            <td>
                <a class="btn btn-sm btn-warning" href="/admin/produits/<?= (int) $p['id'] ?>/modifier">Modifier</a>
                <form method="post" action="/admin/produits/<?= (int) $p['id'] ?>/supprimer" class="d-inline"
                      onsubmit="return confirm('Supprimer ce produit et ses photos ?');">
                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$produits): ?>
        <tr><td colspan="6" class="text-center">Aucun produit.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
