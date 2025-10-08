<!DOCTYPE PHP>
<html>
	<head>
		
	</head>
	<body>
		<?php
			$a = "Bonjour à tous" ; 
			$b = "Aujourd'hui est la veille de la fête de quelque chose " ;
			echo $a. "!\n ". $b ;
			?>
			<br>
			
			<?php
				$nom = "Toto" ;
				$age = 21 ;
				$majorite = ($age >= 2) ? "Majeur" : "Mineur" ;
				echo "<BR><BR>Bonjour ", $nom, ".<BR><BR> Vous êtes ", $majorite, "<BR>" ;
			?>

<h1> Tableaux </h1>		
<h2> Tableaux </h2>	
<?php
	$jours = array() ;
	$jours[0] = "Lundi" ;
	$jours[1]	= "Mardi" ;
	$jours[].= "Mercredi" ;
	$joursOuvrables = array("Lundi", "Mardi", "Mercredi", "Jeudi",
	"Vendredi", "Samedi") ;
	echo $jours[0], " ", $jours[1], " ", $jours[2], " ", sizeof($jours), "<BR>" ;  
	print("Mes jours ouvrables sont : ") ;
	print_r($joursOuvrables) ;
?>
<h2> Tableaux associatifs </h2>		
		<?php 
		$dep =array() ;
		$dep["Alibori"] = 1 ;
		$dep["Atacora"] = 2 ;
		$dep["Atlantique"] = 3 ;
		$dep["Borgou"] = "C'est le département de Naissance de Zosset <BR>" ;
		$dep["Collines"] = 5 ;
		$dep["Couffo"] = 6 ;
		$dep["Donga"] = 7 ;
		$dep["Littoral"] = 8 ;
		$dep["Mono"] = 9 ;
		$dep["Oueme"] = "C'est le département d'origine de Josephine, Enock, Pascal, Jean-Michel <BR>";  ;
		$dep["Plateau"] = 11 ;
		$dep["Zou"] = 12 ;
		
		echo "Borgou : ", $dep["Borgou"],  "<BR>" ;
		echo "Oueme : ".$dep["Oueme"],  "<BR>" ;
		print("<BR>Mes départements sont : ") ;
		print_r($dep) ;
		?>

<h1> Structures Conditionnelles </h1>		
En fonction de votre moyenne, vous avez la mention :
<?php
$moy = 17 ;

if($moy < 10)
	$mention = "insuffisante" ;
else // moy >= 10
{
	if($moy < 12)
		$mention = "Passable" ;
	else 
	{
		if($moy < 14)
			$mention = "Abien" ;
		else 
		{
			if($moy < 16)
				$mention = "Bien" ;
			else 
			{
					if($moy < 18)
						$mention = "TBien" ;
					else 
					{
						$mention = "Excellente" ;	
					}

			}

		}

	}

}

echo $mention ;
?>

<h1> Structures itératives </h1>		

Utilisation de la boucle while pour afficher des lignes <BR>
<?php
	$i = 1 ;
	$n = 15 ;
	while ($i <= $n)
	{
		echo "ligne n°", $i, "<BR>";
		$i = $i + 1 ;
	}
?>

<h1> Strucutres itératives et tableaux </h1>		

<table border=1>
	<tr>
		<td> 
			<?php echo $i ;?>
		</td>
		<td> 
			<?php echo ($i+1) ;?>
		</td>
	<tr>
</table>
<BR>

<?php
// Affichage d'un tableau
	echo "<table border=1>" ;
	// Affichage d'une ligne
	echo "<tr>" ;
	$i = 1 ;
	while( $i <= 10)
	{
		// Affichage des colonnes
		echo "<td>" ;
		echo $i ;
		echo "</td>" ;
		$i = $i + 1 ;
	}
	echo "</tr>" ;

	echo "</table>" ;
?>

<BR>

<?php
// Affichage d'un tableau
	echo "<table border=1>" ;
	$i = 1 ;
	while ($i <= 10)
	// Affichage des lignes
	{
		echo "<tr>" ;
		$j = 1 ;
		while( $j <= 10)
		{
			// Affichage des colonnes
			echo "<td>" ;
			echo $i*$j ;
			echo "</td>" ;
			$j = $j + 1 ;
		}
		echo "</tr>" ;
		$i = $i + 1 ;
	}

	echo "</table>" ;
?>

<BR>
<BR>

