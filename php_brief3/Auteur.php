<?php

// Mettre les fonctions ajouter, update, modifier, puis appeler la fonction sur la page
// Faire avec SETTER et tout

require "Database.php";
class Auteur
{
    // Propriétés privées
    private $pdo;
    private $id_auteur ,$nom, $prenom, $date_naissance; // On les utilise via la bdd, pas besoin d'avoir accès, ils ne vont pas passer par la class auteur, il faut les appeler dans la class auteur

    public function __construct($nom = null, $prenom = null, $date_naissance = null, $id_auteur = null){
        // Retourne l'instance de la bdd
        $this->pdo = Database::getInstance()->getConnection();
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->date_naissance = $date_naissance;
        $this->id_auteur = $id_auteur;
    }

    public static function withId($id)
    {
        $instance = new Auteur();
        $instance->loadById($id);
        return $instance;
    }

    // Liste des auteurs
    // @return array : Tableau associatif contenant la liste des auteurs
    public static function getAuteurs(){

        // : accède à une méthode static
        $pdo = Database::getInstance()->getConnection();
        // Exécution de la requête
        $stmt = $pdo->query("SELECT * FROM auteur");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $auteurs = array();
        foreach($results as $result){
            $auteur = new Auteur( $result['nom'], $result['prenom'], $result['date_naissance'], $result['id_auteur']);
            array_push($auteurs, $auteur);
        }
        return $auteurs;
        // Return des données (un tableau associatif)
//        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    protected function loadById($id)
    {
        // Permet de dire au serveur qu'on accepte uniquement les données que l'on souhaite
        $stmt = $this->pdo->prepare("SELECT * FROM auteur WHERE id_auteur = :id");
        $stmt->execute(['id' => $id]);
//        $query = $this->pdo->query("SELECT * FROM auteur WHERE id_auteur = $id");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->fill($result);
    }

    protected function fill(array $row)
    {
        $this->id_auteur = $row["id_auteur"];
        $this->nom = $row["nom"];
        $this->prenom = $row["prenom"];
        $this->date_naissance = $row["date_naissance"];
    }

    public function getId(){
        return $this->id_auteur;
    }

    public function getNom(){
        return $this->nom;
    }

    public function getPrenom(){
        return $this->prenom;
    }

    public function getDateNaissance(){
        return $this->date_naissance;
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

    public function setDateNaissance($date_naissance){
        $this->date_naissance = $date_naissance;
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