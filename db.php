<?php
$server="127.0.0.1";
$username="root";
$password="123456";
$dataBase="catalogue_produits";
try{
    $connexion = new PDO("mysql:host=$server;dbname=$dataBase", $username, $password);
    $connexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

}catch(PDOException $e){
    echo"error lors de la connexion a la base de donnees: ".$e->getMessage();
}

?>