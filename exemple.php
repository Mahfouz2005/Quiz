<?php

class Animaux{

    protected $nom;
    protected $race;
    public function __construct(string $nom,string $race){
        $this->nom=$nom;
        $this->race=$race;
    }
    
    public function crie(): string {
        return"Animal :{$this->nom} {$this->race}";
    }
}

class chien extends Animaux{
    private $taille;
    public function __construct(string $nom,string $race,float $taille){
        parent::__construct( $nom, $race);
        $this->taille=$taille;
    }
    public function crie() : string{
        return"Votre chien est :{$this->nom} de race = {$this->race} avec une taille de {$this->taille}";
    }
}

class chat extends Animaux{

private $taille;
public function __construct(string $nom,string $race,float $taille){
    parent::__construct( $nom, $race);
    $this->taille=$taille;
}

public function crie() : string {
    return"Votre chat est :{$this->nom} de race = {$this->race} avec une taille de {$this->taille}";
}
}

$entrer = [
    new chien('pipo','Berger Allmand',1.01),
    new chat('lolo','Chat chinois',0.5),
    new chien('tolo','Berger Russe',1.1),
    new chat('loto','Chat Africain',0.2),
];

//Affichage 

foreach($entrer as $an){
    echo $an->crie(). "<br>";
}

?>
<?php
//Exemple 2.

class Compte {
    private $numero;
    private $solde;

    public function __construct($numero, $soldeInitial = 0) {
        $this->numero = $numero;
        $this->solde = $soldeInitial;
    }

    public function getNumero() {
        return $this->numero;
    }

    public function getSolde() {
        return $this->solde;
    }

    public function deposer($montant) {
        if ($montant > 0) {
            $this->solde += $montant;
        } else {
            echo "Montant invalide.<br>";
        }
    }

    public function retirer($montant) {
        if ($montant > 0 && $montant <= $this->solde) {
            $this->solde -= $montant;
        } else {
            echo "Retrait impossible.<br>";
        }
    }

    // 👉 Nouvelle méthode
    public function afficherInfos() {
        echo "Numéro du compte : " . $this->numero . "<br>";
        echo "Solde actuel : " . $this->solde . " FCFA<br>";
    }
}
$c1 = new Compte("CPT-001", 1000);
$c1->afficherInfos(); // Numéro : CPT-001, Solde : 1000 FCFA

$c1->deposer(500);
$c1->afficherInfos(); // Numéro : CPT-001, Solde : 1500 FCFA

$c1->retirer(300);
$c1->afficherInfos(); // Numéro : CPT-001, Solde : 1200 FCFA

?>