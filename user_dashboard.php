<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h1 class="mb-4">Bienvenue, <?= htmlspecialchars($_SESSION['user']['nom']) ?> 👋</h1>

        <a href="user_profil.php" class="btn btn-primary">Mon profil</a>
        <a href="user_produits.php" class="btn btn-success">Voir les produits</a>
        <a href="logout.php" class="btn btn-danger">Déconnexion</a>
    </div>
</body>
</html>
