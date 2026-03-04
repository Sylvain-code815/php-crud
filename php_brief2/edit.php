<?php

require 'config.php';

session_start();


// Récupération des données, envoi dans messages.txt, session de confirmation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["prenom"] ?? "");
    $message = trim($_POST["date_naissance"] ?? "");

    if (!empty($nom) && !empty($email) && !empty($message)) {
        $ligne = "nom: $nom | prenom: $email | date_naissance: $message";
        // Ici faire un update
        $_SESSION["confirmation"] = "Votre modification a bien été prise en compte !";
    } else {
        $erreur = "Veuillez remplir tous les champs correctement.";
    }
}

if(!isset($_GET['id'])){
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];

// Requête SQL pour récupérer les données de l'auteur à modifier
// SELECT FROM auteur avec filtrage par l'id

// if est-ce que la méthod post a été soumise
// faire l'insertion avec $post
// update des données avec une requête SQL

?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

<?php
if (isset($_SESSION["confirmation"])) {
    echo "<p>" . $_SESSION["confirmation"] . "</p>";
    unset($_SESSION["confirmation"]);
}
if (isset($erreur)) echo "<p>$erreur</p>";
?>

<form method="POST" action="AddBook.php">
    <label for="nom">Nom :
        <input type="text" name="nom">
    </label>
    <label for="prenom">Prenom :
        <input type="text" name="prenom">
    </label>
    <label for="date_naissance">Date de naissance :
        <input type="text" name="date_naissance">
    </label>
    <button type="submit">Envoyer</button>
</form>

<a>
    <button onclick="window.location.reload(true)">Effacer</button>
</a>

<a href="index.php">
    <button">Retourner à l'accueil</button>
</a>

</body>
</html>
