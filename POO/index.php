<?php
class User{
public $name;

function getUser(){
    echo "Je m'appele : $this->name";
}
}
$myname= new User();
echo $myname->name = "Wariss";
echo "\n";
$myname -> getUser();

class Personne {
    public $name;
    public $age;
    public $year;
        public function __construct($name,$age,$year){
        $this->name = $name;
        $this->age = $age;
        $this->year = $year;
    }
 function afficherMessage(){
    return "Je m'appele $this->name , j'aurai  $this->age l'an  $this->year";
}
}

$you= new Personne("Wariss",23,"2026");
echo $you -> afficherMessage();



class Count {
    private $solde;
    public function __construct(){
        $this->solde = 80000;  
}
    public function getSolde(){
      return  $this->solde;
}
    public function setSolde($solde){
        $this->solde = $this->verifySolde($solde) ? $this->solde + $solde : "Veuillez entrez une somme sup à 0";
    }

    public function verifySolde($solde){
        $nouveauSolde = $this->solde + $solde;
        if($nouveauSolde <0 ){
            return true ;
        }else{
            return false;
        }
    }

}


$Solde = new Count();
echo $Solde->getSolde();


abstract class Animal {
    public $name;
    public function __construct($name){
        $this->name = $name;
    }
 abstract public function animal();
}


class Chien extends Animal {
    public  function animal(){
       echo  " $this->name cet anila Waouf";
    }
}


class Chat extends Animal {
        public  function animal(){
           echo " $this->name :  cet animal miaun";
    }
}
// $manga= new Animal("Papa");
// $manga-> animal();
$adag= new Chien("Papa");
$adag-> animal();

$dudug= new Chat("mAMAN");
$dudug-> animal();



// interface Animalinterface{
//     public function crier();
// }
// class Chien implements Animalinterface{
//     public function crier(){

//     }
// }

class Vehicule {
    public $name ;
    public $marque;
    public function __construct($marque,$name){
        $this->marque = $marque;
        $this->name = $name;
    }
    public function rouler(){
        echo "Je suis votre Papa";
    }
}

class Voiture extends Vehicule{
    public function rouler(){
        echo "Je suis  $this->marque Je reçois $this->name depuis Papa";
    }
}
class Moto extends Vehicule{
      public function rouler(){
        echo "Je suis $this->marque  et je  reçois $this->name depuis Papa";
    }
}

$voiture = new Voiture("Roll-Royc", "Bleu");
$voiture -> rouler();

$moto  = new Moto("Boom", "Arc en cile");
$moto -> rouler();


//ABstract
abstract class Personnage{
    public $name;
    function __construct($name){
        $this->name= $name;
    }
   abstract function attaquer();
}

class Guerrier extends Personnage{
    public function attaquer(){
        echo "Le Guerrier $this->name";
    }
}

class Mage extends Personnage{
    public function attaquer(){
         echo "L'agent Mage $this->name";
    }   
}

$gerr= new Guerrier("Wariss");
$gerr->attaquer();
$Mage= new Mage("Wariss");
$Mage->attaquer();

//Interface
interface MoyenTransport{
    public function deplacer();
}
class Train implements MoyenTransport{
    function deplacer(){
        echo "Je deplace le train" ;
    }
}
class Bateau implements MoyenTransport{
    function deplacer(){
        echo "Je deplace le Bateau" ;
    }
}

$train = new Train;
$train -> deplacer();
$bateau  = new Bateau;
$bateau  -> deplacer();

try {
    //code...
} catch (\Throwable $th) {
    //throw $th;
}finally{
    //Code exécuté qu'il ya une exception ou non  (optionnel)
}
//  throw new Exception("Error Processing Request", 1);

// function divise($a,$b){
//     $c= $a / $b ;
//     if( $c === 0){
//         throw new Exception("Error Processing Request", 1);
//     }else{
//         echo $c ;
//     }

// }
// divise(0,1);

function diviser($e,$f){
    try {
        if ($f == 0){
            throw new Exception("Error Processing Request");
        }
        return $e / $f;
    } catch (\Exception $th) {
       echo "<pre>";
       print_r($th->getMessage());
       echo  "<pre>";
    }finally{
        echo "Tout c'est bien Treminer";
    }
}
diviser(0,0);

class MyException extends Exception {
}

function verifyAge($age){
    try {
        if ($age <= 18) {
            throw new MyException("Vous êtes mineur");
        }
        echo "Félicitation Vous êtes Majeur !!";
    } catch (\Exception $th) {
        echo $th->getMessage();
    }
}

verifyAge(12);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Formulaire de validation</title>
</head>
<body>
  <h2>Formulaire d'inscription</h2>
  <form method="POST" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
    <label><strong>Nom</strong> :</label><br>
    <input type="text" name="nom" required><br><br>

    <label><strong>Prénom</strong> :</label><br>
    <input type="text" name="prenom" required><br><br>

    <label><strong>Âge</strong> :</label><br>
    <input type="number" name="age" required><br><br>

    <label><strong>Email</strong> :</label><br>
    <input type="email" name="email" required><br><br>

    <button type="submit">Valider</button>
  </form>
</body>
</html>
<?php
class FormValidationException extends Exception {}

function validerFormulaire($nom, $prenom, $age, $email) {
    try {
        if (strlen($nom) < 3) {
            throw new FormValidationException(" Le nom doit contenir au moins 3 caractères.");
        }

        if (strlen($prenom) < 3) {
            throw new FormValidationException(" Le prénom doit contenir au moins 3 caractères.");
        }

        if ($age < 18) {
            throw new FormValidationException(" Accès non autorisé : vous devez être majeur.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new FormValidationException(" Adresse email invalide.");
        }

        echo " Formulaire validé avec succès !";
    } catch (FormValidationException $e) {
        echo $e->getMessage();
    }
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $age = $_POST["age"];
    $email = $_POST["email"];

    validerFormulaire($nom, $prenom, $age, $email);
}
?>

<?php



