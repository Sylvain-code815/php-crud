<?php

session_start();
require 'config.php';
//$_SESSION["newsession"]=$value;

// Récupération des données, envoi dans messages.txt, session de confirmation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $date_naissance = trim($_POST["date_naissance"] ?? "");

    if (!empty($nom) && !empty($prenom) && !empty($date_naissance)) {
        $stmt = $pdo->prepare("INSERT INTO auteur (nom, prenom, date_naissance) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $prenom, $date_naissance]);
        $_SESSION["confirmation"] = "Votre ajout a bien été effectué !";
        header("Location: index.php");
        exit();
    } else {
        $erreur = "Veuillez remplir tous les champs correctement.";
    }
}


?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ajouter un truc</title>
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
        <button>Retourner à l'accueil</button>
    </a>

</body>
</html>
