<?php
require_once("connexion.php");
$result = $conn->query("SELECT * FROM livres");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des livres</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center mb-4">📚 Bibliothèque - Liste des livres</h2>

    <div class="d-flex justify-content-between mb-3">
        <a href="ajouter.php" class="btn btn-success">➕ Ajouter un livre</a>
    </div>

    <table class="table table-bordered table-striped table-hover shadow">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Année</th>
                <th>Catégorie</th>
                <th>Couverture</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['titre'] ?></td>
                <td><?= $row['auteur'] ?></td>
                <td><?= $row['annee'] ?></td>
                <td><?= $row['categorie'] ?></td>
                <td>
                    <img src="uploads/<?= $row['couverture'] ?>" class="img-thumbnail" width="60">
                </td>
                <td>
                    <a href="modifier.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏ Modifier</a>
                    <a href="supprimer.php?id=<?= $row['id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Supprimer ce livre ?')">🗑 Supprimer</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>