<h1> Fonctions  </h1>		
<?php
	echo "<B><BR><BR>Un exemple de fonction qui ne retourne aucun résultat :<BR></B>" ;
	// Etape 1 : on définit la fonction
	function helloWord() 
	{ 
		print ("Bonjour à tout le monde !<BR>")  ;
	}
	// Etape 2 : on l'utilise 
	helloWord() ;

	//phpinfo() ;
	
	echo "<B><BR><BR>Un exemple de fonction qui retourne un résultat :<BR></B>" ;
	// Etape 1 : on définit la fonction
	function bonjour()
	{
		return "Une autre manière de dire bonjour ! <BR>" ;
	}
	// Etape 2 : on l'utilise 
	echo bonjour() ;
	// toto = bonjour() ;
	// echo toto ;

	echo "<BR><BR><B>Un exemple de fonction qui reçoit un argument :<BR></B>" ;
	// Etape 1 : on définit la fonction
	function direBonjourPoliment($nom, $prenom)
	{
		$toto = "Bonjour ".$nom." ".$prenom.". Aujourd'hui l'Amérique choisit son président. <BR>" ;
		echo $toto ;
	}
	// Etape 2 : on l'utilise 
	direBonjourPoliment("Sandwitch", "Poulet") ;
	$name = "HOUEGBAN" ;
	$surname = "Gracia" ;
	direBonjourPoliment($name, $surname) ;

	echo "<BR><BR><B>Un exemple de fonction qui change la valeur d'un argument :<BR></B>" ;

	echo " Le nom est : ".$name."<BR>" ;

	// Etape 1 : on définit la fonction
	function changeNom1($nom)
	{
		$nom = "HOUEGBAN Gracia" ;
	}
	changeNom1($name) ;
	echo " Après une transmission par valeur, le nom est maintenant : ".$name ;
	
	function changeNom2(&$nom)
	{
		$nom = "HOUEGBAN Gracia" ;
	}

	// Etape 2 : on l'utilise 
	changeNom2($name) ;
	echo " <BR>Après une transmission par adresse, le nom est maintenant : ".$name ;
?>

<h1> Les fichiers  </h1>		
Pour manipuler les fichiers, nous devons respecter les étapes suivantes :
<ol>
	<li> Ouvrir le fichier. </li>
	<li> Lire ou écrire dans le fichier. </li>
	<li> Fermer le fichier. </li>
</ol>

<?php
	// Etape 1 : Ouverture d'un fichier
	$pointeurFichier = fopen("hymne.txt", "r") ;

	// Etape 2 : lecture du fichier

	//  Etape 3 : Fermeture d'un fichier
	fclose($pointeurFichier);

	// Afficher le contenu du fichier
?>


<h1> Création des objets  </h1>		
<?php
	class Personne
	{
		/*******************************************************
		Attributs 
		********************************************************/
		// Variables d'instances
		private $nom ;
		private $prenom ;
		private $age ;
		private $sexe ;
		private $lieuNaiss ;

		// Création de la variable de classe nbrPersonne
		private static $nbrPersonne = 0 ;
		/*******************************************************
		Methodes 
		********************************************************/
		// 1 - Constructeurs
		public function __construct($nom, $prenom, $age, $sexe, $lieuNaiss)
		{
			$this->nom = $nom ;
			$this->prenom = $prenom ;
			$this->age = $age ;
			$this->sexe = $sexe ;
			$this->lieuNaiss = $lieuNaiss ;

			// Création d'une nouvelle personne
			self::$nbrPersonne ++ ;
		} 


		public function __clone()
		{
		    self::$nbrPersonne++;
		}

		public function __destruct()
		{
			echo "Destruction d'une instance de personne<BR>" ;
			self::$nbrPersonne--;
		}

		/* 2 - transformer en chaîne de caractères 
		Construit une représentation d'une personne sous la forme d'une chaîne de caractères
		"Cette personne est :
			nom 		= $this->nom
			prenom 		= $this->prenom
			age 		= $this->age
			sexe 		= $this->sexe
			lieuNaiss 	= $this->lieuNaiss
		"		
		*/
		function toString()
		{
			$rslt = "Cette personne est :" ;
			$rslt = $rslt."<BR>    nom 		= ".$this->nom; 
			$rslt = $rslt."<BR>    prenom 		= ".$this->prenom; 
			$rslt = $rslt."<BR>    age 		= ".$this->age; 
			$rslt = $rslt."<BR>    sexe 		= ".$this->sexe; 
			$rslt = $rslt."<BR>    lieuNaiss 		= ".$this->lieuNaiss; 

			return $rslt ;
		}

		function toString2()
		{
			$rslt = "Cette personne est :" ;
			$rslt = $rslt."<table align=center>" ;
			$rslt = $rslt."<tr><td> Nom </td><td>:</td> <td>".$this->nom."</td></tr>"; 
			$rslt = $rslt."<tr><td> Prénom </td><td>:</td> <td>".$this->prenom."</td></tr>"; 
			$rslt = $rslt."<tr><td> Age </td><td>:</td> <td>".$this->age."</td><tr>";
			$rslt = $rslt."<tr><td> Sexe </td><td>:</td> <td>".$this->sexe."</td></tr>"; 
			$rslt = $rslt."<tr><td> Lieu de naissance </td><td>:</td> <td>".$this->lieuNaiss."</td></tr>" ;
			$rslt = $rslt."</table>";
			return $rslt ;
		}

		// 3 - Setters
		function setNom($nom) {$this->nom = $nom ; } 
		function setPrenom($prenom) {$this->prenom = $prenom ; } 
		function setAge($age) {$this->age = $age ; } 
		function setSexe($sexe) {$this->sexe = $sexe ; } 
		function setLieuNaiss($lieuNaiss) {$this->lieuNaiss = $lieuNaiss;} 
		// 4 - Getters
		function getNom() { return $this->nom ; } 
		function getPrenom() {return $this->prenom ; } 
		function getAge() {return $this->age ; } 
		function getSexe() {return $this->sexe ; } 
		function getLieuNaiss() {return $this->lieuNaiss ; }

		
		static function getNbrPersonne() {return self::$nbrPersonne ;} 

		// 5 - Autres méthodes
		function manger() { return " Je mange ! "; }
		function naitre() { return " Je viens de naitre ! "; }

	}	
	// Instanciation d'une Personne
	$yannick = new Personne("Atindehou", "Mêton Mêton", 007, "M", "Bouaké") ;

	// Affichage par la fonction d'urgence
	print_r($yannick) ;

	echo "<BR><BR>".$yannick->toString() ;
	echo "<BR><BR>".$yannick->toString2() ;

	echo "<BR><BR>".$yannick->manger() ;
