<?php
session_start();
require 'db.php';

// --- 1. SÉCURITÉ : On vérifie que c'est bien l'admin ---
if (!isset($_SESSION['admin_ok']) || $_SESSION['admin_ok'] !== true) {
    header("Location: login.php");
    exit();
}

// --- 2. LOGIQUE D'AJOUT (Le traitement) ---
if (isset($_POST['add_programme'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $niveau = $_POST['niveau'];

    try {
        $sql = "INSERT INTO programmes (titre, description, type, niveau) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titre, $description, $type, $niveau]);
        
        // Succès : on retourne au Dashboard
        header("Location: admin_dashboard.php");
        exit();
    } catch (PDOException $e) {
        $error = "Erreur lors de l'ajout : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Programme - MIA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    <style>
        body {
            background-color: #0f1117;
            color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        .hero-bg {
            position: fixed;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(0,122,61,0.3), rgba(206,17,38,0.2), rgba(252,209,22,0.2));
            filter: blur(120px);
            z-index: -1;
        }

        .add-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 550px;
        }

        h2 { font-weight: bold; color: #FCD116; text-align: center; margin-bottom: 30px; }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-color: #FCD116;
            box-shadow: none;
        }

        .btn-save {
            background: linear-gradient(to right, #007A3D, #CE1126, #FCD116);
            border: none; color: white; font-weight: bold; padding: 12px;
            width: 100%; transition: 0.3s;
        }

        .btn-save:hover { transform: scale(1.02); opacity: 0.9; }

        .flag-star {
            position: fixed; top: 15px; left: 15px; font-size: 30px;
            color: #FCD116; animation: rotateStar 5s linear infinite;
        }
        @keyframes rotateStar { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    </style>
</head>
<body>

<div class="hero-bg"></div>
<div class="flag-star">★</div>

<div class="add-card">
    <h2>Nouveau Programme</h2>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger py-2 small"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label class="text-secondary small">Titre de la formation</label>
        <input type="text" name="titre" class="form-control" placeholder="ex: Intelligence Artificielle Avancée" required>

        <label class="text-secondary small">Description</label>
        <textarea name="description" class="form-control" rows="3" placeholder="Détails du programme..." required></textarea>

        <div class="row">
            <div class="col-md-6">
                <label class="text-secondary small">Type</label>
                <select name="type" class="form-select">
                    <option value="Formation">Formation</option>
                    <option value="Atelier">Atelier</option>
                    <option value="Événement">Événement</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="text-secondary small">Niveau</label>
                <input type="text" name="niveau" class="form-control" placeholder="ex: Débutant / Expert" required>
            </div>
        </div>

        <button type="submit" name="add_programme" class="btn btn-save mt-3">ENREGISTRER DANS LA BASE</button>
        <a href="admin_dashboard.php" class="btn btn-link w-100 text-secondary mt-2 text-decoration-none">Annuler</a>
    </form>
</div>

</body>
</html>
