<?php
session_start();
require 'db.php';

// 1. SÉCURITÉ : Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_ok']) || $_SESSION['admin_ok'] !== true) {
    header("Location: login.php");
    exit();
}

// 2. RÉCUPÉRER L'ID : On vérifie quel programme on doit modifier
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: admin_dashboard.php");
    exit();
}

// 3. CHARGER LES DONNÉES ACTUELLES
$stmt = $pdo->prepare("SELECT * FROM programmes WHERE id = ?");
$stmt->execute([$id]);
$programme = $stmt->fetch();

if (!$programme) {
    die("Erreur : Ce programme n'existe pas dans la base de données.");
}

// 4. TRAITEMENT DE LA MISE À JOUR (Quand on clique sur Enregistrer)
if (isset($_POST['update_programme'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $niveau = $_POST['niveau'];

    try {
        $sql = "UPDATE programmes SET titre = ?, description = ?, type = ?, niveau = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titre, $description, $type, $niveau, $id]);
        
        // Succès : on retourne au Dashboard pour voir le changement
        header("Location: admin_dashboard.php");
        exit();
    } catch (PDOException $e) {
        $error = "Erreur de mise à jour : " . $e->getMessage();
    }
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
            padding: 20px;
        }

        .hero-bg {
            position: fixed;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(0,122,61,0.2), rgba(206,17,38,0.1), rgba(252,209,22,0.1));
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

        h2 { font-weight: bold; color: #FCD116; text-align: center; margin-bottom: 30px; }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .btn-update {
            background: linear-gradient(to right, #007A3D, #CE1126, #FCD116);
            border: none; color: white; font-weight: bold; padding: 12px;
            width: 100%; margin-top: 10px;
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

<div class="edit-card shadow">
    <h2>Modifier la Formation</h2>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger py-2 small"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label class="text-secondary small">Titre</label>
        <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($programme['titre']) ?>" required>

        <label class="text-secondary small">Description</label>
        <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($programme['description']) ?></textarea>

        <div class="row">
            <div class="col-md-6">
                <label class="text-secondary small">Type</label>
                <select name="type" class="form-select">
                    <option value="Formation" <?= $programme['type'] == 'Formation' ? 'selected' : '' ?>>Formation</option>
                    <option value="Atelier" <?= $programme['type'] == 'Atelier' ? 'selected' : '' ?>>Atelier</option>
                    <option value="Événement" <?= $programme['type'] == 'Événement' ? 'selected' : '' ?>>Événement</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="text-secondary small">Niveau</label>
                <input type="text" name="niveau" class="form-control" value="<?= htmlspecialchars($programme['niveau']) ?>" required>
            </div>
        </div>

        <button type="submit" name="update_programme" class="btn btn-update">SAUVEGARDER LES MODIFICATIONS</button>
        <div class="text-center mt-3">
            <a href="admin_dashboard.php" class="text-secondary text-decoration-none small">← Annuler et revenir</a>
        </div>
    </form>
</div>

</body>
</html>
