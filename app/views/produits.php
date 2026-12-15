<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= h($categorie['nom']) ?></h2>
                    <span><?= count($produits) ?> produit(s)</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="products">
    <div class="container">
        <div class="row">
            <?php if (!$produits): ?>
                <div class="col-lg-12"><p>Aucun produit dans cette categorie.</p></div>
            <?php endif; ?>
            <?php foreach ($produits as $p): ?>
                <div class="col-lg-4">
                    <?php include __DIR__ . '/partials/carte_produit.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
