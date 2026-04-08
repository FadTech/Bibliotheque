<?php
require_once("connexion.php");

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM livres WHERE id=$id");
$livre = $res->fetch_assoc();

if(isset($_POST['modifier'])){
    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $annee = $_POST['annee'];
    $categorie = $_POST['categorie'];

    if($_FILES['couverture']['name'] != ""){
        $image = time()."_".$_FILES['couverture']['name'];
        move_uploaded_file($_FILES['couverture']['tmp_name'], "uploads/".$image);

        $sql = "UPDATE livres SET titre='$titre', auteur='$auteur',
                annee='$annee', categorie='$categorie', couverture='$image'
                WHERE id=$id";
    } else {
        $sql = "UPDATE livres SET titre='$titre', auteur='$auteur',
                annee='$annee', categorie='$categorie'
                WHERE id=$id";
    }

    $conn->query($sql);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="text-center mb-3">✏ Modifier livre</h3>

        <form method="POST" enctype="multipart/form-data">

            <input type="text" name="titre" value="<?= $livre['titre'] ?>" class="form-control mb-2">

            <input type="text" name="auteur" value="<?= $livre['auteur'] ?>" class="form-control mb-2">

            <input type="number" name="annee" value="<?= $livre['annee'] ?>" class="form-control mb-2">

            <select name="categorie" class="form-control mb-2">
                <option <?= $livre['categorie']=="Roman"?"selected":"" ?>>Roman</option>
                <option <?= $livre['categorie']=="Science"?"selected":"" ?>>Science</option>
            </select>

            <input type="file" name="couverture" class="form-control mb-3">

            <button class="btn btn-warning w-100" name="modifier">Modifier</button>
        </form>
    </div>
</div>

</body>
</html>