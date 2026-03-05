<?php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>À propos - MIA Cameroun</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="css/bootstrap.min.css">

    <style>
        body {
            background-color: #0f1117;
            color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        /* NAVBAR */
        .navbar {
            background-color: rgba(15,17,23,0.95);
            backdrop-filter: blur(10px);
        }

        .navbar-brand img {
            height: 45px;
        }

        .nav-link {
            color: white !important;
            margin-left: 15px;
            position: relative;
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

        .navbar-toggler-icon {
            filter: invert(1);
        }

        /* HERO */
        .hero {
            padding: 150px 20px 80px;
            text-align: center;
            position: relative;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(0,122,61,0.3), rgba(206,17,38,0.3), rgba(252,209,22,0.2));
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
            font-weight: bold;
            animation: fadeDown 1.5s ease;
        }

        @keyframes fadeDown {
            from {opacity:0; transform:translateY(-40px);}
            to {opacity:1; transform:translateY(0);}
        }

        /* SECTION */
        .section {
            padding: 80px 20px;
        }

        .card-ia {
            background-color: #161b22;
            border-radius: 15px;
            padding: 30px;
            transition: 0.5s;
            border: 1px solid rgba(255,255,255,0.05);
            opacity: 0;
            transform: translateY(50px);
        }

        .card-ia:hover {
            transform: translateY(-10px);
            box-shadow: 0 0 25px rgba(252,209,22,0.3);
        }

        .icon {
            font-size: 40px;
            margin-bottom: 15px;
            background: linear-gradient(to right, #007A3D, #CE1126, #FCD116);
            -webkit-background-clip: text;
            color: transparent;
        }

        footer {
            background-color: #0b0c10;
            padding: 20px;
            text-align: center;
            color: #aaa;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="logo.png" alt="Logo MIA">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link active" href="apropos.php">À propos</a></li>
                <li class="nav-item"><a class="nav-link" href="programmes.php">Programmes</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <h1>Construire l'avenir de l'IA au Cameroun</h1>
        <p class="text-secondary mt-3">
            La MIA Cameroun œuvre pour la formation, la recherche et l'innovation en Intelligence Artificielle.
        </p>
    </div>
</section>

<!-- CONTENU -->
<section class="section">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-4">
                <div class="card-ia h-100 text-center">
                    <div class="icon">🤖</div>
                    <h4>Formation & Encadrement</h4>
                    <p>
                        Programmes certifiants en Machine Learning, Data Science,
                        Vision par ordinateur et IA générative.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-ia h-100 text-center">
                    <div class="icon">📊</div>
                    <h4>Recherche & Innovation</h4>
                    <p>
                        Développement de solutions IA adaptées aux réalités
                        économiques et sociales du Cameroun.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-ia h-100 text-center">
                    <div class="icon">🌍</div>
                    <h4>Impact National</h4>
                    <p>
                        Promotion de l’IA dans l’éducation, la santé,
                        l’agriculture et les services publics.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- SECTION VISION -->
<section class="section bg-dark text-center">
    <div class="container">
        <h2 class="mb-4">Notre Vision Stratégique</h2>
        <p class="text-secondary">
            Faire du Cameroun un pôle technologique africain en Intelligence Artificielle
            en développant des talents locaux compétitifs à l’échelle internationale.
        </p>
    </div>
</section>

<footer>
    © <?php echo date("Y"); ?> MIA Cameroun - Tous droits réservés
</footer>

<script src="js/bootstrap.bundle.min.js"></script>

<script>
    window.addEventListener("scroll", function() {
        document.querySelectorAll(".card-ia").forEach(function(card) {
            let position = card.getBoundingClientRect().top;
            let screenHeight = window.innerHeight;
            if(position < screenHeight - 100) {
                card.style.opacity = "1";
                card.style.transform = "translateY(0)";
                card.style.transition = "0.8s";
            }
        });
    });
</script>

</body>
</html>
