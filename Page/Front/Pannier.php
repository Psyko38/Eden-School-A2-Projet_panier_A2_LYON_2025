<?php

$data = GetSQL("select * from user_shopping_cart where USER_LIST_ID = 1"); // add data to the BDD
print_r($data);

function GetCards()
{
    $data = [[2, "Clafoutis aux abricots", 4.0, 8.00], [1, "Tartelette Ananas", 4.0, 4.00]]; //exemple
    return $data;
}

function GetSQL($sql) { // exute the SQL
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
            $tab[] = $ligne;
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
// HTML code
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        table, th, td {
            border: 1px solid black;
        }
    </style>
</head>
<body>
<table>
    <tr>
        <th>Qté</th>
        <th>PLAT</th>
        <th>Prix</th>
        <th>Total</th>
        <th></th>
    </tr>
    <?php
    //Genrate tabs
    $data = GetCards();
    $maxPrice = 0;
    foreach ($data as $key => $value) {
        echo "<tr>";
        echo '<td><input type="number" name="Qte" value='.$value[0].'></td></td>';
        echo '<td><p>'.$value[1].'</p></td>';
        echo '<td><p>'.$value[2].'</p></td>';
        echo '<td><p>'.$value[3].'€</p></td>';
        echo '<td><a href="remove.php">supprimer</a></td>';
        $maxPrice += $value[3];
    }
    ?>
</table>
<?php
echo '<p>Total des achats = '.$maxPrice.'€</p>'
?>

<button>Mise a jour des modifications</button>
<button>valide la code</button>
<a href="http://localhost/Page/Front/Menu.html">
    <button>menu</button></a>
</body>
</html>