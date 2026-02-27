<?php
function GetSQL($sql) { // execute SQL
    try
    {
        $base = new PDO('mysql:host=127.0.0.1;dbname=foods', 'root', '');
        $base->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        // Préparation de la requête avec les marqueurs
        $resultat = $base->prepare($sql);
        $resultat->execute(array());
        $tab = GetrsultSQL($resultat);
        $resultat->closeCursor();
        return $tab;
    }
    catch(Exception $e)
    {
        // message en cas d'erreur
        die('Erreur : '.$e->getMessage());
    }
}


function GetrsultSQL($resultat) // Parsing SQL
{
    $tab = [];
    while ($ligne = $resultat->fetch())
    {
        $tempt = [];
        $var1 = 0;
        foreach ($ligne as $key => $value) {
            $var1 = ($var1 + 1)%2;
            if ($var1) {
                $tempt[] = $value;
            }
        }
        $tab[] = $tempt;
    }
    return $tab;
}



function GetPlat() //main funcction
{
    $basetab = [];
    if (isset($_POST["Ingédient"]) && $_POST["Ingédient"] != "") { // SQL
        $base = new PDO('mysql:host=127.0.0.1;dbname=foods', 'root', '');
        $base->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        // Préparation de la requête avec les marqueurs
        $resultat = $base->prepare("SELECT RECIPE_ID FROM get_food WHERE FOODS_ID = ?");
        $resultat->execute(array($_POST["Ingédient"]));
        $basetab = GetrsultSQL($resultat);
        $resultat->closeCursor();
    } else if (isset($_POST["Word"]) && $_POST["Word"] != "") { // SQL
        $base = new PDO('mysql:host=127.0.0.1;dbname=foods', 'root', '');
        $base->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        // Préparation de la requête avec les marqueurs
        $resultat = $base->prepare("SELECT RECIPE_ID FROM recipe WHERE RECIPE_NAME LIKE ?");
        $resultat->execute(array("%".$_POST["Word"]."%"));
        $basetab = GetrsultSQL($resultat);

        $resultat->closeCursor();
    } else if (isset($_POST["Pmin"]) && $_POST["Pmin"] != "" && isset($_POST["Pmax"]) && $_POST["Pmax"] != "" && isset($_POST["Origine"]) && $_POST["Origine"] != "") {
        $base = new PDO('mysql:host=127.0.0.1;dbname=foods', 'root', ''); // SQL
        $base->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        // Préparation de la requête avec les marqueurs
        $resultat = $base->prepare("SELECT RECIPE_ID FROM recipe WHERE recipe.RECIPE_PRICE >= ? AND RECIPE_PRICE <= ? AND recipe.COUNTRY_ID = ?");
        $resultat->execute(array($_POST["Pmin"], $_POST["Pmax"], $_POST["Origine"]));
        $basetab = GetrsultSQL($resultat);
    } else {
        header('Location: http://localhost/Page/Front/Menu.php');
    }
    $request = "";
    $i = 0;
    foreach ($basetab as $key => $value) {
        $i++;
        $request = $request . $value[0];
        if ($i != count($basetab)) {
            $request = $request . ",";
        }
    }
    $reqeste = "SELECT recipe.RECIPE_ID, recipe.RECIPE_NAME, recipe.RECIPE_PRICE, recipe.RECIPE_WEIGHT, recipe.RECIPE_QUANTITY_OF_PRODUCT, country.COUNTRY_NAME, regime.REGIME_NAME, dish.DISH_NAME, get_food.FOODS_ID, foods.FOODS_NAME, foods.FOODS_ID FROM recipe INNER JOIN get_food ON recipe.RECIPE_ID = get_food.RECIPE_ID INNER JOIN country ON country.COUNTRY_ID = recipe.COUNTRY_ID INNER JOIN regime ON regime.REGIME_ID = recipe.REGIME_ID INNER JOIN dish ON dish.DISH_ID = recipe.DISH_ID INNER JOIN foods ON foods.FOODS_ID = get_food.FOODS_ID WHERE recipe.RECIPE_ID in ";
    $basetab = GetSQL($reqeste. "(" .$request. ")"); // SQL

    $ID = "";
    $FoodsTabs = [];
    $tab = [""];
    $TinyTab = [];
    // get the list of foods_ID for display the element
    foreach ($basetab as $key => $value) {
        if ($ID != $value[0]) {
            $ID = $value[0];
            $TinyTab[] = $value;
            if ($tab != []) {
                $FoodsTabs[] = $tab;
                $tab = [];
                $tab[] = $value[9];
            }
        } else {
            $tab[] = $value[9];
        }
    }

    $FoodsTabs[] = $tab;
    return [$TinyTab, $FoodsTabs];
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
    <style>
        * {
            padding: 0;
            margin: 0;
        }

        .row, form {
            display: flex;
            align-items: center;
            gap: 0px 1rem;
        }

        .whide {
            gap: 1rem 0px;
        }

        body > * {
            margin: 0 0 1rem 0;
        }
    </style>
</head>
<body>
<p>Liste des plats correspondant à votre requête</p>
<?php
$data = GetPlat();


$id = 0;
foreach ($data[0] as $key => $value) {
    // generate the page
    $id++;
    echo '<div class="whide">';
    echo '<div class="row">';
    echo '<h2>'.$value[1].'</h2>';
    echo '<p>'.$value[6].'</p>';
    echo '<form action="http://localhost/Page/Back/addCart.php" method="post">';
    echo '<p>quantité:</p>';
    echo '<input type="number" name="QTE" value=1 min=1>';
    echo '<input type="hidden" name="id" value='.$value[0].'>';
    echo '<button type="ajouter au panier">ajouter au panier</button>';
    echo '</form>';
    echo '</div>';
    echo '<div class="row">';
    echo '<p>Prix : '.$value[2].'€</p>';
    echo '<p>'.$value[7].'</p>';
    echo '<p>'.$value[3].'g</p>';

    echo '</div>';
    echo '<div class="row">';
    echo '<p>Origine : '.$value[5].'</p>';
    echo '</div>';
    echo '<div class="row">';
    $good_tab = [];
    $temp = "";
    $good_tab = GetSQL("SELECT * FROM foods"); // need to edit ear
    foreach ($data[1][$id] as $key => $value2) {
        $temp = $temp.$value2." ; ";
    }
    echo '<p>Ingrédients : '.$temp.'</p>';
    echo '</div>';
    echo '</div>';
}
?>
<a href="http://localhost/Page/Front/Pannier.php">
    <button>Visualiser le panier</button></a>
</body>
</html>