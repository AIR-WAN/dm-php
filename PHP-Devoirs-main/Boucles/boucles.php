<?php
// 4.1. Boucle for
if (isset($_POST['nombre'])) {
    $nombre = intval($_POST['nombre']);
    echo "<h3>Table de multiplication de $nombre :</h3>";
    for ($i = 1; $i <= 10; $i++) {
        $produit = $nombre * $i;
        echo "$nombre x $i = $produit<br>";
    }
} else {
    ?>
    <form method="post">
        <label for="nombre">Entrez un nombre :</label>
        <input type="number" id="nombre" name="nombre" required>
        <input type="submit" value="Voir la table">
    </form>
    <?php
}

// 4.2. Boucle while
$score = 0;
echo "<h3>Simulation de lancer de dé (while)</h3>";
while ($score < 20) {
    $lancer = rand(1, 6);
    $score += $lancer;
    echo "Vous avez lancé un $lancer. Score actuel : $score<br>";
}
echo "<strong>Vous avez atteint ou dépassé 20 points !</strong><br>";

// 4.3. Boucle do...while
echo "<h3>Saisir un nombre positif (do...while)</h3>";
$nombre = null;

if (isset($_POST['saisie'])) {
    $nombre = intval($_POST['saisie']);
    if ($nombre > 0) {
        echo "Merci, vous avez saisi un nombre positif : $nombre<br>";
    } else {
        echo "<span style='color:red;'>Erreur : Veuillez saisir un nombre strictement positif.</span><br>";
        ?>
        <form method="post">
            <label for="saisie">Entrez un nombre positif :</label>
            <input type="number" id="saisie" name="saisie" required>
            <input type="submit" value="Valider">
        </form>
        <?php
    }
} else {
    ?>
    <form method="post">
        <label for="saisie">Entrez un nombre positif :</label>
        <input type="number" id="saisie" name="saisie" required>
        <input type="submit" value="Valider">
    </form>
    <?php
}