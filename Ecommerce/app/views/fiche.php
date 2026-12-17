<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche</title>
</head>
<body>
    
<section class="section">

    <div class="breadcrumb">
        <a href="/">Accueil</a> /
        <a href="/produits">Produits</a> /
        <?= htmlspecialchars($produit['nom']) ?>
    </div>

    <div class="product-detail">

        <div class="detail-image">
            <img
                src="/<?= htmlspecialchars($produit['photo']) ?>"
                alt="<?= htmlspecialchars($produit['nom']) ?>"
            >
        </div>

        <div class="detail-info">

            <a href="/categorie/<?= (int) $produit['categorie_id'] ?>"
               class="detail-category">
                <?= htmlspecialchars($produit['nom_categorie']) ?>
            </a>

            <h1><?= htmlspecialchars($produit['nom']) ?></h1>

            <p class="detail-price">
                $<?= number_format($produit['prix'], 2, '.', '') ?>
            </p>

            <p><?= htmlspecialchars($produit['description'] ?? '') ?></p>

            <div class="quantity-box">
                <button type="button" id="moins">−</button>

                <span id="quantite">1</span>

                <button type="button" id="plus">+</button>
            </div>

            <p>
                Total :
                <strong id="total"></strong>
            </p>

        </div>
    </div>

    <section class="section">
        <h2>Vous aimerez aussi.</h2>

        <div class="product-grid">

            <?php foreach ($autres as $autre): ?>
                <a class="product-card"
                   href="/produit/<?= (int) $autre['id'] ?>">

                    <img
                        src="/<?= htmlspecialchars($autre['photo']) ?>"
                        alt="<?= htmlspecialchars($autre['nom']) ?>"
                    >

                    <div class="product-info">
                        <span><?= htmlspecialchars($autre['nom']) ?></span>

                        <strong>
                            $<?= number_format($autre['prix'], 2, '.', '') ?>
                        </strong>
                    </div>
                </a>
            <?php endforeach; ?>

        </div>
    </section>

</section>

<script>
    let quantite = 1;
    let prix = <?= (float) $produit['prix'] ?>;

    const affichageQuantite = document.getElementById('quantite');
    const affichageTotal = document.getElementById('total');

    function actualiserTotal() {
        affichageQuantite.textContent = quantite;
        affichageTotal.textContent = '$' + (prix * quantite).toFixed(2);
    }

    document.getElementById('plus').addEventListener('click', function () {
        quantite++;
        actualiserTotal();
    });

    document.getElementById('moins').addEventListener('click', function () {
        if (quantite > 1) {
            quantite--;
            actualiserTotal();
        }
    });

    actualiserTotal();
</script>

</body>
</html>