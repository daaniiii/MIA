<?php
require 'db.php';
try {
    $query = $pdo->query("SELECT * FROM programmes ORDER BY date_creation DESC");
    $programmes = $query->fetchAll();
} catch (PDOException $e) { $programmes = []; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MIA Cameroun - Programmes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="css/bootstrap.min.css">

    <style>
        /* ===== STYLE RECOPIÉ À 100% DE TON INDEX ===== */
        body {
            background-color: #0f1117;
            color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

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

        /* ===== HERO (Utilisé ici pour le fond et le titre) ===== */
        .hero {
            min-height: 100vh; /* Permet à la page de défiler si le contenu dépasse */
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            text-align: center;
            position: relative;
            padding-top: 120px;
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
            z-index: 1;
        }

        @keyframes pulse {
            from { transform: scale(1); }
            to { transform: scale(1.2); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            width: 100%;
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

        /* Bouton & Cartes */
        .btn-custom {
            background: linear-gradient(to right, #007A3D, #CE1126, #FCD116);
            border: none;
            color: white;
            padding: 10px 20px;
            font-weight: bold;
            transition: 0.4s;
        }

        .card-program {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            color: white;
            text-align: left;
            transition: 0.3s;
        }

        .card-program:hover {
            border-color: #FCD116;
            transform: translateY(-5px);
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
            position: relative;
            z-index: 2;
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }
    </style>
</head>
<body>

<div class="flag-star">★</div>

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
                <li class="nav-item"><a class="nav-link" href="apropos.php">À propos</a></li>
                <li class="nav-item"><a class="nav-link active" href="programmes.php">Programmes</a></li>
                                        <li class="nav-item"><a class="nav-link" href="mes_formations.php" style="color: #FCD116 !important; font-weight: bold;">Mes Inscriptions</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            </ul>
                                        
                                        

                                        
        </div>
    </div>
</nav>

<section class="hero">
    <div class="hero-content container">
        <h1>Nos Programmes</h1>
        <p>Innovation • Technologie • Excellence</p>
        
        <div class="row g-4 mt-5 mb-5">
            <?php if (empty($programmes)): ?>
                <div class="col-12">
                    <p class="mt-5">Aucun programme n'est disponible pour le moment.</p>
                </div>
            <?php else: ?>
                <?php foreach ($programmes as $p): ?>
                <div class="col-md-4">
                    <div class="card card-program p-4">
                        <span class="badge mb-3" style="background:#CE1126; width:fit-content;"><?php echo htmlspecialchars($p['type']); ?></span>
                        <h3 class="h5 fw-bold"><?php echo htmlspecialchars($p['titre']); ?></h3>
                        <p class="small text-secondary"><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
                                        <button class="btn btn-custom w-100 mt-3"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalInscription"
                                                onclick="preparerInscription('<?= $p['id'] ?>', '<?= htmlspecialchars($p['titre']) ?>')">
                                            Suivre
                                        </button>

                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
                                        <div class="modal fade" id="modalInscription" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content" style="background: #1a1d24; color: white; border: 1px solid #FCD116; border-radius: 20px;">
                                                    <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                                                        <h5 class="modal-title fw-bold">S'inscrire à : <span id="nomFormation" class="text-warning"></span></h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="inscription.php" method="POST">
                                                        <div class="modal-body p-4">
                                                            <input type="hidden" name="programme_id" id="inputProgId">
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label text-secondary small">Nom complet</label>
                                                                <input type="text" name="nom" class="form-control" style="background: rgba(255,255,255,0.05); color: white; border: 1px solid rgba(255,255,255,0.2);" placeholder="Votre nom" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label text-secondary small">Email</label>
                                                                <input type="email" name="email" class="form-control" style="background: rgba(255,255,255,0.05); color: white; border: 1px solid rgba(255,255,255,0.2);" placeholder="votre@email.com" required>
                                                            </div>
                                                        </div>
                                                        <div class="p-4 pt-0">
                                                            <button type="submit" class="btn btn-custom w-100 py-2">VALIDER L'INSCRIPTION</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <script>
                                            // Cette fonction remplit le formulaire avec les infos de la carte cliquée
                                            function preparerInscription(id, titre) {
                                                document.getElementById('inputProgId').value = id;
                                                document.getElementById('nomFormation').innerText = titre;
                                            }
                                        </script>


<footer>
    © <?php echo date("Y"); ?> MIA Cameroun - Tous droits réservés
</footer>

<script src="js/bootstrap.bundle.min.js"></script>

</body>
</html>

