
<?php
    class Toto{
        //Les attributs

        public $somme;
        public $taux;
        public $rest ;
        public $retraite;
        public $interet;
        
        public function __construct($somme = 2000)
        {
            $this->rest = $somme/1000;
            $this->somme = $somme;
            $this->taux = $somme + 2500;
            $this->retraite = $somme - 500;
            $this->interet = $this->taux*$this->somme/100 + $this->somme;
        }
        public function affiche()
        {
            echo"Compte | somme :".$this->somme."|taux : ".$this->rest."<BR><BR>";
        }
        public function depot()
        {
            echo"Après le dépot nous avons :".$this->taux."<BR><BR>";
        }
        public function retrait(){
            if($this->retraite <= 0 ){
                echo"Votre solde est insuffisant !! ";
                exit();
            }else{
                echo "Après retrait vous avez :".$this->retraite."<BR><BR>";
            }
        }
        public function terre()
        {
            echo"Vous avez un tot d'interet de : ".$this->interet."<BR><BR>"; 
        }
    }


    class Form{
        public $long;
        public $larg;
        public $rayon;
        public function __construct($long,$larg ,$rayon){
            $this->long = $long;
            $this->larg = $larg;
            $this->rayon = $rayon;

        }
    }

    class Rectangle extends Form{
        public $aire;
        public function __construct($long= 4,$larg= 4){
            $this->aire = $long*$larg;
        }
        function aire()
        {
            echo"L'aire de votre carré est :".$this->aire."<BR><BR> ";        
        }

    }

    class Cercle extends Form{
        public $perimetre;
        public function __construct($rayon=3){
            $this->perimetre = $rayon *2*3.14;
        }
        public function perimetre(){
            echo"Le périmetre de ce cercle est : ".$this->perimetre;
        }
    }

    $compte = new Toto();
    $compte->affiche();
    $compte->depot();
    $compte->retrait();
    $compte->terre();

    $forme = new Rectangle();
    $forme->aire();

    $cercle = new Cercle();
    $cercle->perimetre();

?>