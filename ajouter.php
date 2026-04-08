<?php
require_once("connexion.php");

if(isset($_POST['ajouter'])){
    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $annee = $_POST['annee'];
    $categorie = $_POST['categorie'];

    $image = time()."_".$_FILES['couverture']['name'];
    $tmp = $_FILES['couverture']['tmp_name'];
    move_uploaded_file($tmp, "uploads/".$image);

    $sql = "INSERT INTO livres(titre,auteur,annee,categorie,couverture)
            VALUES('$titre','$auteur','$annee','$categorie','$image')";
    $conn->query($sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter livre</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="text-center mb-3">➕ Ajouter un livre</h3>

        <form method="POST" enctype="multipart/form-data">

            <input type="text" name="titre" class="form-control mb-2" placeholder="Titre" required>

            <input type="text" name="auteur" class="form-control mb-2" placeholder="Auteur" required>

            <input type="number" name="annee" class="form-control mb-2" placeholder="Année" required>

            <select name="categorie" class="form-control mb-2">
                <option>Roman</option>
                <option>Science</option>
                <option>Histoire</option>
                <option>Education</option>
            </select>

            <input type="file" name="couverture" class="form-control mb-3" required>

            <button class="btn btn-success w-100" name="ajouter">Ajouter</button>
        </form>
    </div>
</div>

</body>
</html>