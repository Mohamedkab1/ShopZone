<?php
session_start();
require 'db.php';

$message = '';

if (isset($_POST['email']) && isset($_POST['password'])) {
    if (empty($_POST['email']) || empty($_POST['password'])) {
        $message = '<div class="alert">⚠️ Tous les champs sont obligatoires</div>';
        header("Location: login.php?error=" . urlencode($message));
        exit;
    } else {
        $email = $_POST['email'];
        $password = $_POST["password"];
        $req = "SELECT * FROM utilisateur WHERE email = :email AND mot_de_passe = :password";
        $res = $connexion->prepare($req);
        $res->bindValue(':email', $email);
        $res->bindValue(':password', $password);
        $res->execute();
        $row = $res->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $_SESSION["connecter"] = true;
            $_SESSION["email"] = $row["email"];
            $_SESSION["nom"] = $row["nom"];
            $_SESSION["role"] = $row["role"];
            if ($row["role"] === "admin") {
                header("Location: dashboard.php");
                exit;
            } elseif ($row["role"]==="user") {
                header("Location: client/produits.php");
                exit;
            }
        } else {
            $message = '<div class="alert">🔐 Identifiants incorrects</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | ShopZone</title>
    
    <!-- Polices Google -->
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Icônes -->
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
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--beige);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--noir);
            line-height: 1.6;
            background-image: url('https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            background-blend-mode: overlay;
            background-color: rgba(245, 241, 232, 0.9);
        }
        
        .login-container {
            width: 100%;
            max-width: 440px;
            background: var(--blanc);
            padding: 3rem;
            border-radius: 12px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--bordeaux), var(--or));
        }
        
        .brand {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        
        .brand-logo {
            font-size: 2.8rem;
            color: var(--bordeaux);
            margin-bottom: 0.5rem;
        }
        
        .brand-name {
            font-family: 'Marcellus', serif;
            font-size: 2.2rem;
            color: var(--noir);
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }
        
        .brand-tagline {
            font-size: 0.9rem;
            color: #666;
            font-weight: 300;
        }
        
        .alert {
            padding: 0.8rem 1rem;
            margin-bottom: 1.5rem;
            border-radius: 6px;
            background-color: #fff8f8;
            color: var(--bordeaux);
            font-size: 0.9rem;
            text-align: center;
            border: 1px solid #ffecec;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: #555;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 0.9rem 1rem;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background-color: #fafafa;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--taupe);
            background-color: var(--blanc);
            box-shadow: 0 0 0 3px rgba(216, 196, 166, 0.2);
        }
        
        .btn {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background-color: var(--bordeaux);
            color: var(--blanc);
            margin-top: 0.5rem;
        }
        
        .btn-primary:hover {
            background-color: #7a0000;
            transform: translateY(-2px);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .links {
            display: flex;
            justify-content: space-between;
            margin-top: 1.5rem;
            font-size: 0.85rem;
        }
        
        .links a {
            color: #666;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .links a:hover {
            color: var(--bordeaux);
            text-decoration: underline;
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 1.8rem 0;
            color: #999;
            font-size: 0.8rem;
        }
        
        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #eee;
        }
        
        .divider::before {
            margin-right: 1rem;
        }
        
        .divider::after {
            margin-left: 1rem;
        }
        
        .footer {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.8rem;
            color: #999;
        }
        
        @media (max-width: 576px) {
            .login-container {
                padding: 2rem 1.5rem;
                margin: 0 1rem;
            }
            
            .brand-name {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="brand">
        <div class="brand-logo">
            <i class="fas fa-store-alt"></i>
        </div>
        <h1 class="brand-name">ShopZone</h1>
        <p class="brand-tagline">Votre destination shopping premium</p>
    </div>
    
    <?= $message ?>
    
    <form method="post" action="">
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="votre@email.com" required>
        </div>
        
        <div class="form-group">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
        </div>
        
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-sign-in-alt"></i> Se connecter
        </button>
    </form>
    
    <div class="links">
        <a href="#"><i class="fas fa-key"></i> Mot de passe oublié ?</a>
        <a href="register.php"><i class="fas fa-user-plus"></i> Créer un compte</a>
    </div>
    
    <div class="divider">ou continuer avec</div>
    
    <div class="footer">
        <p>En vous connectant, vous acceptez nos <a href="#">Conditions d'utilisation</a></p>
    </div>
</div>

</body>
</html> 