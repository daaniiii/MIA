<?php
session_start();
// On vérifie la clé 'admin_ok' qu'on a créée dans le login juste au-dessus
if (!isset($_SESSION['admin_ok']) || $_SESSION['admin_ok'] !== true) {
    header("Location: login.php");
    exit();
}
require 'db.php';
// ... le reste de ton code de modification ...


// 1. Récupérer les données actuelles du programme
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $pdo->prepare("SELECT * FROM programmes WHERE id = ?");
$stmt->execute([$id]);
$programme = $stmt->fetch();

if (!$programme) {
    die("Programme introuvable.");
}

// 2. Traiter la mise à jour (UPDATE)
if (isset($_POST['update'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $niveau = $_POST['niveau'];

    $sql = "UPDATE programmes SET titre = ?, description = ?, type = ?, niveau = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titre, $description, $type, $niveau, $id]);

    header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le Programme - MIA</title>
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

        .edit-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 600px;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-color: #FCD116;
            box-shadow: none;
        }

        .btn-update {
            background: linear-gradient(to right, #007A3D, #CE1126, #FCD116);
            border: none; color: white; font-weight: bold; padding: 12px;
        }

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

<div class="edit-card">
    <h2 class="text-center mb-4 fw-bold">Modifier le Programme</h2>
    
    <form method="POST">
        <div class="mb-3">
            <label class="form-label text-secondary">Titre de la formation</label>
            <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($programme['titre']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label text-secondary">Description</label>
            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($programme['description']) ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label text-secondary">Type</label>
                <select name="type" class="form-select">
                    <option value="Formation" <?= $programme['type'] == 'Formation' ? 'selected' : '' ?>>Formation</option>
                    <option value="Atelier" <?= $programme['type'] == 'Atelier' ? 'selected' : '' ?>>Atelier</option>
                    <option value="Événement" <?= $programme['type'] == 'Événement' ? 'selected' : '' ?>>Événement</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label text-secondary">Niveau</label>
                <input type="text" name="niveau" class="form-control" value="<?= htmlspecialchars($programme['niveau']) ?>" required>
            </div>
        </div>

        <button type="submit" name="update" class="btn btn-update w-100 mt-3">ENREGISTRER LES MODIFICATIONS</button>
        <a href="admin_dashboard.php" class="btn btn-link w-100 text-secondary mt-2 text-decoration-none">Annuler et revenir</a>
    </form>
</div>

</body>
</html>
