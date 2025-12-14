<?php
session_start();
require '../db.php';

if (!isset($_SESSION['connecter']) || $_SESSION['connecter'] !== true || $_SESSION['role'] !== 'user') {
    header('Location: ../login.php');
    exit;
}

// Configuration
$produitsParPage = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$motcle = isset($_GET['motcle']) ? trim($_GET['motcle']) : '';

// Préparation de la requête avec recherche
$motcleRecherche = '%' . $motcle . '%';

// Requête pour compter le nombre total de produits
$sqlCount = "SELECT COUNT(*) as total FROM produit WHERE nom LIKE :motcle";
$stmtCount = $connexion->prepare($sqlCount);
$stmtCount->bindValue(':motcle', $motcleRecherche);
$stmtCount->execute();
$totalProduits = $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];

// Calcul du nombre de pages
$totalPages = ceil($totalProduits / $produitsParPage);

// Correction de la page si hors limites
if ($page < 1) $page = 1;
if ($page > $totalPages && $totalPages > 0) $page = $totalPages;

// Requête pour obtenir les produits avec pagination
$offset = ($page - 1) * $produitsParPage;
$sql = "SELECT * FROM produit WHERE nom LIKE :motcle LIMIT :offset, :limit";
$stmt = $connexion->prepare($sql);
$stmt->bindValue(':motcle', $motcleRecherche);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', $produitsParPage, PDO::PARAM_INT);
$stmt->execute();
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits - ShopZone</title>
    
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
        
        .btn-outline-danger {
            color: var(--bordeaux);
            border-color: var(--bordeaux);
        }
        
        .btn-outline-danger:hover {
            background-color: var(--bordeaux);
            color: var(--blanc);
        }
        
        .btn-outline-primary {
            color: var(--or);
            border-color: var(--or);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--or);
            color: var(--noir);
        }
        
        .badge {
            font-size: 0.6rem;
            vertical-align: top;
        }
        
        .search-container {
            max-width: 800px;
            margin: 0 auto 40px;
        }
        
        .form-control {
            border-radius: 6px;
            padding: 0.9rem 1rem;
            border: 1px solid #ddd;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--taupe);
            box-shadow: 0 0 0 3px rgba(216, 196, 166, 0.2);
        }
        
        .btn-search {
            background-color: var(--bordeaux);
            color: var(--blanc);
            border: none;
            padding: 0 1.5rem;
            border-radius: 0 6px 6px 0;
            transition: all 0.3s ease;
        }
        
        .btn-search:hover {
            background-color: #7a0000;
        }
        
        .product-card {
            transition: all 0.3s ease;
            margin-bottom: 30px;
            border: none;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            background-color: var(--blanc);
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .product-img-container {
            height: 220px;
            overflow: hidden;
            position: relative;
        }
        
        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .product-card:hover .product-img {
            transform: scale(1.05);
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .card-title {
            font-family: 'Marcellus', serif;
            font-size: 1.2rem;
            margin-bottom: 0.75rem;
            color: var(--noir);
        }
        
        .card-text {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1.25rem;
            min-height: 60px;
        }
        
        .product-price {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--bordeaux);
            margin-bottom: 1rem;
        }
        
        .btn-details {
            background-color: var(--bordeaux);
            color: var(--blanc);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .btn-details:hover {
            background-color: #7a0000;
            color: var(--blanc);
            transform: translateY(-2px);
        }
        
        .btn-add-to-cart {
            background-color: var(--or);
            color: var(--noir);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .btn-add-to-cart:hover {
            background-color: #b08d44;
            color: var(--noir);
            transform: translateY(-2px);
        }
        
        .alert-info {
            background-color: rgba(216, 196, 166, 0.2);
            border: none;
            color: #5a4a3a;
            border-radius: 6px;
            padding: 1.5rem;
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .pagination {
            margin-top: 40px;
        }
        
        .page-item.active .page-link {
            background-color: var(--bordeaux);
            border-color: var(--bordeaux);
        }
        
        .page-link {
            color: var(--bordeaux);
            border: 1px solid #ddd;
            margin: 0 5px;
            border-radius: 6px !important;
            padding: 0.5rem 1rem;
        }
        
        .page-link:hover {
            color: #7a0000;
            background-color: #f8f9fa;
        }
        
        .user-greeting {
            font-size: 0.9rem;
            color: #666;
            margin-right: 1rem;
        }
        
        @media (max-width: 768px) {
            .product-img-container {
                height: 180px;
            }
            
            .navbar-brand {
                font-size: 1.3rem;
            }
            
            .user-greeting {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-store-alt"></i> ShopZone
            </a>
            <div class="ms-auto d-flex align-items-center">
                <span class="user-greeting">Bonjour, <?= htmlspecialchars($_SESSION['nom'] ?? 'Client') ?></span>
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
        <!-- Barre de recherche -->
        <div class="search-container">
            <form method="get" class="shadow-sm">
                <div class="input-group">
                    <input type="text" name="motcle" class="form-control" 
                           placeholder="Rechercher un produit..." value="<?= htmlspecialchars($motcle) ?>">
                    <button class="btn btn-search" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Résultats -->
        <?php if (empty($produits)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> Aucun produit trouvé pour votre recherche.
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($produits as $produit): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card product-card h-100">
                            <div class="product-img-container">
                                <img src="../picture/<?= htmlspecialchars($produit['image']) ?>" 
                                     class="product-img" alt="<?= htmlspecialchars($produit['nom']) ?>">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($produit['nom']) ?></h5>
                                <p class="card-text"><?= htmlspecialchars(substr($produit['description'], 0, 100)) ?>...</p>
                                <div class="product-price mt-auto">
                                    <?= number_format($produit['prix'], 2) ?> €
                                </div>
                                <div class="d-flex justify-content-between mt-3">
                                    <a href="details.php?id=<?= $produit['id'] ?>" class="btn btn-details">
                                        <i class="fas fa-eye me-1"></i> Détails
                                    </a>
                                    <form method="post" action="ajouter_panier.php" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $produit['id'] ?>">
                                        <button type="submit" class="btn btn-add-to-cart">
                                            <i class="fas fa-cart-plus me-1"></i> Ajouter
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?motcle=<?= urlencode($motcle) ?>&page=<?= $page - 1 ?>" aria-label="Previous">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link" href="?motcle=<?= urlencode($motcle) ?>&page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?motcle=<?= urlencode($motcle) ?>&page=<?= $page + 1 ?>" aria-label="Next">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>