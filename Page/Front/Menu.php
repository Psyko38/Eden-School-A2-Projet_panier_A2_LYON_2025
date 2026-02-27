<?php

function GetSQL($sql) {
    $password = "";
    $username = "root";
    try
    {
        $base = new PDO('mysql:host=127.0.0.1;dbname=foods', $username, $password);
        $base->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        // Préparation de la requête avec les marqueurs
        $resultat = $base->prepare($sql);
        echo "<br>";
        $resultat->execute(array());
        $tab = [];
        while ($ligne = $resultat->fetch())
        {
            $tabs = [$ligne["0"], $ligne["1"]];
            $tab[] = $tabs;
        }
        $resultat->closeCursor();
        return $tab;
    }
    catch(Exception $e)
    {
        // message en cas d'erreur
        die('Erreur : '.$e->getMessage());
    }
}

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<form action="Plat.php" method="post">
    <p>Liste des plats contenant l'ingrédient suivant :</p>
    <select name="Ingédient">
        <?php
        $tab = GetSQL("SELECT * FROM foods"); // get all otption
        foreach ($tab as $key => $value) {
            echo "<option value=".$value[0].">".$value[1]."</option>";
        }
        ?>

    </select>
    <button type="submit">ok</button>
</form>
<br>
<p>===</p>
<br>
<form action="Plat.php" method="post">
    <p>Liste des plats contenant le mot suivant :</p>
    <input type="text" name="Word">
    <button type="submit">ok</button>
</form>
<br>
<p>===</p>
<br>
<form action="Plat.php" method="post">
    <p>Liste des plats par fourchette de prix, par origine et par origine de plat</p>
    <p>Choisir prix mini</p>
    <input type="number" name="Pmin">
    <p>Prix maxi</p>
    <input type="number" name="Pmax">
    <p>Origine</p>
    <select name="Origine">
        <?php
        $tab = GetSQL("SELECT * FROM country"); // get all otption
        foreach ($tab as $key => $value) {
            echo "<option value=".$value[0].">".$value[1]."</option>";
        }
        ?>
    </select>
    <button type="submit">ok</button>
</form>

<br>
<p>===</p>
<br>

<a href="http://localhost/Page/Front/Pannier.php">
    <button>Visualiser le panier</button></a>
</body>
</html>