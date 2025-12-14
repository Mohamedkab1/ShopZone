<?php
session_start();
if (!isset($_SESSION['connecter']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
require 'db.php';

// Récupérer tous les produits avec leur catégorie
$sql = "SELECT produit.*, categorie.nom AS nom_categorie FROM produit LEFT JOIN categorie ON produit.id_categorie = categorie.id ORDER BY categorie.nom, produit.nom";
$stmt = $connexion->prepare($sql);
$stmt->execute();
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des produits - ShopZone</title>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --noir: #1a1a1a;
            --blanc: #ffffff;
            --beige: #f5f1e8;
            --taupe: #d8c4a6;
            --bordeaux: #8b0000;
            --or: #c0a062;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--beige);
            color: var(--noir);
            line-height: 1.6;
            padding-top: 80px;
            background-image: url('https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            background-blend-mode: overlay;
            background-color: rgba(245, 241, 232, 0.9);
        }
        
        .navbar {
            background-color: var(--blanc);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .navbar-brand {
            font-family: 'Marcellus', serif;
            font-size: 1.5rem;
            color: var(--noir);
            letter-spacing: 0.5px;
        }
        
        .navbar-brand i {
            color: var(--bordeaux);
            margin-right: 8px;
        }
        
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: var(--blanc);
            border-radius: 12px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .admin-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--bordeaux), var(--or));
        }
        
        .page-title {
            font-family: 'Marcellus', serif;
            font-size: 2rem;
            color: var(--noir);
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--taupe);
            text-align: center;
        }
        
        .table {
            width: 100%;
            margin-bottom: 2rem;
            background-color: var(--blanc);
        }
        
        .table thead th {
            font-weight: 600;
            color: var(--noir);
            border-bottom: 2px solid var(--taupe);
            padding: 1rem;
            background-color: rgba(216, 196, 166, 0.1);
        }
        
        .table tbody td {
            padding: 1.2rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .product-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .badge-category {
            background-color: var(--taupe);
            color: var(--noir);
            font-weight: 500;
            padding: 0.5rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        
        .btn-add {
            background-color: var(--bordeaux);
            color: var(--blanc);
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            float: right;
        }
        
        .btn-add:hover {
            background-color: #7a0000;
            transform: translateY(-2px);
        }
        
        .btn-edit {
            background-color: var(--or);
            color: var(--noir);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-edit:hover {
            background-color: #b08d44;
            transform: translateY(-2px);
        }
        
        .btn-delete {
            background-color: #dc3545;
            color: var(--blanc);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-delete:hover {
            background-color: #bb2d3b;
            transform: translateY(-2px);
        }
        
        .btn-back {
            background-color: var(--taupe);
            color: var(--noir);
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background-color: #c5b08d;
            transform: translateY(-2px);
        }
        
        .empty-message {
            color: #666;
            font-style: italic;
            text-align: center;
            padding: 2rem;
        }
        
        @media (max-width: 768px) {
            .admin-container {
                padding: 1.5rem;
                margin: 0 1rem;
            }
            
            .page-title {
                font-size: 1.6rem;
            }
            
            .table-responsive {
                overflow-x: auto;
            }
            
            .btn-add {
                width: 100%;
                float: none;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-store-alt"></i> ShopZone
            </a>
            <div class="ms-auto d-flex align-items-center">
                <span class="me-3"><?= htmlspecialchars($_SESSION['nom'] ?? 'Admin') ?></span>
                <a href="logout.php" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="admin-container">
            <h1 class="page-title">
                <i class="fas fa-boxes me-2"></i> Gestion des produits
            </h1>
            
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($produits) > 0): ?>
                            <?php foreach ($produits as $prod): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($prod['image'])): ?>
                                            <img src="picture/<?= htmlspecialchars($prod['image']) ?>" 
                                                 alt="<?= htmlspecialchars($prod['nom']) ?>" 
                                                 class="product-img">
                                        <?php else: ?>
                                            <span class="text-muted">Aucune image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($prod['nom']) ?></td>
                                    <td>
                                        <span class="badge-category">
                                            <?= htmlspecialchars($prod['nom_categorie'] ?? 'Non classé') ?>
                                        </span>
                                    </td>
                                    <td><?= number_format($prod['prix'], 2) ?> €</td>
                                    <td><?= isset($prod['stock']) ? (int)$prod['stock'] : 0 ?></td>
                                    <td>
                                        <a href="modifier_produit.php?id=<?= $prod['id'] ?>" 
                                           class="btn btn-edit me-2">
                                            <i class="fas fa-edit me-1"></i> Modifier
                                        </a>
                                        <form method="post" action="supprimer_produit.php" style="display:inline;">
                                            <input type="hidden" name="id" value="<?= $prod['id'] ?>">
                                            <input type="hidden" name="id_categorie" value="<?= $prod['id_categorie'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Supprimer ce produit ?');">
                                                <i class="fas fa-trash-alt me-1"></i> Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="empty-message">
                                    <i class="fas fa-box-open me-2"></i> Aucun produit trouvé
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="text-center mt-4">
                <a href="dashboard.php" class="btn btn-back">
                    <i class="fas fa-arrow-left me-2"></i> Retour au tableau de bord
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>