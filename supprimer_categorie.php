<?php include 'db.php';
session_start();

$id = $_GET['id'];
$stmt = $connexion->prepare("DELETE FROM CATEGORIE WHERE id = ?");
$stmt->execute([$id]);

header("Location: gestion_categories.php");
