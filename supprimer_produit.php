<?php
session_start();
require 'db.php';

if (!isset($_SESSION['connecter']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if (
    isset($_POST['id'], $_POST['id_categorie']) &&
    is_numeric($_POST['id']) &&
    is_numeric($_POST['id_categorie'])
) {
    $id = (int)$_POST['id'];
    $id_categorie = (int)$_POST['id_categorie'];
    // Tu peux utiliser $id_categorie ici si besoin
    $stmt = $connexion->prepare("DELETE FROM produit WHERE id = ?");
    $stmt->execute([$id]);
}

// Toujours rediriger sans message d’erreur
header('Location: gestion_produits.php');
exit;
?>
