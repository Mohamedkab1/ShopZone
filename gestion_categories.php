<?php
include 'db.php';
session_start();

if (!isset($_SESSION['connecter']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['nom'])) {
    $nom = trim($_POST['nom']);
    if (!empty($nom)) {
        $stmt = $connexion->prepare("INSERT INTO CATEGORIE (nom) VALUES (:nom)");
        $stmt->execute(['nom' => $nom]);
        header("Location: gestion_categories.php");
        exit();
    }
}

$categories = $connexion->query("SELECT * FROM CATEGORIE ORDER BY id")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des catégories - ShopZone</title>
    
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
        }
        
        .table {
            width: 100%;
            margin-bottom: 2rem;
            background-color: var(--blanc);
        }
        
        .table thead th {
            font-weight: 600;
            color: var(--blanc);
            border-bottom: none;
            padding: 1rem;
            background-color: var(--bordeaux);
        }
        
        .table tbody td {
            padding: 1.2rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .badge-category {
            background-color: var(--taupe);
            color: var(--noir);
            font-weight: 500;
            padding: 0.5rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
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
        
        .btn-products {
            background-color: var(--bordeaux);
            color: var(--blanc);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-products:hover {
            background-color: #7a0000;
            transform: translateY(-2px);
        }
        
        .btn-add-category {
            background-color: var(--bordeaux);
            color: var(--blanc);
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-add-category:hover {
            background-color: #7a0000;
            transform: translateY(-2px);
        }
        
        .form-control {
            border-radius: 6px;
            padding: 0.8rem 1rem;
            border: 1px solid var(--taupe);
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--bordeaux);
            box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
        }
        
        .form-section {
            background-color: rgba(216, 196, 166, 0.1);
            padding: 1.5rem;
            border-radius: 8px;
            margin-top: 2rem;
        }
        
        .form-title {
            font-family: 'Marcellus', serif;
            font-size: 1.5rem;
            color: var(--noir);
            margin-bottom: 1.5rem;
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
            
            .btn-edit, .btn-delete, .btn-products {
                width: 100%;
                margin-bottom: 0.5rem;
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
        <div class="admin-container">
            <a href="dashboard.php" class="btn btn-back">
                <i class="fas fa-arrow-left me-2"></i> Retour au tableau de bord
            </a>
            
            <h1 class="page-title">
                <i class="fas fa-tags me-2"></i> Gestion des catégories
            </h1>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($categories) > 0): ?>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td><?= htmlspecialchars($cat['id']) ?></td>
                                    <td>
                                        <span class="badge-category">
                                            <?= htmlspecialchars($cat['nom']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-2">
                                            <a href="modifier.php?id=<?= $cat['id'] ?>" 
                                               class="btn btn-edit">
                                                <i class="fas fa-edit me-1"></i> Modifier
                                            </a>
                                            <a href="supprimer_categorie.php?id=<?= $cat['id'] ?>" 
                                               class="btn btn-delete"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                                <i class="fas fa-trash-alt me-1"></i> Supprimer
                                            </a>
                                            <a href="produits_categorie.php?id=<?= $cat['id'] ?>" 
                                               class="btn btn-products">
                                                <i class="fas fa-boxes me-1"></i> Produits
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    <i class="fas fa-tags me-2"></i> Aucune catégorie trouvée
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="form-section">
                <h2 class="form-title">
                    <i class="fas fa-plus-circle me-2"></i> Ajouter une nouvelle catégorie
                </h2>
                <form method="POST" action="" class="row g-3">
                    <div class="col-md-8">
                        <input type="text" name="nom" id="nom" 
                               class="form-control" 
                               placeholder="Nom de la catégorie" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-add-category w-100">
                            <i class="fas fa-plus me-2"></i> Ajouter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 