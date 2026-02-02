<?php
// 1.1 Déclaration des variables
$age = 18;
$taille = 1.80;
$nom = "Courard";
$est_majeur = true;

// 1.2. Opérations arithmétiques
$a = 20;
$b = 30;

$somme = $a + $b;
echo "La somme de $a et $b est $somme<br>";
$difference = $a - $b;
echo "La difference de $a et $b est $difference<br>";
$produit = $a * $b;
echo "Le produit de $a et $b est $produit<br>";
$quotient = $a / $b;
echo "Le quotient de $a et $b est $quotient<br>";

// 1.3. Opération de concaténation
$phrase = "Je m'appelle " . $nom . " et j'ai " . $age . " ans.";
echo $phrase;

// 1.4. Opérations d'affectation
$a = 10;
$b = 5;
$somme = $a += $b;
echo "<br>" . $somme;
$soustraction = $a -= $b;
echo "<br>" . $soustraction;
$produit = $a *= $b;
echo "<br>" . $produit;
$quotient = $a /= $b;
echo "<br>" . $quotient;

// 1.5. Conversion de types
$age_str = "18";
$age_int = intval($age_str);
echo "<br>$age_int";
echo "<br>";
var_dump($age_int);

$age_str2 = strval($age);
echo "<br>$age_str2";
echo "<br>";
var_dump($age_str2);

// 1.6. Affichage des résultats
echo "<br><br>--- Affichage des variables de base ---<br>";
echo "age = $age<br>";
var_dump($age);
echo "<br>taille = $taille<br>";
var_dump($taille);
echo "<br>nom = $nom<br>";
var_dump($nom);
echo "<br>est_majeur = ";
echo $est_majeur ? "true" : "false";
echo "<br>";
var_dump($est_majeur);
echo "<br>";

echo "<br>--- Opérations arithmétiques ---<br>";
echo "Somme : $somme<br>";
var_dump($somme);
echo "<br>Différence : $difference<br>";
var_dump($difference);
echo "<br>Produit : $produit<br>";
var_dump($produit);
echo "<br>Quotient : $quotient<br>";
var_dump($quotient);
echo "<br>";

echo "<br>--- Concaténation ---<br>";
echo "Phrase : $phrase<br>";
var_dump($phrase);
echo "<br>";

echo "<br>--- Opérations d'affectation ---<br>";
echo "Nouveau a (après += b): $somme<br>";
var_dump($somme);
echo "<br>Résultat soustraction (a -= b): $soustraction<br>";
var_dump($soustraction);
echo "<br>Résultat produit (a *= b): $produit<br>";
var_dump($produit);
echo "<br>Résultat quotient (a /= b): $quotient<br>";
var_dump($quotient);
echo "<br>";

echo "<br>--- Conversion de types ---<br>";
echo "age_str = $age_str<br>";
var_dump($age_str);
echo "<br>age_int = $age_int<br>";
var_dump($age_int);
echo "<br>age_str2 = $age_str2<br>";
var_dump($age_str2);
echo "<br>";

?>