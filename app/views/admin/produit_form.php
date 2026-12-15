<!-- Un seul formulaire pour l'ajout et la modification -->
<h2><?= h($titre_form) ?></h2>

<?php if ($erreurs): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($erreurs as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= h($action) ?>" enctype="multipart/form-data" class="bg-white p-4 border rounded">
    <div class="form-group">
        <label for="nom">Nom *</label>
        <input type="text" id="nom" name="nom" class="form-control" value="<?= h($valeurs['nom'] ?? '') ?>">
    </div>
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="prix">Prix *</label>
            <input type="text" id="prix" name="prix" class="form-control" value="<?= h($valeurs['prix'] ?? '') ?>">
        </div>
        <div class="form-group col-md-4">
            <label for="note">Note (1 a 5)</label>
            <select id="note" name="note" class="form-control">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <option value="<?= $i ?>" <?= (int) ($valeurs['note'] ?? 3) === $i ? 'selected' : '' ?>><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="form-group col-md-4">
            <label for="categorie_id">Categorie *</label>
            <select id="categorie_id" name="categorie_id" class="form-control">
                <option value="">-- choisir --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= (string) ($valeurs['categorie_id'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>><?= h($c['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" class="form-control"><?= h($valeurs['description'] ?? '') ?></textarea>
    </div>

    <?php if ($photos): ?>
        <div class="form-group">
            <label>Photos actuelles (cochez pour supprimer)</label>
            <div class="d-flex flex-wrap">
                <?php foreach ($photos as $ph): ?>
                    <label class="mr-3 text-center">
                        <img src="<?= h(url_photo($ph['fichier'])) ?>" alt="" style="height:80px"><br>
                        <input type="checkbox" name="photos_suppr[]" value="<?= (int) $ph['id'] ?>"
                            <?= in_array((int) $ph['id'], $suppr, true) ? 'checked' : '' ?>> supprimer
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <label for="photos">Ajouter des photos (2 minimum au total)</label>
        <input type="file" id="photos" name="photos[]" multiple accept="image/*" class="form-control-file">
        <small class="form-text text-muted">Les fichiers ne sont pas conserves si le formulaire contient une erreur : selectionnez-les a nouveau.</small>
    </div>

    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="/admin/produits" class="btn btn-secondary">Annuler</a>
</form>
