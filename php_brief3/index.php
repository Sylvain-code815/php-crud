<?php

require_once 'Auteur.php';

// Insertion de données avec une une requête préparée
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = $pdo->prepare("INSERT INTO auteur (nom, prenom, date_naissance) VALUES(?, ?, ?)");
    $stmt->execute([$_POST['nom'], $_POST['prenom'], $_POST['date_naissance']]);
}

$auteurObject = new Auteur("Laurent", "Sylvain", "18041998");

// Lister les auteurs
$auteur = $auteurObject->getAuteur();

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
                <td>
                    <a href="edit.php?id=<?= $a['id_auteur']?>">Modifier</a>
                </td>
                <td>
                    <a href="delete.php?id=<?= $a['id_auteur']?>"
                       onclick="return confirm('Voulez-vous supprimer cet auteur ?');">
                        >Supprimer
                    </a>
                </td>
            </tr>

        <?php
        endforeach;
        ?>

        </tbody>
    </table>

<?php else: ?>
    <p>Aucun auteur</p>
<?php endif; ?>

<a href="AddAuteur.php">
    <button>Ajouter un truc</button>
</a>

</body>
</html>

