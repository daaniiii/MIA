<?php
session_start();
require 'db.php';

// --- 1. LOGIQUE DE DÉCONNEXION (Incluse) ---
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login.php");
    exit();
}

// --- 2. VÉRIFICATION DE SÉCURITÉ ---
if (!isset($_SESSION['admin_ok']) || $_SESSION['admin_ok'] !== true) {
    header("Location: login.php");
    exit();
}

// --- 3. LOGIQUE DE SUPPRESSION (Incluse) ---
if (isset($_GET['delete_id'])) {
    $id_a_supprimer = intval($_GET['delete_id']);
    $stmt = $pdo->prepare("DELETE FROM programmes WHERE id = ?");
    $stmt->execute([$id_a_supprimer]);
    // On recharge la page pour actualiser la liste
    header("Location: admin_dashboard.php");
    exit();
}

// --- 4. RÉCUPÉRATION DES DONNÉES ---
$progs = $pdo->query("SELECT * FROM programmes ORDER BY id DESC")->fetchAll();
$inscriptions = $pdo->query("SELECT * FROM inscriptions ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - MIA Cameroun</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    <style>
        body {
            background-color: #0f1117;
            color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            margin: 0;
            padding-bottom: 50px;
        }

        .hero-bg {
            position: fixed;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(0,122,61,0.2), rgba(206,17,38,0.15), rgba(252,209,22,0.15));
            filter: blur(120px);
            z-index: -1;
        }

        .admin-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
        }

        h2, h3 { font-weight: bold; color: #FCD116; }

        .table { color: white !important; border-color: rgba(255,255,255,0.1); }
        
        .btn-custom {
            background: linear-gradient(to right, #007A3D, #CE1126, #FCD116);
            border: none; color: white; font-weight: bold;
        }

        .flag-star {
            position: fixed; top: 15px; left: 15px;
            font-size: 30px; color: #FCD116;
            animation: rotateStar 5s linear infinite;
            z-index: 10;
        }

        @keyframes rotateStar { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    </style>
</head>
<body>

<div class="hero-bg"></div>
<div class="flag-star">★</div>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2>MIA Dashboard</h2>
            <p class="text-secondary mb-0">Gestion centralisée</p>
        </div>
        <a href="admin_dashboard.php?action=logout" class="btn btn-outline-danger btn-sm">DÉCONNEXION</a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="admin-card shadow">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>🎓 Programmes</h3>
                    <a href="admin_add.php" class="btn btn-custom btn-sm">+ AJOUTER</a>
                </div>
                
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Type</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($progs as $p): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($p['titre']) ?></strong></td>
                                <td><span class="badge bg-dark border border-secondary"><?= htmlspecialchars($p['type']) ?></span></td>
                                <td class="text-end">
                                    <a href="admin_edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning me-2">Modifier</a>
                                    <a href="admin_dashboard.php?delete_id=<?= $p['id'] ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Supprimer ce programme ?')">Supprimer</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card shadow">
                <h3 class="mb-4">📝 Inscriptions</h3>
                <div style="max-height: 400px; overflow-y: auto;">
                    <?php if(empty($inscriptions)): ?>
                        <p class="text-muted">Aucun inscrit.</p>
                    <?php else: ?>
                        <?php foreach($inscriptions as $i): ?>
                        <div class="p-3 mb-2 rounded" style="background: rgba(255,255,255,0.03);">
                            <div class="fw-bold"><?= htmlspecialchars($i['nom']) ?></div>
                            <div class="small text-secondary"><?= htmlspecialchars($i['email']) ?></div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
