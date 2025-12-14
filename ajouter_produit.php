<?php 
include 'db.php'; 
session_start();

if (!isset($_SESSION['connecter']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$id_categorie = $_GET['id_categorie'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $id_categorie = isset($_POST['id_categorie']) && $_POST['id_categorie'] !== '' ? (int)$_POST['id_categorie'] : null;
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if ($image) {
        move_uploaded_file($tmp, 'picture/' . $image);
    }

    if ($id_categorie === null) {
        echo "<div class='alert alert-danger'>Veuillez sélectionner une catégorie.</div>";
        exit;
    }

    $stmt = $connexion->prepare("INSERT INTO produit (nom, description, prix, image, id_categorie) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $description, $prix, $image, $id_categorie]);

    header("Location: produits_categorie.php?id=$id_categorie");
    exit;
}

// Récupérer toutes les catégories pour le menu déroulant
$requete_categories = 'SELECT * FROM categorie';
$resultat_categories = $connexion->query($requete_categories);
$categories = $resultat_categories->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un produit - ShopZone</title>
    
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
        
        .add-container {
            max-width: 700px;
            margin: 0 auto;
            background-color: var(--blanc);
            border-radius: 12px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .add-container::before {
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
        
        .form-label {
            font-weight: 500;
            color: var(--noir);
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 0.8rem 1rem;
            border: 1px solid var(--taupe);
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--bordeaux);
            box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
        }
        
        textarea.form-control {
            min-height: 120px;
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
        }
        
        .btn-add:hover {
            background-color: #7a0000;
            transform: translateY(-2px);
        }
        
        .file-input-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--noir);
        }
        
        .file-input-info {
            font-size: 0.85rem;
            color: #666;
            margin-top: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .add-container {
                padding: 1.5rem;
                margin: 0 1rem;
            }
            
            .page-title {
                font-size: 1.6rem;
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
        <div class="add-container">
            <a href="produits_categorie.php?id=<?= $id_categorie ?>" class="btn btn-back">
                <i class="fas fa-arrow-left me-2"></i> Retour aux produits
            </a>
            
            <h1 class="page-title">
                <i class="fas fa-plus-circle me-2"></i> Ajouter un produit
            </h1>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label for="nom" class="form-label">Nom du produit</label>
                    <input type="text" name="nom" id="nom" class="form-control" required>
                </div>
                
                <div class="mb-4">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="5" required></textarea>
                </div>
                
                <div class="mb-4">
                    <label for="prix" class="form-label">Prix (€)</label>
                    <input type="number" step="0.01" name="prix" id="prix" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label for="id_categorie" class="form-label">Catégorie</label>
                    <select name="id_categorie" required>
    <option value="">-- Choisir une catégorie --</option>
    <!-- Boucle PHP pour afficher les catégories -->
    <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
    <?php endforeach; ?>
</select>
                </div>
                
                <div class="mb-4">
                    <label class="file-input-label">Image du produit</label>
                    <input type="file" name="image" id="image" class="form-control" required>
                    <p class="file-input-info">Format recommandé : JPG/PNG, 500x500 pixels</p>
                </div>
                
                <input type="hidden" name="id_categorie" value="<?= htmlspecialchars($id_categorie) ?>">
                
                <div class="text-end mt-5">
                    <button type="submit" class="btn btn-add">
                        <i class="fas fa-save me-2"></i> Ajouter le produit
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>