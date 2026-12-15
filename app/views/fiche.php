<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= h($produit['nom']) ?></h2>
                    <span><?= h($produit['categorie_nom']) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="left-images">
                    <?php foreach ($photos as $ph): ?>
                        <img src="<?= h(url_photo($ph['fichier'])) ?>" alt="<?= h($produit['nom']) ?>">
                    <?php endforeach; ?>
                    <?php if (!$photos): ?>
                        <img src="<?= h(url_photo($produit['photo'])) ?>" alt="<?= h($produit['nom']) ?>">
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="right-content">
                    <h4><?= h($produit['nom']) ?></h4>
                    <span class="price"><?= h(prix($produit['prix'])) ?></span>
                    <ul class="stars">
                        <?php for ($i = 0; $i < (int) $produit['note']; $i++): ?>
                            <li><i class="fa fa-star"></i></li>
                        <?php endfor; ?>
                    </ul>
                    <span><?= nl2br(h($produit['description'])) ?></span>
                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>No. of Orders</h6>
                        </div>
                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus"><input type="number" step="1" min="1" name="quantity" value="1" title="Qty" class="input-text qty text" size="4"><input type="button" value="+" class="plus">
                            </div>
                        </div>
                    </div>
                    <div class="total">
                        <h4>Total: $<span id="total"><?= number_format((float) $produit['prix'], 2, '.', '') ?></span></h4>
                        <div class="main-border-button"><a href="#">Add To Cart</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Le total varie avec la quantite (quantity.js gere deja les boutons + et -)
window.addEventListener('load', function () {
    var prixUnitaire = <?= json_encode((float) $produit['prix']) ?>;
    function majTotal() {
        var q = parseInt($('.qty').val(), 10);
        if (isNaN(q) || q < 1) { q = 1; }
        $('#total').text((prixUnitaire * q).toFixed(2));
    }
    $('.qty').on('change input', majTotal);
});
</script>
