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

// Préparation de la requête
$query = "SELECT * FROM auteur";

// Exécution de la requête
$stmt = $pdo->query($query);

// Récupération des données (un tableau associatif)
$auteur = $stmt->fetchAll(PDO::FETCH_ASSOC);

// var_dump($auteur); // Correction du point en underscore
// print_r($auteur);

?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Liste des auteurs</title>
</head>
<body>

<?php
if (!empty($auteur)):
    ?>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Date de naissance</th>
        </tr>
        </thead>

        <tbody>

        <?php
        foreach($auteur as $a):
            ?>

            <tr>
                <td><?= $a['id_auteur']?></td>
                <td><?= $a['nom']?></td>
                <td><?= $a['prenom']?></td>
                <td><?= $a['date_naissance']?></td>
            </tr>

        <?php
        endforeach;
        ?>

        </tbody>
    </table>

<?php else: ?>
    <p>Aucun auteur</p>
<?php endif; ?>

</body>
</html>