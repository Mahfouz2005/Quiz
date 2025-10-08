


<?php

// Classe mère : Vehicule
abstract class Vehicule {
    protected string $marque;
    protected string $modele;
    protected int $annee;
    protected bool $disponible = true;

    public function __construct(string $marque, string $modele, int $annee) {
        $this->marque = $marque;
        $this->modele = $modele;
        $this->annee = $annee;
    }

    public function estDisponible(): bool {
        return $this->disponible;
    }

    public function louer(): void {
        $this->disponible = false;
    }

    public function retourner(): void {
        $this->disponible = true;
    }

    // Méthode polymorphe
    abstract public function afficherInfos(): string;
}

// Classe fille : Voiture
class Voiture extends Vehicule {
    private int $nbPortes;

    public function __construct(string $marque, string $modele, int $annee, int $nbPortes) {
        parent::__construct($marque, $modele, $annee);
        $this->nbPortes = $nbPortes;
    }

    public function afficherInfos(): string {
        return "Voiture : {$this->marque} {$this->modele} ({$this->annee}), Portes : {$this->nbPortes}";
    }
}

// Classe fille : Camion
class Camion extends Vehicule {
    private float $chargeMax;

    public function __construct(string $marque, string $modele, int $annee, float $chargeMax) {
        parent::__construct($marque, $modele, $annee);
        $this->chargeMax = $chargeMax;
    }

    public function afficherInfos(): string {
        return "Camion : {$this->marque} {$this->modele} ({$this->annee}), Charge max : {$this->chargeMax} tonnes";
    }
}

// Classe Client
class Client {
    private string $nom;
    private string $email;

    public function __construct(string $nom, string $email) {
        $this->nom = $nom;
        $this->email = $email;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getEmail(): string {
        return $this->email;
    }
}

// Classe Location (association entre Client et Vehicule)
class Location {
    private Client $client;
    private Vehicule $vehicule;
    private string $dateDebut;
    private string $dateFin;

    public function __construct(Client $client, Vehicule $vehicule, string $dateDebut, string $dateFin) {
        if (!$vehicule->estDisponible()) {
            throw new Exception("Ce véhicule n'est pas disponible !");
        }
        $this->client = $client;
        $this->vehicule = $vehicule;
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;

        // Le véhicule est marqué comme loué
        $this->vehicule->louer();
    }

    public function afficherDetails(): string {
        return "Location : " . $this->client->getNom() .
            " a loué " . $this->vehicule->afficherInfos() .
            " du {$this->dateDebut} au {$this->dateFin}.";
    }
}

// =========================
// Simulation
// =========================

// Création de quelques véhicules
$voiture = new Voiture("Toyota", "Yaris", 2021, 5);
$camion = new Camion("Volvo", "FH16", 2019, 20);

// Création d'un client
$client1 = new Client("Alice Dupont", "alice@example.com");

// Alice loue une voiture
try {
    $location1 = new Location($client1, $voiture, "2025-09-22", "2025-09-28");
    echo $location1->afficherDetails() . "<br>";
} catch (Exception $e) {
    echo $e->getMessage();
}

// Si un autre client veut la même voiture avant qu'elle soit retournée
$client2 = new Client("Bob Martin", "bob@example.com");
try {
    $location2 = new Location($client2, $voiture, "2025-09-23", "2025-09-25");
    echo $location2->afficherDetails();
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
?>