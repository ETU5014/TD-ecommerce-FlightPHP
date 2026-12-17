<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<div class="announcement">
    Livraison offerte dès 100 $ · Nouvelle collection de printemps
</div>

<header class="main-header">
    <a href="/" class="logo">Hexashop</a>

    <nav>
        <a href="/">Accueil</a>

        <?php foreach ($categories as $categorie): ?>
            <a href="/categorie/<?= (int) $categorie['id'] ?>">
                <?= htmlspecialchars($categorie['nom']) ?>
            </a>
        <?php endforeach; ?>

        <a href="/produits">Produits</a>
        <a href="#contact">Contact</a>
    </nav>

    <a href="#" class="cart">Panier (0)</a>
</header>
</body>
</html>