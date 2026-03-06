<?php

session_start();
require 'config.php';
$id = $_GET['id'];

// Je récup les données actuelles
$stmt = $pdo->prepare("SELECT * FROM auteur WHERE id_auteur = ?");
$stmt->execute([$id]);
$a = $stmt->fetch(PDO::FETCH_ASSOC);

// Modification
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    var_dump($_POST);
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $date_naissance = trim($_POST["date_naissance"] ?? "");

    if (!empty($nom) && !empty($prenom) && !empty($date_naissance)) {
        $update = $pdo->prepare("UPDATE auteur SET nom = ?, prenom = ?, date_naissance = ? WHERE id_auteur = ?");
        $update->execute([$nom, $prenom, $date_naissance, $id]);
        $_SESSION["confirmation"] = "Votre modification a bien été prise en compte !";
        header("Location: index.php");
        exit();
    } else {
        $erreur = "Veuillez remplir tous les champs correctement.";
    }
}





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

<form method="POST" action="edit.php?id=<?= $_GET['id'] ?>">
    <label for="nom">Nom :
        <input type="text" name="nom" value="<?php echo htmlspecialchars($a['nom']) ?>">
    </label>
    <label for="prenom">Prenom :
        <input type="text" name="prenom" value="<?php echo htmlspecialchars($a['prenom']) ?>">>
    </label>
    <label for="date_naissance">Date de naissance :
        <input type="text" name="date_naissance" value="<?php echo htmlspecialchars($a['date_naissance']) ?>">>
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
