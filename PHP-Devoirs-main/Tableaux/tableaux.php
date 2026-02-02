<?php
// 2.1. Tableau indexé
$couleurs = array("rouge", "vert", "bleu");

echo "<pre>";
print_r($couleurs);
echo "</pre>";

echo "Première couleur : " . $couleurs[0] . "<br>";

$couleurs[1] = "jaune";

echo "<pre>";
print_r($couleurs);
echo "</pre>";

$couleurs[] = "orange";

echo "<pre>";
print_r($couleurs);
echo "</pre>";

unset($couleurs[2]);

echo "<pre>";
print_r($couleurs);
echo "</pre>";

// 2.2. Tableau associatif
$personne = array(
    "nom" => "Dupont",
    "âge" => 30,
    "ville" => "Paris"
);

echo "<pre>";
print_r($personne);
echo "</pre>";

echo "Nom de la personne : " . $personne["nom"] . "<br>";

$personne["âge"] = 35;
$personne["pays"] = "France";
unset($personne["ville"]);

echo "<pre>";
print_r($personne);
echo "</pre>";

// 2.3. Parcours de tableaux
echo "<br>Parcours du tableau \$couleurs avec foreach :<br>";
foreach ($couleurs as $couleur) {
    echo $couleur . "<br>";
}

echo "<br>Parcours du tableau \$personne avec une boucle for :<br>";
$cles = array_keys($personne);
$valeurs = array_values($personne);
for ($i = 0; $i < count($personne); $i++) {
    echo $cles[$i] . " : " . $valeurs[$i] . "<br>";
}

// 2.4. Tableaux multidimensionnels
$famille = array(
    array(
        "nom" => "Erwan",
        "âge" => 18,
        "ville" => "Chartres"
    ),
    array(
        "nom" => "Corentin",
        "âge" => 18,
        "ville" => "Lyon"
    ),
    array(
        "nom" => "Martin",
        "âge" => 15,
        "ville" => "Marseille"
    )
);

echo "<br>Parcours du tableau \$famille avec des boucles foreach imbriquées :<br>";
foreach ($famille as $index => $personne) {
    echo "Personne " . ($index + 1) . " :<br>";
    foreach ($personne as $cle => $valeur) {
        echo $cle . " : " . $valeur . "<br>";
    }
    echo "<br>";
}

echo "<br>Parcours du tableau \$famille avec des boucles for imbriquées :<br>";
for ($i = 0; $i < count($famille); $i++) {
    echo "Personne " . ($i + 1) . " :<br>";
    $cles = array_keys($famille[$i]);
    $valeurs = array_values($famille[$i]);
    for ($j = 0; $j < count($cles); $j++) {
        echo $cles[$j] . " : " . $valeurs[$j] . "<br>";
    }
    echo "<br>";
}

?>