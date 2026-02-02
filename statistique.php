<?php
session_start();
require_once('db.php');

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$total = 0;
$developpment = 0;
$commerece = 0;
$infographie = 0;

try {
    // Total
    $selectTotal = $pdo->query("SELECT COUNT(code) AS total FROM stagiaire");
    $total = $selectTotal->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Dev
    $selectDev = $pdo->query("SELECT COUNT(code) AS total FROM stagiaire WHERE filiere = 'DEVELOPPMENT DIGITAL'");
    $developpment = $selectDev->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Commerce
    $selectCom = $pdo->query("SELECT COUNT(code) AS total FROM stagiaire WHERE filiere = 'COMMERCE'");
    $commerece = $selectCom->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Infographie
    $selectInfog = $pdo->query("SELECT COUNT(code) AS total FROM stagiaire WHERE filiere = 'INFOGRAPHIE'");
    $infographie = $selectInfog->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

} catch (PDOException $e) {
    // Silent error or log if needed
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/styles.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"/>
</head>
<body>

<div class="dashboard-content">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Tableau de Bord</h2>
            <p class="text-secondary">Aperçu des statistiques des stagiaires</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row g-4">
        <!-- Total -->
        <div class="col-md-3">
            <div class="card-custom h-100 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-secondary text-uppercase fw-bold small">Total Stagiaires</span>
                    <h1 class="display-4 fw-bold mt-2 mb-0 text-primary"><?= $total ?></h1>
                </div>
                <div class="mt-3">
                    <span class="badge-custom badge-blue"><i class="bi bi-people-fill me-1"></i> Inscrit(s)</span>
                </div>
            </div>
        </div>

        <!-- Dev Digital -->
        <div class="col-md-3">
            <div class="card-custom h-100 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-secondary text-uppercase fw-bold small">Dév. Digital</span>
                    <h1 class="display-4 fw-bold mt-2 mb-0"><?= $developpment ?></h1>
                </div>
                <div class="mt-3">
                    <span class="badge-custom badge-green"><i class="bi bi-code-slash me-1"></i> Étudiants</span>
                </div>
            </div>
        </div>

        <!-- Commerce -->
        <div class="col-md-3">
            <div class="card-custom h-100 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-secondary text-uppercase fw-bold small">Commerce</span>
                    <h1 class="display-4 fw-bold mt-2 mb-0"><?= $commerece ?></h1>
                </div>
                <div class="mt-3">
                    <span class="badge-custom badge-gray"><i class="bi bi-bag-fill me-1"></i> Étudiants</span>
                </div>
            </div>
        </div>

        <!-- Infographie -->
        <div class="col-md-3">
            <div class="card-custom h-100 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-secondary text-uppercase fw-bold small">Infographie</span>
                    <h1 class="display-4 fw-bold mt-2 mb-0"><?= $infographie ?></h1>
                </div>
                <div class="mt-3">
                    <span class="badge-custom badge-green" style="background-color: #FCE7F3; color: #BE185D;">
                        <i class="bi bi-palette-fill me-1"></i> Étudiants
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

