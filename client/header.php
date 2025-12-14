<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue Produits</title>
</head>
<body>
    <header>
        <h1>Catalogue de Produits</h1>
        <nav>
            <a href="produits.php">Tous les produits</a> |
            <a href="deconnexion.php">Déconnexion</a>
            <a href="panier.php" class="btn btn-outline-primary ms-2">
                <i class="bi bi-cart"></i> Panier
                <?php if (!empty($_SESSION['panier'])): ?>
                    <span class="badge bg-danger"><?= array_sum($_SESSION['panier']) ?></span>
                <?php endif; ?>
            </a>
        </nav>
    </header>
    <hr>
