<?php
require 'db.php';

$message_sent = false;

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    if (!empty($nom) && !empty($email) && !empty($message)) {
        $sql = "INSERT INTO contacts (nom, email, message) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$nom, $email, $message])) {
            $message_sent = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact - MIA Cameroun</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="css/bootstrap.min.css">

    <style>
        /* ===== STYLE EXACTEMENT IDENTIQUE À INDEX.PHP ===== */
        body {
            background-color: #0f1117;
            color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        .navbar {
            background-color: rgba(15,17,23,0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .navbar-brand img { height: 45px; }

        .nav-link {
            color: white !important;
            margin-left: 15px;
            position: relative;
            transition: 0.3s;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            width: 0%; height: 2px; left: 0; bottom: -5px;
            background: linear-gradient(to right, #007A3D, #CE1126, #FCD116);
            transition: 0.4s;
        }

        .nav-link:hover::after { width: 100%; }

        .hero {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            padding-top: 100px;
            padding-bottom: 50px;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(0,122,61,0.4), rgba(206,17,38,0.3), rgba(252,209,22,0.3));
            filter: blur(120px);
            animation: pulse 6s infinite alternate;
            z-index: 1;
        }

        @keyframes pulse { from { transform: scale(1); } to { transform: scale(1.2); } }

        .form-container {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            max-width: 600px;
            width: 100%;
            animation: fadeUp 1.5s ease;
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
            box-shadow: none;
        }

        .btn-custom {
            background: linear-gradient(to right, #007A3D, #CE1126, #FCD116);
            border: none;
            color: white;
            padding: 12px;
            font-weight: bold;
            transition: 0.4s;
            width: 100%;
        }

        .btn-custom:hover {
            transform: scale(1.02);
            box-shadow: 0 0 20px rgba(252,209,22,0.4);
        }

        .flag-star {
            position: absolute; top: 15px; left: 15px; font-size: 30px;
            color: #FCD116; animation: rotateStar 5s linear infinite;
        }

        @keyframes rotateStar { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        footer {
            background-color: #0b0c10;
            padding: 20px;
            text-align: center;
            color: #aaa;
            position: relative;
            z-index: 2;
        }

        @keyframes fadeUp {
            from {opacity:0; transform:translateY(40px);}
            to {opacity:1; transform:translateY(0);}
        }
    </style>
</head>
<body>

<div class="flag-star">★</div>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php"><img src="logo.png" alt="Logo MIA"></a>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="apropos.php">À propos</a></li>
                <li class="nav-item"><a class="nav-link" href="programmes.php">Programmes</a></li>
                <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="form-container">
        <h2 class="text-center mb-4 fw-bold">Contactez-nous</h2>
        
        <?php if ($message_sent): ?>
            <div class="alert alert-success bg-success text-white border-0">
                Votre message a été envoyé avec succès !
            </div>
        <?php endif; ?>

        <form action="contact.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Nom complet</label>
                <input type="text" name="nom" class="form-control" placeholder="Ex: Jean Dupont" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Adresse Email</label>
                <input type="email" name="email" class="form-control" placeholder="nom@exemple.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea name="message" class="form-control" rows="5" placeholder="Votre message..." required></textarea>
            </div>
            <button type="submit" class="btn btn-custom">Envoyer le message</button>
        </form>
    </div>
</section>

<footer>
    © <?php echo date("Y"); ?> MIA Cameroun - Tous droits réservés
</footer>

<script src="js/bootstrap.bundle.min.js"></script>

</body>
</html>

