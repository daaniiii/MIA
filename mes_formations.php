<?php
require 'db.php';
$mes_progs = [];
$email_saisi = "";

if (isset($_POST['consulter'])) {
    $email_saisi = $_POST['email'];
    // On récupère les programmes correspondants à cet email en joignant les tables
    $sql = "SELECT p.titre, p.type, i.date_inscription
            FROM inscriptions i
            JOIN programmes p ON i.programme_id = p.id
            WHERE i.email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email_saisi]);
    $mes_progs = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Formations - MIA</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body { background-color: #0f1117; color: white; font-family: 'Segoe UI', sans-serif; padding-top: 100px; }
        .hero-bg { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 500px; height: 500px; background: radial-gradient(circle, rgba(0,122,61,0.2), rgba(252,209,22,0.2)); filter: blur(120px); z-index: -1; }
        .user-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); padding: 30px; border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.1); }
        .btn-mia { background: linear-gradient(to right, #007A3D, #CE1126, #FCD116); border: none; color: white; font-weight: bold; }
    </style>
</head>
<body>
<div class="hero-bg"></div>
<div class="container">
    <div class="user-card mx-auto" style="max-width: 700px;">
        <h2 class="text-center mb-4" style="color: #FCD116;">Consulter mes formations</h2>
        
        <form method="POST" class="mb-5">
            <div class="input-group">
                <input type="email" name="email" class="form-control bg-dark text-white border-secondary" placeholder="Entrez l'email utilisé lors de l'inscription" value="<?= htmlspecialchars($email_saisi) ?>" required>
                <button class="btn btn-mia" type="submit" name="consulter">VOIR MA LISTE</button>
            </div>
        </form>

        <?php if (isset($_POST['consulter'])): ?>
            <?php if (empty($mes_progs)): ?>
                <p class="text-center text-danger">Aucune inscription trouvée pour cet email.</p>
            <?php else: ?>
                <h4 class="mb-3">Liste de vos cours :</h4>
                <div class="table-responsive">
                    <table class="table table-dark">
                        <thead>
                            <tr><th>Formation</th><th>Type</th><th>Inscrit le</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mes_progs as $prog): ?>
                            <tr>
                                <td><?= htmlspecialchars($prog['titre']) ?></td>
                                <td><span class="badge bg-success"><?= htmlspecialchars($prog['type']) ?></span></td>
                                <td class="small text-secondary"><?= date('d/m/Y', strtotime($prog['date_inscription'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="index.php" class="text-secondary text-decoration-none">← Retour à l'accueil</a>
        </div>
    </div>
</div>
</body>
</html>
