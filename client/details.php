<?php
require_once '../db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>Produit invalide.</p>";
    exit();
}

$id = (int)$_GET['id'];
$stmt = $connexion->prepare("SELECT * FROM produit WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du produit - ShopZone</title>
    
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
        
        .product-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .product-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            background-color: var(--blanc);
        }
        
        .product-image {
            height: 400px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .product-card:hover .product-image {
            transform: scale(1.02);
        }
        
        .product-body {
            padding: 2rem;
        }
        
        .product-title {
            font-family: 'Marcellus', serif;
            font-size: 2rem;
            margin-bottom: 1rem;
            color: var(--noir);
            border-bottom: 1px solid var(--taupe);
            padding-bottom: 0.5rem;
        }
        
        .product-description {
            color: #555;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            line-height: 1.8;
        }
        
        .product-price {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--bordeaux);
            margin: 1.5rem 0;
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
        
        .btn-add-to-cart {
            background-color: var(--bordeaux);
            color: var(--blanc);
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-left: 1rem;
        }
        
        .btn-add-to-cart:hover {
            background-color: #7a0000;
            transform: translateY(-2px);
        }
        
        .alert-warning {
            background-color: rgba(216, 196, 166, 0.3);
            border: none;
            color: #5a4a3a;
            border-radius: 6px;
            padding: 1.5rem;
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }
        
        @media (max-width: 768px) {
            .product-image {
                height: 300px;
            }
            
            .product-title {
                font-size: 1.6rem;
            }
            
            .product-price {
                font-size: 1.5rem;
            }
            
            .btn-back, .btn-add-to-cart {
                width: 100%;
                margin: 0.5rem 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="../client/produits.php">
                <i class="fas fa-store-alt"></i> ShopZone
            </a>
            <div class="ms-auto d-flex align-items-center">
                <a href="../logout.php" class="btn btn-sm btn-outline-danger me-2">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
                <a href="panier.php" class="btn btn-outline-primary position-relative">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if (!empty($_SESSION['panier'])): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= array_sum($_SESSION['panier']) ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="product-container">
            <?php if (!$produit): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i> Produit introuvable
                </div>
            <?php else: ?>
                <div class="card product-card mb-5">
                    <?php if ($produit['image']): ?>
                        <img src="../picture/<?= htmlspecialchars($produit['image']) ?>" 
                             class="product-image w-100" alt="<?= htmlspecialchars($produit['nom']) ?>">
                    <?php endif; ?>
                    <div class="product-body">
                        <h1 class="product-title"><?= htmlspecialchars($produit['nom']) ?></h1>
                        <p class="product-description"><?= nl2br(htmlspecialchars($produit['description'])) ?></p>
                        <div class="product-price"><?= number_format($produit['prix'], 2) ?> €</div>
                        <div class="d-flex flex-wrap">
                            <a href="produits.php" class="btn btn-back">
                                <i class="fas fa-arrow-left me-2"></i> Retour aux produits
                            </a>
                            <form method="post" action="ajouter_panier.php" class="d-inline">
                                <input type="hidden" name="id" value="<?= $produit['id'] ?>">
                                <button type="submit" class="btn btn-add-to-cart">
                                    <i class="fas fa-cart-plus me-2"></i> Ajouter au panier
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>