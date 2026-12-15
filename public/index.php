<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul de remise</title>
</head>
<body>

    <h1>Calcul d'une remise de 10%</h1>

    <form method="POST">

        <label>Entrez un montant :</label>

        <input type="number"
               name="montant"
               step="0.01"
               required>

        <button type="submit">Calculer</button>

    </form>

    <?php

    require_once __DIR__ . '/../src/Remise.php';

    if (isset($_POST['montant'])) {

        $montant = (float) $_POST['montant'];

        $objet = new Remise();

        $resultat = $objet->calcul($montant);

        echo "<p>La remise de 10% est : "
             . $resultat . " €</p>";
    }

    ?>

</body>
</html>