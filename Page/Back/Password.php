<?php
if(isset($_POST)) {
    if (isset($_POST["log"])) {
        // chek if login is true
        $result =  Login($_POST["Pass"], $_POST["codeC"]);
        if ($result == 1) {
            echo '<a href="http://localhost/Page/Front/Menu.php"> <button>Aller a la Page Home</button></a>';
        } else {
            //else return to the main page
            header('Location: http://localhost/Page/Front/Login.html');
        }
    } else if (isset($_POST["add"])) {
        // add tuser
        $result = Add($_POST["Pass"], $_POST["codeC"]);
        header('Location: http://localhost/Page/Front/Login.html');
    }
}

function Login($password, $user) {
    // teste if the password asn hash is true
    $hash = Encod($password);
    try
    {
        $base = new PDO('mysql:host=127.0.0.1;dbname=foods', 'root', '');
        $base->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT USER_LIST_ID, USER_LIST_NAME, USER_LIST_PASS FROM user_list WHERE USER_LIST_NAME = ? AND USER_LIST_PASS = ?";
        // Préparation de la requête avec les marqueurs
        $resultat = $base->prepare($sql);
        echo "<br>";
        $resultat->execute(array($user, $hash));
        while ($ligne = $resultat->fetch())
        {
            if (isset($_COOKIE["login"]) ) {
                setcookie("login", "", 0, "/");
            }
            setcookie("login", $ligne["USER_LIST_ID"], time() + 86400 * 30, "/");
            $resultat->closeCursor();
            return true;
        }
        $resultat->closeCursor();
    }
    catch(Exception $e)
    {
        // message en cas d'erreur
        die('Erreur : '.$e->getMessage());
    }
}

function Add($password, $user) {
    // chek if the user existe and add the user
    $hash = Encod($password);
    $id = uniqid();
    if (Login($password, $user) == 0) {
        try
        {
            $base = new PDO('mysql:host=127.0.0.1;dbname=foods', 'root', '');
            $base->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            $sql = "INSERT INTO user_list (USER_LIST_ID, ORDER_ID, USER_LIST_NAME, USER_LIST_PASS) VALUES (?, '2', ?, ?)";

            // Préparation de la requête avec les marqueurs
            $resultat = $base->prepare($sql);
            echo $id;
            $resultat->execute(array($id, $user, $hash));
            $resultat->closeCursor();
            return true;
        }
        catch(Exception $e)
        {
            // message en cas d'erreur
            die('Erreur : '.$e->getMessage());
        }
    } else {
        return false;
    }

}

function Encod($data)
    // texte to hash (ARS-128-CBC)
{
// Define a key and initialization vector
    $key = "0000110010100111"; // Must be 16 bytes for AES-128
    $iv = "1568743589453698"; // Vector
// Encrypt the data
    $encryptedData = openssl_encrypt($data, 'AES-128-CBC', $key, 0, $iv);
// Encode the encrypted data and IV for storage
    $encodedData = base64_encode($iv . $encryptedData);
    return $encodedData;
}
?>