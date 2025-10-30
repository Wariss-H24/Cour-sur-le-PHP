<?php



echo "Hellow Mardi !!!";


// Les tableau indexer
$noms = [
    "Wariss",
    "Thamas",
    "Thomy",
    "Manu",
    "Karim",
    "Nadege",
    "Sergio",
    "Mathieu",
    "Alexio",
    "Prince",
    "Fadel",
    "Resp"
];
echo "<br>";
echo "Hello je m'appele $noms[0] et j'aime le Sexfriende";

// Ajouter un element
$noms[] = "BAsile";

// Ajouter un element
array_push($noms, "PORNO");
var_dump($noms);
echo "<br><br>";

$noms[12]="Thomy";
var_dump($noms);
echo "<br><br>";

// Suprimer cerise
unset($noms[11]);
var_dump($noms);
echo "<br><br>";
$noms = array_values($noms);
var_dump($noms);
echo "<br><br>";
foreach ( $noms as $name){
    echo " $name <br>";
}



// les tableau Associatifs
 $personne =[
    "html" => 13,
    "css" =>13,
    "js" => 12,
    "vue" =>16,
    "Node" => 17,
    "mongo" => 12
 ];
//  Acces aux element 
 echo $personne["vue"];
 echo "<br><br>";
 //AJouter et modifier
echo  $personne["php"] = "17";
echo "<br><br>";
echo  $personne["mongo"] = "15";

unset( $personne["js"] );
var_dump($personne);

foreach ( $personne as $name){
    echo " $name <br>";
}


// Les tableau multidimentionnel
$matrice = [
    [10, 20, 30, 40, 50, 60],
    [
        "nom" => "Alice",
        "age" => 25,
        "ville" => "Paris",
        "pays" => "France",
        "poste" => "Développeuse",
        "salaire" => 3000
    ],
    [
        0 => "Lundi",
        "jour" => "Mardi",
        2 => "Mercredi",
        "mois" => "Janvier",
        4 => "Février",
        "annee" => 2025
    ],
    [1, 2, 3, 4, 5, 6],
    [
        "produit" => "PC portable",
        "prix" => 850,
        "stock" => 12,
        "marque" => "Dell",
        "couleur" => "Gris",
        "garantie" => "2 ans"
    ]
];
 

// Sélections de base
$nombre = $matrice[0][rand(0, count($matrice[0]) - 1)];
$jour   = $matrice[2][array_rand($matrice[2])];
$prix   = $matrice[4]['prix'];

// On récupère les clés du tableau "produit"
$clesProduit = array_keys($matrice[4]);
// On choisit une clé au hasard
$cleAleatoire = $clesProduit[array_rand($clesProduit)];

// Affichage principal
echo $noms[2] . " est âgée de " . $matrice[1]['age'] . " ans et habite à " . 
     $matrice[1]['ville'] . ", en " . $matrice[1]['pays'] . ".<br>";

echo "Ce " . $jour . ", elle a décidé d’acheter un superbe " . 
     $matrice[4]['produit'] . " de marque " . $matrice[4]['marque'] .
     " pour seulement " . $prix . "€.<br>";

echo "Avec un salaire de " . $matrice[1]['salaire'] . "€ par mois, elle compte l’amortir en " .
     ceil($prix / ($matrice[1]['salaire'] / 12)) . " mois.<br>";

echo "Son chiffre chanceux du jour est le " . $nombre . ".<br><br>";

// Nouvelle phrase utilisant array_keys()
echo "Fun fact 💡 : la propriété choisie au hasard dans le produit est '" . $cleAleatoire .
     "', et sa valeur est '" . $matrice[4][$cleAleatoire] . "'.";

$matrice = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];
foreach ($matrice as $ligne) {
    foreach ($ligne as $element) {
        echo $element   . "";
    }
    echo "<br><br>"; // pour aller à la ligne après chaque sous-tableau
}

// les methodes de tableau indexer
echo sort($personne);

//Exo  4
function confirmEnd($string, $end) {
    return substr($string, -strlen($end)) === $end;
};
var_dump(confirmEnd("bonjour", "n"));
var_dump(confirmEnd("bonjour", "r"));

// EXo 5
function truncate($str, $num) {
    // Vérifie si la longueur de la chaîne dépasse la limite
    if (strlen($str) > $num) {
        // Coupe la chaîne à $num caractères et ajoute "..."
        return substr($str, 0, $num) . "...";
    }
    // Sinon, retourne la chaîne telle quelle
    return $str;
}

// Exemples d'utilisation
echo truncate("bonjour à tous", 5); // Affiche "bonjo..."
echo "\n";
echo truncate("salut", 8);          // Affiche "salut"

//Exo 7
function repeat($string, $num) {
    // Vérifie que $num est un entier positif
    if (!is_int($num) || $num < 0) {
        return '';
    }
    return str_repeat($string, $num);
}
echo repeat("abc", 3); 
echo "\n";
echo repeat("*", 3);   
//EXo 8
function factorialize($number) {
    // Vérifie que le nombre est un entier positif ou nul
    if (!is_int($number) || $number < 0) {
        return null; // ou retourner une erreur personnalisée
    }
    $factorial = 1;
    for ($i = 2; $i <= $number; $i++) {
        $factorial *= $i;
    }
    return $factorial;
}
//EXo 9
function frankenSplice($arr1,$arr2, $index){
    $part1 = array_slice($arr2,0,$index) ;
    $part2 = array_slice($arr2,$index);

    $resultat = array_merge($part1,$arr1,$part2);
   print_r($resultat) ;
}

//10
function bouncer($arr) {
    return array_filter($arr, function($value) {
        return (bool)$value;
    });
}

frankenSplice([1,2,3], [4,5], 1)
?>