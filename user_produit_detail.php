<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

require 'config.php';

if (!isset($_GET['id'])) {
    header('Location: user_produits.php');
    exit();
}

$id = (int) $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if (!$produit) {
    echo "Produit introuvable.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h2><?= htmlspecialchars($produit['nom']) ?></h2>
        <p><?= htmlspecialchars($produit['description']) ?></p>
        <p><strong>Prix:</strong> <?= $produit['prix'] ?> DH</p>
        <a href="user_produits.php" class="btn btn-secondary">Retour</a>
    </div>
</body>
</html>
