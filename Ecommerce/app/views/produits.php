<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits</title>
</head>
<body>
    
<section class="section">

    <div class="breadcrumb">
        <a href="/">Accueil</a> / <?= htmlspecialchars($nomCategorie) ?>
    </div>

    <div class="section-heading">
        <h1><?= htmlspecialchars($nomCategorie) ?></h1>
    </div>

    <div class="category-tabs">
        <a href="/produits"
           class="<?= $active === null ? 'active' : '' ?>">
            Tout
        </a>

        <?php foreach ($categories as $categorie): ?>
            <a
                href="/categorie/<?= (int) $categorie['id'] ?>"
                class="<?= $active === (int) $categorie['id'] ? 'active' : '' ?>"
            >
                <?= htmlspecialchars($categorie['nom']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (count($produits) > 0): ?>

        <div class="product-grid">

            <?php foreach ($produits as $produit): ?>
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

    <?php else: ?>

        <p class="empty-message">Aucun produit pour le moment.</p>

    <?php endif; ?>

</section>

</body>
</html>