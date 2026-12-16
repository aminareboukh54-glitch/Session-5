
<?php
require_once "index.php";

$available = availableBooks();
$booksToDisplay = booksWithDateFilter(2010);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ma Bibliothèque</title>
</head>
<body>

    <div class="container">

        <h1>Ma Bibliothèque</h1>

        <h2>Statistiques</h2>

        <div class="stats">

            <div class="stat-item">
                <p>Total des livres</p>
                <h3><?php echo countBooks(); ?></h3>
            </div>

            <div class="stat-item">
                <p>Livres disponibles</p>
                <h3><?php echo count($available); ?></h3>
            </div>

        </div>

        <h2>Liste des livres (après 2010)</h2>

        <div class="books-container">

            <?php foreach ($booksToDisplay as $book) { ?>

                <div class="card">

                    <h3><?php echo $book["titre"]; ?></h3>

                    <p>Auteur : <?php echo $book["auteur"]; ?></p>

                    <p>Catégorie : <?php echo $book["categorie"]; ?></p>

                    <p>Année : <?php echo $book["annee"]; ?></p>

                    <?php if ($book["disponibilite"]) { ?>

                        <p class="status green">Disponible</p>

                    <?php } else { ?>

                        <p class="status orange">Emprunté</p>

                    <?php } ?>

                </div>

            <?php } ?>

        </div>

    </div>

</body>
</html>

