<?php

session_start();
require 'Auteur.php';

if(!isset($_GET["id"])){
    header('Location: index.php');
    exit();
}

//$nouvelAuteur = Auteur::withId($_GET["id"]);
//$nouvelAuteur->deleteAuteur();
$nouvelleAuteur = new Auteur();
$nouvelleAuteur->setAuteurId($_GET["id"]);
$nouvelleAuteur->deleteAuteur();
$_SESSION["confirmation"] = "La ligne a été supprimé avec succès !";

header('Location: index.php');
exit();