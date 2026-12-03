
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
</head>
<body>

    <h1>Bienvenue sur notre Blog</h1>

    <h2>Catégories</h2>

    <div class="categories">
        <?php foreach ($categories as $categorie) : ?>
            <button>
                <?= $categorie['libelle'] ?>
            </button>
        <?php endforeach; ?>
    </div>

    <h2>Derniers articles</h2>

    <div class="articles">
        <?php foreach ($articles as $article) : ?>
            <div class="article">

                <img src="<?= $article['image'] ?>" alt="Image de l'article">

                <h3><?= $article['titre'] ?></h3>

                <p><?= $article['contenu'] ?></p>

                <p><?= $article['date_creation'] ?></p>

                <span><?= $article['categorie_libelle'] ?></span>

            </div>
        <?php endforeach; ?>
    </div>

</body>
</html>
