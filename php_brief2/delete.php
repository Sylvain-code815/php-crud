<?php

if(!isset($_GET['id'])){
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];

// Pareil, récupère l'id, requête SQL de suppression
// Redicrection vers l'accueil : location, exit

