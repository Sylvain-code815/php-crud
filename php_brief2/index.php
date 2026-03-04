<!--Créer une base de données avec une table produits (id, nom, prix, stock).-->
<!--Créer une page permettant d’ajouter un produit.-->
<!--Afficher la liste des produits sous forme de tableau.-->
<!--Ajouter la possibilité de modifier et supprimer un produit.-->
<!--Sécuriser les requêtes avec des requêtes préparées.-->

<?php
// Importation du fichier de config
require 'config.php';

// Insertion de données avec une une requête préparée
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $stmt = $pdo->prepare('INSERT INTO auteur (nom, prenom, date_naissance) VALUES(?, ?, ?)');
    $stmt->execute([$_POST['nom'], $_POST['prenom'], $_POST['date_naissance']]); 
}


    // Préparation de la requête
    $query = "SELECT * FROM auteur";

    // Exécution de la requête
    $stmt = $pdo->query($query);

    // Récupération des données (un tableau associatif)
    $auteur = $stmt->fetchAll(PDO::FETCH_ASSOC);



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
                        >Supprimer</a>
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
    
    <a href="AddBook.php">
        <button>Ajouter un truc</button>
    </a>
    <!--          Faire un bouton pour supprimer je crois  -->

</body>
</html>