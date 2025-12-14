<?php
session_start();
unset($_SESSION['panier']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Merci pour votre achat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="alert alert-success">
        Merci pour votre achat ! Votre commande a été enregistrée.
    </div>
    <a href="produits.php" class="btn btn-primary">Retour à la boutique</a>
</div>
</body>
</html>