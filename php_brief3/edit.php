<?php

session_start();
require_once 'Auteur.php';
$id = $_GET['id'] ?? null;
// objet pleinement instancié avec toutes ses infos
// = qui défini l'objet $auteur
$auteur = Auteur::withId($_GET["id"]);

// Modification
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $date_naissance = trim($_POST["date_naissance"] ?? "");

    if (!empty($nom) && !empty($prenom) && !empty($date_naissance)) {
        // -> = appartient à l'objet (la class)
        $auteur->setNom($nom);
        $auteur->setPrenom($prenom);
        $auteur->setDateNaissance($date_naissance);
        $auteur->updateAuteur();
//        $nouvelAuteur = new Auteur($nom, $prenom, $date_naissance);
//        $nouvelAuteur->setAuteurId($id); // à optimiser, instancier l'auteur à partir d'un id, utiliser un service pour récupérer l'id
        if ($auteur->updateAuteur()){
            $_SESSION["confirmation"] = "Votre modification a bien été prise en compte !";
            header("Location: index.php");
            exit();
        }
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

<form method="POST" action="edit.php?id=<?= $_GET['id'] ?>">
    <label for="nom">Nom :
        <input type="text" name="nom" value="<?php echo htmlspecialchars($auteur->getNom()) ?>">
    </label>
    <label for="prenom">Prenom :
        <input type="text" name="prenom" value="<?php echo htmlspecialchars($auteur->getPrenom()) ?>">
    </label>
    <label for="date_naissance">Date de naissance :
        <input type="text" name="date_naissance" value="<?php echo htmlspecialchars($auteur->getDateNaissance()) ?>">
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

