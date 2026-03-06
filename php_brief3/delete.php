<?php

session_start();
require 'Auteur.php';

if(!isset($_GET["id"])){
    header('Location: index.php');
    exit();
}

$nouvelAuteur = new Auteur($nom, $prenom, $date_naissance);
$nouvelAuteur->deleteAuteur();
$_SESSION["confirmation"] = "La ligne a été supprimé avec succès !";

header('Location: index.php');
exit();