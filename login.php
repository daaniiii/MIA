<?php
session_start();
require 'db.php';

$error = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    try {
        // On interroge la base de données
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? AND password = ?");
        $stmt->execute([$username, $password]);
        $user = $stmt->fetch();

        if ($user) {
            // 1. On crée la session
            $_SESSION['admin_ok'] = true;
            
            // 2. On utilise JavaScript pour rediriger (plus fiable que PHP dans certains cas)
            echo "<script>window.location.href='admin_dashboard.php';</script>";
            exit();
        } else {
            $error = "Identifiants incorrects.";
        }
    } catch (PDOException $e) {
        $error = "Erreur : " . $e->getMessage();
    }
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Admin - MIA Cameroun</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="css/bootstrap.min.css">

    <style>
        /* ===== REPRISE EXACTE DE TON STYLE ===== */
        body {
            background-color: #0f1117;
            color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        /* Dégradé lumineux en arrière-plan */
        .hero-bg::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(0,122,61,0.4), rgba(206,17,38,0.3), rgba(252,209,22,0.3));
            filter: blur(120px);
            animation: pulse 6s infinite alternate;
            z-index: -1;
        }

        @keyframes pulse {
            from { transform: translate(-50%, -50%) scale(1); }
            to { transform: translate(-50%, -50%) scale(1.2); }
        }

        /* Boîte de connexion stylisée */
        .login-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: fadeUp 1s ease;
            position: relative;
            z-index: 2;
        }

        .login-container h2 {
            font-weight: bold;
            margin-bottom: 30px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 20px;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-color: #FCD116;
            box-shadow: 0 0 10px rgba(252,209,22,0.3);
        }

        /* Bouton dégradé aux couleurs du Cameroun */
        .btn-custom {
            background: linear-gradient(to right, #007A3D, #CE1126, #FCD116);
            border: none;
            color: white;
            padding: 12px;
            font-weight: bold;
            width: 100%;
            transition: 0.4s;
        }

        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(252,209,22,0.5);
        }

        /* Étoile animée */
        .flag-star {
            position: absolute;
            top: 15px;
            left: 15px;
            font-size: 30px;
            color: #FCD116;
            animation: rotateStar 5s linear infinite;
        }

        @keyframes rotateStar {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes fadeUp {
            from {opacity:0; transform:translateY(30px);}
            to {opacity:1; transform:translateY(0);}
        }
    </style>
</head>
<body>

<div class="hero-bg"></div>
<div class="flag-star">★</div>

<div class="login-container">
    <img src="logo.png" alt="MIA" style="height: 60px; margin-bottom: 20px;">
    <h2>Espace Admin</h2>
    
    <?php if ($error): ?>
        <div class="alert alert-danger py-2 small" style="background: rgba(206,17,38,0.2); border: none; color: #ff8080;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <input type="text" name="username" class="form-control" placeholder="Utilisateur" required>
        <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
        <button type="submit" name="login" class="btn btn-custom">SE CONNECTER</button>
    </form>
    
    <div class="mt-4">
        <a href="index.php" style="color: #aaa; text-decoration: none; font-size: 0.9rem;">← Retour au site</a>
    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
