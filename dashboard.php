<?php
session_start();
if (!isset($_SESSION['connecter'])) {
    header("Location: login.php");
    exit();
}

$nom = $_SESSION['nom'];
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ShopZone</title>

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
        
        .dashboard-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: var(--blanc);
            border-radius: 12px;
            padding: 3rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .dashboard-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--bordeaux), var(--or));
        }
        
        .dashboard-title {
            font-family: 'Marcellus', serif;
            font-size: 2.2rem;
            color: var(--noir);
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .dashboard-title i {
            color: var(--bordeaux);
            margin-right: 12px;
        }
        
        .user-email {
            color: #666;
            font-size: 1rem;
            margin-bottom: 2.5rem;
            display: inline-block;
            padding: 0.5rem 1rem;
            background-color: rgba(216, 196, 166, 0.1);
            border-radius: 20px;
        }
        
        .dashboard-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .dashboard-menu li {
            margin-bottom: 1rem;
        }
        
        .dashboard-btn {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            width: 100%;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            border: 1px solid #eee;
            background-color: var(--blanc);
            color: var(--noir);
            font-weight: 500;
            text-align: left;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .dashboard-btn i {
            margin-right: 12px;
            font-size: 1.2rem;
            color: var(--bordeaux);
            transition: all 0.3s ease;
        }
        
        .dashboard-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border-color: var(--taupe);
        }
        
        .dashboard-btn:hover i {
            transform: scale(1.1);
        }
        
        .dashboard-btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background-color: var(--bordeaux);
            transition: all 0.3s ease;
        }
        
        .dashboard-btn:hover::after {
            width: 8px;
        }
        
        .btn-products {
            border-left-color: var(--bordeaux);
        }
        
        .btn-categories {
            border-left-color: var(--or);
        }
        
        .btn-logout {
            border-left-color: #dc3545;
        }
        
        .btn-logout i {
            color: #dc3545;
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 2rem 1.5rem;
                margin: 0 1rem;
            }
            
            .dashboard-title {
                font-size: 1.8rem;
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
                <span class="me-3"><?= htmlspecialchars($nom) ?></span>
                <a href="../logout.php" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="dashboard-container text-center">
            <h1 class="dashboard-title">
                <i class="fas fa-tachometer-alt"></i> Tableau de bord
            </h1>
            <div class="user-email">
                <i class="fas fa-envelope me-2"></i> <?= htmlspecialchars($email) ?>
            </div>
            
            <ul class="dashboard-menu">
                <li>
                    <a href="gestion_produits.php" class="dashboard-btn btn-products">
                        <i class="fas fa-box-open"></i>
                        <span>Gestion des produits</span>
                    </a>
                </li>
                <li>
                    <a href="gestion_categories.php" class="dashboard-btn btn-categories">
                        <i class="fas fa-tags"></i>
                        <span>Gestion des catégories</span>
                    </a>
                </li>
                <li>
                    <a href="logout.php" class="dashboard-btn btn-logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 