?>

<?php
	class Musicien extends Personne
	{
		/* ATTRIBUTS */
		/* METHODES */
		function __construct() {}

		function jouer() { print("<BR>Musicien : je joue d'un instrument.") ;}	

	}
	// Instanciation d'un musicien
	$tohon = new Musicien() ;
	// Faire jouer Tohon
	$tohon->jouer() ;
	class Guitariste extends Musicien
	{
		/* ATTRIBUTS */
		/* METHODES */
		function __construct() {}

		function jouer() { print("<BR>Guitariste : je joue de la guitare.") ;}
	}
	class Pianiste extends Musicien
	{
		/* ATRIBUTS */
		/* METHODES */
		function __construct() {}

		function jouer() { print("<BR>Pianiste : je joue du piano.") ;}
	}
	class Bassiste extends Musicien
	{
		/* ATRIBUTS */
		/* METHODES */
		function __construct() {}

		function jouer() { print("<BR>Bassiste : je joue de la basse.") ;}
	}

	$kassav = new Bassiste() ;
	$kassav->jouer() ;

	// Utilisation du polymorphiste
	$orchestre = array(new Musicien(), new Guitariste(), new Pianiste(), new Bassiste()) ;
	//print_r($orchestre) ;

	// Faisons jouer tout l'orchestre, sans vraiment différencier la catégorie de muicien qui joue réellement : utilisons donc le polymorphisme.
	$i = 0 ;
	while ($i < sizeof($orchestre))
	{
		$orchestre[$i]->jouer() ;
		$i++ ;
	}



	// Si tout va bien, on peut continuer

	// On récupère tout le contenu de la table Personne
	$reponse = $bdd->query('SELECT * FROM Personne');

	// On affiche chaque entrée une à une
	while ($donnees = $reponse->fetch())
	{
	
	   echo "<p>" ;
	   	foreach ($donnees as $key => $value) {
	   	echo "key ".$key."=> ".$value."<br>" ;
	   	}
		echo "</p>" ;
	
	}

	// On insert des données dans la table Personne
	$insert = "INSERT INTO Personne(nom, prenom, age, sexe, id, lieuNaiss) VALUES ('ADOUKPE', 'Arthur22', 'athur.adoukpe@gmail.com', 23, 04, 'M')" ;
	$result = $bdd->exec($insert) ;
	//$bdd->execute($result) ;

	$reponse->closeCursor(); // Termine le traitement de la requête

?>
<h1> Révision tableau </h1>
<?php
	$mesVilles = array(
		"Parakou" => "Bella",
		"Porto Novo" => "Fiesta",
		"Cotonou" => "Hamonieuse",
	) ;

	foreach ($mesVilles as $attribut => $value) {
		echo "La ville est ".$attribut.". Je la trouve ".$value. ".<BR>" ;
	}

	$charaf = new Personne("Toto", "tata", 18, 'M', "CotoBella") ;
	$justin = $charaf ;

	echo "<BR><BR>Voici le nombre de personne crée dans le programme ".Personne::getNbrPersonne()."<BR><BR>" ; 

/*
class PersonneManager
{
	private $_db; // Instance de PDO.

	public function __construct($db)
	{
		$this->setDb($db);
	}

	public function add(Personne $perso)
	{
		// Préparation de la requête d'insertion.
		// Assignation des valeurs pour le nom, la force, les dégâts, l'expérience et le niveau du personnage.
		// Exécution de la requête.
	}

	public function delete(Personne $perso)
	{
		// Exécute une requête de type DELETE.
	}

	public function get($id)
	{
		// Exécute une requête de type SELECT avec une clause WHERE, et retourne un objet Personnage.
	}

	public function getList()
	{
		// Retourne la liste de tous les personnages.
	}

	public function update(Personne $perso)
	{
		// Prépare une requête de type UPDATE.
		// Assignation des valeurs à la requête.
		// Exécution de la requête.
	}

	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}*/
?>


</body>
</html>