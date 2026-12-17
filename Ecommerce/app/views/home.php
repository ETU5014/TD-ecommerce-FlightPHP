
<?php
$categoriesParNom = [];

foreach ($categories as $categorie) {
    $categoriesParNom[strtolower($categorie['nom'])] = $categorie;
}
?>

<div class="home-page">

    <!-- HERO -->
    <section class="home-hero">

        <div class="home-hero-content">
            <span class="home-eyebrow">
                Boutique en ligne · Mode femme, homme, enfant
            </span>

            <h1>
                Les détails font <em>toute la différence.</em>
            </h1>

            <p class="home-hero-description">
                Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.
            </p>

            <div class="home-hero-actions">
                <a href="/produits" class="home-button-primary">
                    Découvrir la collection
                </a>

                <a href="#nouveautes" class="home-text-link">
                    Voir les nouveautés
                </a>
            </div>
        </div>

        <div class="home-hero-images">
            <img class="home-hero-main-image"
                 src="/assets/images/left-banner-image.jpg"
                 alt="Collection Hexashop">

            <img class="home-hero-round-image"
                 src="/assets/images/baner-right-image-01.jpg"
                 alt="Collection femme">

            <img class="home-hero-floating-image"
                 src="/assets/images/explore-image-01.jpg"
                 alt="Sac et accessoires">

            <div class="home-hero-sticker">
                Nouvelle collection
            </div>
        </div>

    </section>

    <!-- BANDEAU CATEGORIES -->
    <div class="home-category-band">
        <div class="home-category-band-inner">
            <span>Femmes</span>
            <span>Hommes</span>
            <span>Enfants</span>
            <span>Accessoires</span>
        </div>
    </div>

    <!-- QUATRE UNIVERS -->
    <section class="home-univers">

        <div class="home-section-heading">
            <h2>Quatre façons<br>de s'habiller.</h2>

            <p>
                Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.
            </p>
        </div>

        <div class="home-univers-grid">

            <a href="<?= isset($categoriesParNom['femmes']) ? '/categorie/'.(int)$categoriesParNom['femmes']['id'] : '/produits' ?>"
               class="home-univers-card">
                <img src="/assets/images/women-01.jpg" alt="Femmes">
                <span class="home-univers-caption">
                    <span>Femmes</span>
                    <span>01</span>
                </span>
            </a>

            <a href="<?= isset($categoriesParNom['hommes']) ? '/categorie/'.(int)$categoriesParNom['hommes']['id'] : '/produits' ?>"
               class="home-univers-card home-univers-offset">
                <img src="/assets/images/men-02.jpg" alt="Hommes">
                <span class="home-univers-caption">
                    <span>Hommes</span>
                    <span>02</span>
                </span>
            </a>

            <a href="<?= isset($categoriesParNom['enfants']) ? '/categorie/'.(int)$categoriesParNom['enfants']['id'] : '/produits' ?>"
               class="home-univers-card">
                <img src="/assets/images/kid-01.jpg" alt="Enfants">
                <span class="home-univers-caption">
                    <span>Enfants</span>
                    <span>03</span>
                </span>
            </a>

            <a href="/produits" class="home-univers-card home-univers-offset">
                <img src="/assets/images/baner-right-image-04.jpg" alt="Accessoires">
                <span class="home-univers-caption">
                    <span>Accessoires</span>
                    <span>04</span>
                </span>
            </a>

        </div>
    </section>

    <!-- NOUVEAUTES -->
    <section id="nouveautes" class="home-new-products">

        <h2 class="home-main-title">Les nouveautés</h2>

        <?php foreach ($categories as $categorie): ?>

            <div id="<?= strtolower(htmlspecialchars($categorie['nom'])) ?>"
                 class="home-product-category">

                <div class="home-product-category-intro">
                    <h3>
                        <?= htmlspecialchars($categorie['nom']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($categorie['description'] ?? '') ?>
                    </p>

                    <a href="/categorie/<?= (int)$categorie['id'] ?>"
                       class="home-text-link">
                        Tout voir
                    </a>
                </div>

                <?php foreach (($nouveautes[$categorie['id']] ?? []) as $produit): ?>

                    <a href="/produit/<?= (int)$produit['id'] ?>"
                       class="home-product-card">

                        <img src="/<?= htmlspecialchars(ltrim($produit['photo'], '/')) ?>"
                             alt="<?= htmlspecialchars($produit['nom']) ?>">

                        <span class="home-product-info">
                            <span class="home-product-name">
                                <?= htmlspecialchars($produit['nom']) ?>
                            </span>

                            <span class="home-product-price">
                                $<?= number_format((float)$produit['prix'], 2, '.', '') ?>
                            </span>
                        </span>

                    </a>

                <?php endforeach; ?>

            </div>

        <?php endforeach; ?>

    </section>

    <!-- MAROQUINERIE -->
    <section class="home-leather-section">

        <div class="home-leather-content">

            <div class="home-leather-text">
                <span class="home-leather-eyebrow">
                    Maroquinerie
                </span>

                <h2>
                    Sacs en cuir, <em>nouvelle collection.</em>
                </h2>

                <p>
                    Plus de 304 produits, des modèles différents pour chaque occasion, du quotidien à la soirée.
                </p>

                <a href="/produits" class="home-button-light">
                    Découvrir
                </a>
            </div>

            <div class="home-leather-images">
                <img src="/assets/images/explore-image-01.jpg"
                     alt="Sac matelassé">

                <img src="/assets/images/explore-image-02.jpg"
                     alt="Collection maroquinerie">
            </div>

        </div>
    </section>

    <!-- NEWSLETTER -->
    <section class="home-newsletter">

        <h2>
            Abonnez-vous et recevez <em>30 % de réduction.</em>
        </h2>

        <p>
            Une lettre de temps en temps : nouveautés, ventes privées et coulisses de la boutique.
        </p>

        <form class="home-newsletter-form">
            <label for="mail-a" class="home-visually-hidden">
                Adresse e-mail
            </label>

            <input id="mail-a"
                   type="email"
                   placeholder="votre@email.com">

            <button type="button">
                Je m'abonne
            </button>
        </form>

    </section>

</div>
