<?php

// Représente une voiture avec ses caractéristiques (marque, modèle, année et l'état)
class Voiture {
    
    // Propriétés privées : l'encapsulation
    // Ces propriétés privées ne sont accessibles que depuis l'intérieur de la classe voiture
    private $marque;
    private $modele;
    private $annee;
    private $etat; // par défaut, une voiture peut être en panne

    // Constructeur
    // Méthode appelée automatiquement quand on instancie une nouvelle voiture
    // C'est le plan de construction d'une voiture
    // Il permet d'accéder aux propriétés et aux méthodes (=fonction) de l'objet en cours
    public function __construct($marque, $modele, $annee, $etat = "en panne") { // Par défaut en panne
        $this->marque = $marque;
        $this->modele = $modele;
        $this->annee = $annee;
        $this->etat = $etat;
    }
    
    // Les getters
    // Ils permettent de lire les propriétés privées même en dehors de la classe
    
    //Getter pour la marque
    public function getMarque() {
        return $this->marque; // retour de l'instance, de l'objet marque qui sort du moulage
    }
    
    public function getmodele() {
        return $this->modele; // retour de l'instance, de la valeur en cours, de l'objet marque
    }
    
    public function getannee() {
        return $this->annee; // retour de l'instance, de la valeur en cours, de l'objet marque
    }
    
    public function getetat() {
        return $this->etat; // retour de l'instance, de la valeur en cours, de l'objet marque
    }

    // Les SETTERS
// Méthodes publiques qui permettent de modifier une propriété privée
// Il est possible d'y ajouter une validation

    public function setEtat($nouvelEtat){
        $this->etat = $nouvelEtat;
    }
    
    // Méthode pour afficher les caractéristiques de la voiture
    public function afficherDetails(){
        echo "Voiture : " . $this->marque . " " . $this->modele . " (" . $this->annee . ") - " . $this->etat;
    }
}

// Représente un mécano qui peut réparer une voiture
Class Mecanicien {
    // Propriété privée : nom,
    private $nom;
    
    public function __construct($nom) {
        $this->nom = $nom;
    }
    
    // Méthode avec le type hinting (préciser le type d'un paramètre)
    // Si le type n'est pas bon, c'est une erreur
    // C'est le setter (car modifie une propriété) de Voiture
    public function reparerVoiture(Voiture $voiture) {
        echo "Le mécano " . $this->nom . " répare la voiture...<br>";
        $voiture->setEtat("réparée");
    }
    
    // GETTER pour afficher le nom du mecano
    public function getNom() {
        return $this->nom;
    }
}

// EXEMPLES

// Création d'une voiture (en panne)
$maVoiture = new voiture("Renault", "Break", "2018");

// Afficher la marque de ma voiture
echo ($maVoiture->getMarque());
echo "<br>";


// Réparer ma voiture
//$maVoiture->setEtat("Réparée");
echo ($maVoiture->getetat());
echo "<br>";

// Afficher les détails de ma Voiture
$maVoiture->afficherDetails();

// Création d'un mécano
$monMecano = new Mecanicien("Olivier de Carglass <br>");
echo $monMecano->getNom() . "<br>";

// Le mécano répare ma voiture
$monMecano->reparerVoiture($maVoiture);

// Affichage des détails de la voiture
$maVoiture->afficherDetails();