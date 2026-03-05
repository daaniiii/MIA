<?php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MIA Cameroun</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap LOCAL -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <style>
        body {
            background-color: #0f1117;
            color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            scroll-behavior: smooth;
            overflow-x: hidden;
        }
/* Conteneur des boutons flottants */
.floating-container {
    position: fixed;
    top: 110px; /* Positionné sous la navbar */
    right: 30px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    z-index: 3000;
}

/* Bouton rond minimaliste */
.btn-float {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.03); /* Très léger pour l'élégance */
    backdrop-filter: blur(10px); /* Effet flou pro */
    border: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    text-decoration: none;
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 0.5px;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.8);
}

/* Texte en majuscule pour la propreté */
.btn-float span {
    text-transform: uppercase;
    margin-top: 2px;
}

/* État Hover : Éclat aux couleurs du Cameroun */
.btn-float:hover {
    transform: translateY(-5px);
    border-color: #FCD116; /* Jaune MIA au survol */
    color: #FCD116;
    background: rgba(255, 255, 255, 0.08);
}

/* Icône ou petit point de couleur pour distinguer */
.dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    margin-bottom: 4px;
}
.dot-user { background: #007A3D; } /* Vert */
.dot-admin { background: #CE1126; } /* Rouge */



        /* ===== NAVBAR ===== */
        .navbar {
            background-color: rgba(15,17,23,0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .navbar-brand img {
            height: 45px;
        }

        .nav-link {
            color: white !important;
            margin-left: 15px;
            position: relative;
            transition: 0.3s;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            width: 0%;
            height: 2px;
            left: 0;
            bottom: -5px;
            background: linear-gradient(to right, #007A3D, #CE1126, #FCD116);
            transition: 0.4s;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* ===== HERO ===== */
        .hero {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* Dégradé lumineux subtil */
        .hero::before {
            content: "";
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(0,122,61,0.4), rgba(206,17,38,0.3), rgba(252,209,22,0.3));
            filter: blur(120px);
            animation: pulse 6s infinite alternate;
        }

        @keyframes pulse {
            from { transform: scale(1); }
            to { transform: scale(1.2); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
            animation: fadeDown 1.5s ease;
        }

        .hero p {
            color: #ccc;
            animation: fadeUp 2s ease;
        }

        /* Petite étoile drapeau */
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

        /* Bouton */
        .btn-custom {
            background: linear-gradient(to right, #007A3D, #CE1126, #FCD116);
            border: none;
            color: white;
            padding: 12px 25px;
            font-weight: bold;
            transition: 0.4s;
        }

        .btn-custom:hover {
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(252,209,22,0.6);
        }

        /* Animations */
        @keyframes fadeDown {
            from {opacity:0; transform:translateY(-40px);}
            to {opacity:1; transform:translateY(0);}
        }

        @keyframes fadeUp {
            from {opacity:0; transform:translateY(40px);}
            to {opacity:1; transform:translateY(0);}
        }

        footer {
            background-color: #0b0c10;
            padding: 20px;
            text-align: center;
            color: #aaa;
        }

        /* Burger icon blanc */
        .navbar-toggler {
            border-color: rgba(255,255,255,0.3);
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }
    </style>
</head>
<body>

<!-- Étoile animée -->
<div class="flag-star">★</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="logo.png" alt="Logo MIA">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
                                        <ul class="navbar-nav ms-auto">
                                            <li class="nav-item">
                                                <a class="nav-link active" href="index.php">Accueil</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="apropos.php">À propos</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="programmes.php">Programmes</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="contact.php">Contact</a>
                                            </li>
                                        </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
                                        <div class="floating-container">
                                            <a href="programmes.php" class="btn-float">
                                                <div class="dot dot-user"></div>
                                                <span>Suivre</span>
                                            </a>

                                            <a href="login.php" class="btn-float">
                                                <div class="dot dot-admin"></div>
                                                <span>Admin</span>
                                            </a>
                                        </div>


    <div class="hero-content">
        <h1>Maison de l'Intelligence Artificielle</h1>
        <p>Innovation • Technologie • Excellence</p>
        <br>
        <a href="#" class="btn btn-custom">Découvrir</a>
    </div>
</section>

<footer>
    © <?php echo date("Y"); ?> MIA Cameroun - Tous droits réservés
</footer>

<!-- Bootstrap LOCAL -->
<script src="js/bootstrap.bundle.min.js"></script>

</body>
</html>
