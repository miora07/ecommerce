<?php include 'partials/header.php'; ?>

<h2>Produits de la categorie</h2>

<?php foreach ($produits as $produit): ?>
    <div class="produit">
        <h3><?= htmlspecialchars($produit['nom']) ?></h3>
        <p>Prix :<?= htmlspecialchars($produit['prix']) ?>Ar</p>
        <p>Desc :<?= htmlspecialchars($produit['description']) ?></p>
        <?php if (!empty($produit['photo'])):?>
            <img src="<?= htmlspecialchars($produit['photo'])?>" alt="erreur">
        <?php endif ?>
    </div>
    <?php endforeach; ?>

    <?php include 'partials/footer.php';?>