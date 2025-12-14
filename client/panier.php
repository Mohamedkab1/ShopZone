<?php
session_start();
require '../db.php';
$ids = isset($_SESSION['panier']) ? array_keys($_SESSION['panier']) : [];
$produits = [];
$total = 0;

if ($ids) {
    $in  = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $connexion->prepare("SELECT * FROM produit WHERE id IN ($in)");
    $stmt->execute($ids);
    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre panier - ShopZone</title>
    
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
        
        .cart-container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: var(--blanc);
            border-radius: 10px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .page-title {
            font-family: 'Marcellus', serif;
            font-size: 2rem;
            color: var(--noir);
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--taupe);
        }
        
        .table {
            width: 100%;
            margin-bottom: 2rem;
        }
        
        .table thead th {
            font-weight: 600;
            color: var(--noir);
            border-bottom: 2px solid var(--taupe);
            padding: 1rem;
        }
        
        .table tbody td {
            padding: 1.2rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .table tbody tr:last-child td {
            border-bottom: none;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .btn-delete {
            background-color: #f8f9fa;
            color: #dc3545;
            border: 1px solid #dc3545;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .btn-delete:hover {
            background-color: #dc3545;
            color: var(--blanc);
        }
        
        .btn-checkout {
            background-color: var(--bordeaux);
            color: var(--blanc);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            float: right;
        }
        
        .btn-checkout:hover {
            background-color: #7a0000;
            transform: translateY(-2px);
        }
        
        .btn-back {
            background-color: var(--taupe);
            color: var(--noir);
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background-color: #c5b08d;
            transform: translateY(-2px);
        }
        
        .alert-info {
            background-color: rgba(216, 196, 166, 0.3);
            border: none;
            color: #5a4a3a;
            border-radius: 6px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .product-name {
            font-weight: 500;
        }
        
        .total-row {
            background-color: rgba(216, 196, 166, 0.1);
        }
        
        @media (max-width: 768px) {
            .cart-container {
                padding: 1.5rem;
            }
            
            .table thead {
                display: none;
            }
            
            .table tbody tr {
                display: block;
                margin-bottom: 1.5rem;
                border: 1px solid var(--taupe);
                border-radius: 8px;
                padding: 1rem;
            }
            
            .table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            }
            
            .table tbody td::before {
                content: attr(data-label);
                font-weight: 500;
                margin-right: 1rem;
            }
            
            .table tbody tr:last-child {
                border: none;
                padding: 0;
            }
            
            .btn-checkout {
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
        <div class="cart-container">
            <h1 class="page-title"><i class="fas fa-shopping-cart me-2"></i> Votre Panier</h1>
            
            <?php if (!$produits): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i> Votre panier est vide
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Quantité</th>
                                <th>Prix unitaire</th>
                                <th>Sous-total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produits as $prod): 
                                $qte = $_SESSION['panier'][$prod['id']];
                                $sousTotal = $prod['prix'] * $qte;
                                $total += $sousTotal;
                            ?>
                            <tr>
                                <td class="product-name"><?= htmlspecialchars($prod['nom']) ?></td>
                                <td><?= $qte ?></td>
                                <td><?= number_format($prod['prix'], 2) ?> €</td>
                                <td><?= number_format($sousTotal, 2) ?> €</td>
                                <td>
                                    <a href="supprimer_du_panier.php?id=<?= $prod['id'] ?>" 
                                       class="btn btn-delete" 
                                       onclick="return confirm('Supprimer ce produit du panier ?');">
                                        <i class="fas fa-trash-alt me-1"></i> Supprimer
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <tr class="total-row">
                                <td colspan="3" class="text-end"><strong>Total</strong></td>
                                <td colspan="2"><strong><?= number_format($total, 2) ?> €</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-between mt-4">
                    <a href="produits.php" class="btn btn-back">
                        <i class="fas fa-arrow-left me-2"></i> Continuer mes achats
                    </a>
                    <form method="post" action="acheter.php">
                        <button type="submit" class="btn btn-checkout">
                            <i class="fas fa-credit-card me-2"></i> Passer la commande
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>