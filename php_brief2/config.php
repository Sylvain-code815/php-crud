<?php

// Information de connexion à la bdd
$host = "localhost"; // sans le port quand on est sur windows
$dbname = "php_cours";
$username = "root";
$password = "";

try {
    // Création d'une instance PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Configuration de PDO en cas d'exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

//Explications avant de se lancer dans le brief (on a fait les 3 premières étapes :
//- D'abord faire l'insertion avec un formulaire (nom, prem, date de naisssance, on l'a déjà fait), on récupère avec le post
//La seule difficulté c'est donc l'insertion, ça va être une requête préparé (presque fait)

// Edition et la suppression
// edit.php et delete.php (update et delete)
// Exemple du edit.php