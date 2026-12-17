<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    
<section class="hero">
    <div class="hero-text">
        <span class="eyebrow">Boutique en ligne · Mode femme, homme, enfant</span>

        <h1>Les détails font <em>toute la différence.</em></h1>

        <p>
            Des pièces choisies une à une, des coupes simples et des matières
            qui durent. Bienvenue chez Hexashop.
        </p>

        <div class="hero-links">
            <a href="/produits" class="button">Découvrir la collection</a>
            <a href="#nouveautes" class="text-link">Voir les nouveautés</a>
        </div>
    </div>

    <div class="hero-image">
        <img src="/assets/images/left-banner-image.jpg" alt="Collection Hexashop">
    </div>
</section>

<section class="category-band">
    <?php foreach ($categories as $categorie): ?>
        <a href="/categorie/<?= (int) $categorie['id'] ?>">
            <?= htmlspecialchars($categorie['nom']) ?>
        </a>
    <?php endforeach; ?>
</section>

<section class="section">
    <div class="section-heading">
        <h2>Quatre façons de s'habiller.</h2>
        <p>Chaque univers a sa collection, ses coupes et ses nouveautés.</p>
    </div>

    <div class="category-grid">
        <?php foreach ($categories as $categorie): ?>
            <a class="category-card"
               href="/categorie/<?= (int) $categorie['id'] ?>">

                <img
                    src="/assets/images/<?= htmlspecialchars($categorie['image']) ?>"
                    alt="<?= htmlspecialchars($categorie['nom']) ?>"
                >

                <span><?= htmlspecialchars($categorie['nom']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section" id="nouveautes">
    <h2>Les nouveautés</h2>

    <?php foreach ($categories as $categorie): ?>
        <div class="new-category">

            <div class="new-category-info">
                <h3><?= htmlspecialchars($categorie['nom']) ?></h3>

                <p>
                    <?= htmlspecialchars($categorie['description'] ?? '') ?>
                </p>

                <a href="/categorie/<?= (int) $categorie['id'] ?>">
                    Tout voir
                </a>
            </div>

            <?php foreach ($nouveautes[$categorie['id']] as $produit): ?>
                <a class="product-card"
                   href="/produit/<?= (int) $produit['id'] ?>">

                    <img
                        src="/<?= htmlspecialchars($produit['photo']) ?>"
                        alt="<?= htmlspecialchars($produit['nom']) ?>"
                    >

                    <div class="product-info">
                        <span><?= htmlspecialchars($produit['nom']) ?></span>

                        <strong>
                            $<?= number_format($produit['prix'], 2, '.', '') ?>
                        </strong>
                    </div>
                </a>
            <?php endforeach; ?>

        </div>
    <?php endforeach; ?>
</section>

</body>
</html>