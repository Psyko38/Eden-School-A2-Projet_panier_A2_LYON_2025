<?php
print_r($_POST);

Send($_POST["id"], $_COOKIE["login"], $_POST["QTE"]);

function Send($ID, $USERID, $QTE)
{
    print_r([$ID, $USERID, $QTE]);
    $base = new PDO('mysql:host=127.0.0.1;dbname=foods', 'root', '');
    $base->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
// Préparation de la requête avec les marqueurs
    $resultat = $base->prepare("INSERT INTO foods.user_shopping_cart (RECIPE_ID, USER_LIST_ID, USER_SHOPPING_CART_QUANTITE_PANIER) VALUES (?, ?, ?) on duplicate key update USER_SHOPPING_CART_QUANTITE_PANIER = USER_SHOPPING_CART_QUANTITE_PANIER + ?");
    $resultat->execute(array($ID, $USERID, $QTE, $QTE));
    $resultat->closeCursor();
}

header('Location: http://localhost/Page/Front/Menu.php');