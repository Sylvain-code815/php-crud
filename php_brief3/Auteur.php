<?php

// Mettre les fonctions ajouter, update, modifier, puis appeler la fonction sur la page
// Faire avec SETTER et tout

require "Database.php";
class Auteur
{
    // Propriétés privées
    private $pdo;
    private $id_auteur ,$nom, $prenom, $date_naissance; // On les utilise via la bdd, pas besoin d'avoir accès, ils ne vont pas passer par la class auteur, il faut les appeler dans la class auteur

    public static function withId($id)
    {
        $instance = new Auteur();
    }

    protected function loadById($id)
    {
        $result = $this->pdo->query("SELECT * FROM auteur WHERE id_auteur = $id");

    }

    public function __construct($nom = null, $prenom = null, $date_naissance = null){
        // Retourne l'instance de la bdd
        $this->pdo = Database::getInstance()->getConnection();
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->date_naissance = $date_naissance;
    }

    // Liste des auteurs
    // @return array : Tableau associatif contenant la liste des auteurs
    public function getAuteur(){

        // Exécution de la requête
        $stmt = $this->pdo->query("SELECT * FROM auteur");
        // Return des données (un tableau associatif)
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mes setters

    public function setAuteurId($id){
        $this->id_auteur = $id;
    }
    public function setNom($nom){
        $this->nom = $nom;
    }
    public function setPrenom($prenom){
        $this->prenom = $prenom;
    }
    public function setDateNaissance($date){
        $this->date_naissance = $date;
    }

    // Ajouter un auteur
    public function createAuteur(){
        $stmt = $this->pdo->prepare("INSERT INTO auteur (nom, prenom, date_naissance) VALUES (?, ?, ?)");
        return $stmt->execute([$this->nom, $this->prenom, $this->date_naissance]);
    }

    // Modifier un auteur
    public function updateAuteur(){
        $stmt = $this->pdo->prepare("UPDATE auteur SET nom = ?, prenom = ?, date_naissance = ? WHERE id_auteur = ?");
        return $stmt->execute([$this->nom, $this->prenom, $this->date_naissance, $this->id_auteur]);
    }

    //Supprimer un auteur
    public function deleteAuteur(){
        $stmt = $this->pdo->prepare("DELETE FROM auteur WHERE id_auteur = ?");
        return $stmt->execute([$this->id_auteur]);
    }
}