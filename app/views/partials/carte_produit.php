<div class="item">
    <div class="thumb">
        <div class="hover-content">
            <ul>
                <li><a href="/produit/<?= (int) $p['id'] ?>"><i class="fa fa-eye"></i></a></li>
                <li><a href="/produit/<?= (int) $p['id'] ?>"><i class="fa fa-star"></i></a></li>
                <li><a href="/produit/<?= (int) $p['id'] ?>"><i class="fa fa-shopping-cart"></i></a></li>
            </ul>
        </div>
        <a href="/produit/<?= (int) $p['id'] ?>"><img src="<?= h(url_photo($p['photo'])) ?>" alt="<?= h($p['nom']) ?>"></a>
    </div>
    <div class="down-content">
        <h4><?= h($p['nom']) ?></h4>
        <span><?= h(prix($p['prix'])) ?></span>
        <ul class="stars">
            <?php for ($i = 0; $i < (int) $p['note']; $i++): ?>
                <li><i class="fa fa-star"></i></li>
            <?php endfor; ?>
        </ul>
    </div>
</div>
