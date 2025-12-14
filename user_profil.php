<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h2>Mon Profil</h2>
        <ul class="list-group">
            <li class="list-group-item"><strong>Nom :</strong> <?= htmlspecialchars($user['nom']) ?></li>
            <li class="list-group-item"><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></li>
        </ul>
        <a href="user_dashboard.php" class="btn btn-secondary mt-3">Retour</a>
    </div>
</body>
</html>
