<?php
// 3.1. Vérification de l'âge
$age = 18;

if ($age >= 18) {
    echo "Vous êtes majeur";
} else {
    echo "Vous êtes mineur";
}

// 3.2. Vérification de l'âge
if ($age < 12) {
    echo "<br>Vous êtes un enfant";
} elseif ($age >= 12 && $age <= 17) {
    echo "<br>Vous êtes un adolescent";
} else {
    echo "<br>Vous êtes un adulte";
}

// 3.3. Vérification du sexe
$sexe = "homme";

if ($sexe == "homme") {
    echo "<br>Bienvenue Monsieur";
} elseif ($sexe == "femme") {
    echo "<br>Bienvenue Madame";
} else {
    echo "<br>Bienvenue";
}

// 3.4. Combinaison de conditions
// Version avec opérateurs logiques
if ($sexe == "femme" && $age > 18) {
    echo "<br>Vous êtes une femme majeure";
} elseif ($sexe == "homme" && $age < 18) {
    echo "<br>Vous êtes un homme mineur";
} elseif ($sexe == "femme" && $age <= 18) {
    echo "<br>Vous êtes une femme mineure";
} elseif ($sexe == "homme" && $age >= 18) {
    echo "<br>Vous êtes un homme majeur";
} else {
    echo "<br>Cas non défini ou sexe non reconnu";
}

// Version avec if imbriqués
if ($sexe == "femme") {
    if ($age > 18) {
        echo "<br>(Imbriqué) Vous êtes une femme majeure";
    } else {
        echo "<br>(Imbriqué) Vous êtes une femme mineure";
    }
} elseif ($sexe == "homme") {
    if ($age < 18) {
        echo "<br>(Imbriqué) Vous êtes un homme mineur";
    } else {
        echo "<br>(Imbriqué) Vous êtes un homme majeur";
    }
} else {
    echo "<br>(Imbriqué) Cas non défini ou sexe non reconnu";
}

// 3.5. Simplification d'une condition
echo "<br>" . ($age >= 18 ? "Vous êtes majeur" : "Vous êtes mineur");

// 3.6. Affichage d'un message conditionnel
$connecte = true;
echo "<br>" . ($connecte ? "Bienvenue !" : "Veuillez-vous connecter");

?>