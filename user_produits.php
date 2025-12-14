<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

require 'config.php';

$stmt = $conn->query("SELECT * FROM produits");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h2>Liste des Produits</h2>
        <div class="row">
            <?php foreach ($produits as $produit): ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($produit['nom']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($produit['description']) ?></p>
                            <p><strong>Prix:</strong> <?= $produit['prix'] ?> DH</p>
                            <a href="user_produit_detail.php?id=<?= $produit['id'] ?>" class="btn btn-primary">Détails</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <a href="user_dashboard.php" class="btn btn-secondary">Retour</a>
    </div>
</body>
</html>
