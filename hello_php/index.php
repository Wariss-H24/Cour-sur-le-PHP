 <?php
$coLOR = "white";
$COLOR= "green";
$name ='WAriss';
$age= 14
?> 
<!DOCTYPE html>
<html>
<body>

    <?php

// Notoion 1

$color = "red";
echo "My car is " . $color . "<br>";
echo 'My house is ' . $COLOR . "<br>";
echo "My boat is " . $coLOR . "<br>";
echo "My name is " . $name  . " and i have " . $age . "<br>";
// echo(pi());
// echo(min(0, 150, 30, 20, -8, -200));
// echo(max(0, 150, 30, 20, -8, -200));
// echo(abs(-6.7));
// echo(sqrt(64));
// echo(round(0.64))
// echo(rand(0,10) * 0.1);
// echo 'Bonjour ' . $_GET['nom'];

// Les variables predefinies
/**
 * super G permet de rendre les variables globales 
 */
// $x = 75;
// $y = 7;
  
// function myfunction() {
//   echo $GLOBALS['x'];
//   echo $GLOBALS['y'];
// }

// myfunction()

/**POST */
// $name = $_POST['fname'];
// echo $name;
// // function compteur(){
// //     static $nombre = 0 ;
// //     $nombre ++;
// //     echo $nombre .'<br>';
// // }
// compteur();

// compteur();

// $y=10;
// function compteurG(){
//global $y;
//$y ++;
//echo $y .'<br>';
// }

//  compteurG();
//  compteurG();
//  compteurG()

// $a = 5;       // Integer
// $b = 5.34;    // Float
// $c = "hello"; // String
// $d = true;    // Boolean
// $e = NULL;    // NULL


// $a = (string) $a;
// $b = (string) $b;
// $c = (string) $c;
// $d = (string) $d;
// $e = (string) $e;

// "<br>";
// var_dump($a) ;
// var_dump($b);
// var_dump($c);
// var_dump($d);
// echo  "<br><br>" . 'Bonjour ' , 'Je suis ', 'plus','<h3> Douer<h3/> que je ne' ,'le pense;' 


// $nom2 = "Bob";
// $nom3 = "Bobn";
// echo "<h3>print<h3/>";
// $resultat = print("salut " . "Wawwaw $nom3" . $nom2  ) ; 

// echo "Valzur " .$resultat

// $fruits = ["Pomme", "Banane", "Cerise"];
// echo "<h3>print_r</h3>";
// print_r($fruits);
// echo  "<br> $fruits";

// $fruits_str = print_r($fruits , true);
// echo "print_r retourné : <pre>$fruits_str</pre>"

// $prix =19 ;
// ;
// $valeur = [ "Alice",25,true];
// echo "var_dump";
// var_dump($valeur)
// renvoie la longueur d'une chaîne.
// echo strlen("Hello world!");
// compte le nombre de mots dans une chaîne.
// echo str_word_count("Hello  world!");
//  recherche un texte spécifique dans une chaîne.
// Si une correspondance est trouvée, la fonction renvoie la position du caractère correspondant à la première correspondance. Si aucune correspondance n'est trouvée, la fonction renvoie FAUX
// echo strpos("Hello world!", "l");
// renvoie une chaîne en majuscules/lower.
$x = "Hello World!";
echo strtolower($x);
echo "<br>";

function longestWord($string) {
    // Séparer la phrase en mots (en supprimant les espaces)
    $words = explode(' ', $string);

    // Initialiser la longueur max
    $maxLength = 0;
    // Parcourir chaque mot
    foreach ($words as $word) {
        // Supprimer les caractères spéciaux (comme les apostrophes ou les accents typographiques)
        $word = trim($word, " \t\n\r\0\x0B'’");
        // Vérifier la longueur du mot
        $length = iconv_strlen($word, 'UTF-8');
        if ($length > $maxLength) {
            $maxLength = $length;
        }
    }

    // Retourner la longueur du plus long mot
    return $maxLength;
}

function UpperCase($string){
    echo strtoupper($string);
}
function LowerCase($string){
    echo strtolower($string);
}
function ReplaceWord($now, $next , $string){
    echo str_replace($now, $next, $string);
}
function firstUpperCase($string) {
    return ucwords($string);
}
function firstLowerCase($string) {
    return lcfirst($string);
}


// Tests
echo firstUpperCase("bonjour tout le monde"); 
echo "\n";
echo firstUpperCase("bonjour"); 
echo "\n";
echo firstLowerCase("BONJOUR");
echo "\n";
UpperCase("bonjour tout le monde");
echo "<br>";
LowerCase("JE M'APPELE WARISS BADA");
echo "<br>";
ReplaceWord("World", "Dolly","Hello World!");

longestWord("World Dolly");
echo longestWord("bonjour à tous"); // → 7
echo "\n";
echo longestWord("les chaussettes de l'archiduchéss"); // → 15
?>
<!-- <form method="POST" action="index.php">
  Name: <input type="text" name="fname">
  <input type="submit">
</form> -->
<script>
    
</script>
</html>