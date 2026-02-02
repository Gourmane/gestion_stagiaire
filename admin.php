<?php
session_start();
require_once('db.php');

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];
$addpost = null;

if (isset($_POST['submit'])) {
    if (!empty($_POST['addpost'])) {
        $addpost = htmlspecialchars(trim($_POST['addpost']));
        $insertpost = $pdo->prepare("INSERT INTO posts (contenu) VALUES (?)");
        $insertpost->execute([$addpost]);
        header("Location: posts.php");
        exit;
    }
}
$posts = $pdo->query("SELECT * FROM posts ORDER BY date_post DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Administrateur</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="assets/styles.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<div class="dashboard-content">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Mon Profil</h2>
            <p class="text-secondary">Gérez votre compte et vos publications</p>
        </div>
    </div>

    <div class="row">
        <!-- Profile Card -->
        <div class="col-md-5">
            <div class="card-custom">
                <div class="text-center mb-4">
                    <img src="anonym.webp" 
                         alt="Photo de profil" 
                         class="rounded-circle mb-3"
                         style="width: 100px; height: 100px; border: 4px solid #F3F4F6; object-fit: cover;">
                    <h4 class="mb-1"><?php echo htmlspecialchars($user['nom']); ?></h4>
                    <p class="text-secondary"><?php echo htmlspecialchars($user['email']); ?></p>
                    <span class="badge-custom badge-green mt-2">Administrateur</span>
                </div>
                
                <hr style="border-color: var(--border-color);">
                
                <div class="mt-3">
                   <div class="d-flex justify-content-between py-2 text-sm">
                       <span class="text-secondary">Rôle</span>
                       <span class="fw-bold">Super Admin</span>
                   </div>
                   <div class="d-flex justify-content-between py-2 text-sm">
                       <span class="text-secondary">Inscrit le</span>
                       <span class="fw-bold"><?php echo date('d/m/Y'); ?></span>
                   </div>
                </div>
            </div>
        </div>

        <!-- Add Post Card -->
        <div class="col-md-7">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h3 class="card-title-custom">Nouvelle Publication</h3>
                </div>
                
                <form action="admin.php" method="post">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">MESSAGE</label>
                        <textarea name="addpost" 
                                class="form-control" 
                                style="min-height: 150px; resize: none;" 
                                placeholder="Partagez une information importante avec les stagiaires..." 
                                required></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button class="btn-primary-custom" name="submit">
                            <i class="fas fa-paper-plane"></i> Publier maintenant
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

</body>
</html>