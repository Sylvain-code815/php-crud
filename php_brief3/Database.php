<?php

// Permet de se connecter à la bdd
// Simplification de l'utilisation de PDO
// Bien gérer les ressources (pattern Singleton)

class Database
{
    // Propriété privée : instance unique de la connexion à la bdd
    private static $instance = null;

    // Propriété privée pour PDO
    private $pdo;

    // Constructeur privé (ne peut être appelé qu'une seule fois)
    private function __construct(){
        $host = "localhost";
        $dbname = "php_cours";
        $username = "root";
        $password = "";

        try {
            // Création d'une instance PDO
            $this->pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            // Configuration de PDO en cas d'exception
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    // Permet de se connecter à la bdd
    public static function getInstance(){
        if (self::$instance == null){
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Pour faire une requête
    public function getConnection(){
        // Retourne l'objet pdo pour faire des requêtes
        return $this->pdo;
    }
}

// Exemple pour appeler cette classe (récupérer l'accès à PDO)
//$pdo = Database::getInstance()->getConnection();