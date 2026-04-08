<?php
require_once("connexion.php");

$id = $_GET['id'];

$conn->query("DELETE FROM livres WHERE id=$id");

header("Location: index.php");
?>