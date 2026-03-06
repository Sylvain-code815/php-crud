<?php

session_start();
require 'config.php';

if(!isset($_GET["id"])){
    header('Location: index.php');
    exit();
}

$stmt = $pdo->prepare("DELETE FROM auteur WHERE id_auteur = ?");
$stmt->execute([$_GET['id']]);
$_SESSION["confirmation"] = "La ligne a été supprimé avec succès !";

header('Location: index.php');
exit();

// Pareil, récupère l'id, requête SQL de suppression
// Redicrection vers l'accueil : location, exit

