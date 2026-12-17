<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer</title>
</head>
<body>
    
<footer id="contact" class="footer">
    <div>
        <h3>Hexashop</h3>
        <p>Des pièces choisies une à une, des coupes simples et des matières qui durent.</p>
    </div>

    <div>
        <h4>Boutique</h4>

        <?php foreach ($categories as $categorie): ?>
            <a href="/categorie/<?= (int) $categorie['id'] ?>">
                <?= htmlspecialchars($categorie['nom']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div>
        <h4>Liens utiles</h4>
        <a href="/">Accueil</a>
        <a href="/produits">Produits</a>
        <a href="#contact">Contact</a>
    </div>

    <p class="copyright">© Hexashop - Tous droits réservés.</p>
</footer>
</body>
</html>