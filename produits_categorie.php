<?php 
include 'db.php'; 
session_start();

if (!isset($_SESSION['connecter']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: gestion_categories.php');
    exit;
}

$id = $_GET['id'];  // ID de la catégorie

// Récupérer le nom de la catégorie
$stmtCat = $connexion->prepare("SELECT nom FROM CATEGORIE WHERE id = ?");
$stmtCat->execute([$id]);
$categorie = $stmtCat->fetch();

// Récupérer les produits de la catégorie
$stmt = $connexion->prepare("SELECT * FROM PRODUIT WHERE id_categorie = ? ORDER BY nom");
$stmt->execute([$id]);
$produits = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits par catégorie - ShopZone</title>
    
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
        
        .products-container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: var(--blanc);
            border-radius: 12px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .products-container::before {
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
        
        .category-name {
            color: var(--bordeaux);
            font-weight: 600;
        }
        
        .btn-back {
            background-color: var(--taupe);
            color: var(--noir);
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-bottom: 2rem;
        }
        
        .btn-back:hover {
            background-color: #c5b08d;
            transform: translateY(-2px);
        }
        
        .btn-add {
            background-color: var(--bordeaux);
            color: var(--blanc);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-bottom: 2rem;
        }
        
        .btn-add:hover {
            background-color: #7a0000;
            transform: translateY(-2px);
        }
        
        .product-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            background-color: var(--blanc);
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .product-img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px 8px 0 0;
        }
        
        .product-body {
            padding: 1.5rem;
        }
        
        .product-title {
            font-family: 'Marcellus', serif;
            font-size: 1.2rem;
            color: var(--noir);
            margin-bottom: 0.5rem;
        }
        
        .product-price {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--bordeaux);
            margin-bottom: 1rem;
        }
        
        .product-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            line-height: 1.6;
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
        
        .alert-info {
            background-color: rgba(216, 196, 166, 0.3);
            border: none;
            color: #5a4a3a;
            border-radius: 6px;
            padding: 1.5rem;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .products-container {
                padding: 1.5rem;
                margin: 0 1rem;
            }
            
            .page-title {
                font-size: 1.6rem;
            }
            
            .product-img {
                height: 120px;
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
                <a href="../logout.php" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="products-container">
            <a href="gestion_categories.php" class="btn btn-back">
                <i class="fas fa-arrow-left me-2"></i> Retour aux catégories
            </a>
            
            <h1 class="page-title">
                <i class="fas fa-boxes me-2"></i> Produits de la catégorie 
                <span class="category-name"><?= htmlspecialchars($categorie['nom']) ?></span>
            </h1>
            
            <div class="text-center">
                <a href="ajouter_produit.php?id_categorie=<?= $id ?>" class="btn btn-add">
                    <i class="fas fa-plus-circle me-2"></i> Ajouter un produit
                </a>
            </div>
            
            <?php if (count($produits) > 0): ?>
                <div class="row">
                    <?php foreach ($produits as $prod): ?>
                        <div class="col-md-6 mb-4">
                            <div class="product-card h-100">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        <img src="picture/<?= htmlspecialchars($prod['image']) ?>" 
                                             class="product-img" 
                                             alt="<?= htmlspecialchars($prod['nom']) ?>">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="product-body">
                                            <h3 class="product-title"><?= htmlspecialchars($prod['nom']) ?></h3>
                                            <div class="product-price"><?= number_format($prod['prix'], 2) ?> DH</div>
                                            <p class="product-description"><?= htmlspecialchars(substr($prod['description'], 0, 100)) ?>...</p>
                                            <div class="d-flex gap-2">
                                                <a href="modifier_produit.php?id=<?= $prod['id'] ?>" 
                                                   class="btn btn-edit">
                                                    <i class="fas fa-edit me-1"></i> Modifier
                                                </a>
                                                <a href="supprimer_produit.php?id=<?= $prod['id'] ?>&id_categorie=<?= $id ?>" 
                                                   class="btn btn-delete"
                                                   onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
                                                    <i class="fas fa-trash-alt me-1"></i> Supprimer
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-box-open me-2"></i> Aucun produit trouvé dans cette catégorie
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 