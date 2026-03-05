<?php
require 'db.php';

if (isset($_POST['nom']) && isset($_POST['email'])) {
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $programme_id = intval($_POST['programme_id']);

    try {
        // On insère le visiteur dans la table des inscriptions
        $sql = "INSERT INTO inscriptions (nom, email, programme_id) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $email, $programme_id]);

        // Une fois inscrit, on le renvoie vers la page d'accueil avec un message de succès
        echo "<script>alert('Inscription réussie !'); window.location.href='index.php';</script>";
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
} else {
    // Si on essaie d'accéder au fichier directement sans le formulaire
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - MIA</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        /* On garde ton style EXACT */
        body { background-color: #0f1117; color: white; font-family: 'Segoe UI', sans-serif; }
        .hero { min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; }
        .hero::before {
            content: ""; position: absolute; width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(0,122,61,0.3), rgba(252,209,22,0.2));
            filter: blur(100px); z-index: 1;
        }
        .card-custom {
            position: relative; z-index: 2; background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1); border-radius: 15px; padding: 30px;
        }
        .btn-custom { background: linear-gradient(to right, #007A3D, #CE1126, #FCD116); border: none; color: white; font-weight: bold; }
        .form-control { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; }
    </style>
</head>
<body>

<section class="hero">
    <div class="container card-custom" style="max-width: 500px;">
        <h2 class="text-center mb-4">S'inscrire à : <br><span style="color: #FCD116;"><?php echo htmlspecialchars($programme_nom); ?></span></h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success text-center">Inscription réussie !</div>
            <a href="programmes.php" class="btn btn-outline-light w-100">Retour aux programmes</a>
        <?php else: ?>
            <form method="POST">
                <input type="hidden" name="prog_id" value="<?php echo $id_programme; ?>">
                <div class="mb-3">
                    <label>Votre Nom complet</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Votre Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-custom w-100 p-3">Confirmer l'inscription</button>
            </form>
        <?php endif; ?>
    </div>
</section>

</body>
</html>
