<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="first-item">
                    <div class="logo">
                        <img src="/assets/images/white-logo.png" alt="Hexashop">
                    </div>
                    <ul>
                        <li><a href="#">16501 Collins Ave, Sunny Isles Beach, FL 33160, United States</a></li>
                        <li><a href="#">hexashop@company.com</a></li>
                        <li><a href="#">010-020-0340</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3">
                <h4>Categories</h4>
                <ul>
                    <?php foreach ($categories as $c): ?>
                        <li><a href="/categorie/<?= (int) $c['id'] ?>"><?= h($c['nom']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-3">
                <h4>Liens utiles</h4>
                <ul>
                    <li><a href="/">Accueil</a></li>
                    <li><a href="/admin/produits">Backoffice</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h4>Aide &amp; informations</h4>
                <ul>
                    <li><a href="#">Aide</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Livraison</a></li>
                </ul>
            </div>
            <div class="col-lg-12">
                <div class="under-footer">
                    <p>Copyright &copy; 2022 HexaShop Co., Ltd. All Rights Reserved.
                    <br>Design: <a href="https://templatemo.com" target="_parent" title="free css templates">TemplateMo</a></p>
                    <ul>
                        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                        <li><a href="#"><i class="fa fa-behance"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
