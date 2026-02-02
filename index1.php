<?php 
session_start();
require_once('db.php'); 

if (!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit;
}

?>

<?php

// $selectST = $pdo->query("SELECT * FROM stagiaire");
// $stagiaire = $selectST->fetchAll(PDO::FETCH_ASSOC);

?>

<?php
$search = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $search = trim($_POST['search']);
}

$sql = "SELECT * FROM stagiaire";

if (!empty($search)) {
    $sql .= " WHERE nom LIKE :s1 OR prenom LIKE :s2 OR cin LIKE :s3 OR filiere LIKE :s4";
    $stmt = $pdo->prepare($sql);
    $searchParam = '%' . $search . '%';
    $stmt->bindValue(':s1', $searchParam);
    $stmt->bindValue(':s2', $searchParam);
    $stmt->bindValue(':s3', $searchParam);
    $stmt->bindValue(':s4', $searchParam);
    $stmt->execute();
} else {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
}

$stagiaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gestion des Stagiaires</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/styles.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"/>
</head>
<body>

<div class="dashboard-content">
    
    <!-- Header & Actions -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Stagiaires</h2>
            <p class="text-secondary">Liste complète des stagiaires enregistrés</p>
        </div>
        <div>
            <a href="ajouter.php" class="btn-primary-custom text-decoration-none">
                <i class="bi bi-person-plus-fill"></i> Nouveau Stagiaire
            </a>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="card-custom mb-4 p-3">
        <form method="POST" class="row g-3 align-items-center">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" 
                           name="search" 
                           class="form-control border-start-0 ps-0" 
                           placeholder="Rechercher par nom, prénom, CIN ou filière..."
                           value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn-primary-custom justify-content-center">Rechercher</button>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="card-custom p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th width="10%">CIN</th>
                        <th width="20%">Nom & Prénom</th>
                        <th width="15%">Date Naissance</th>
                        <th width="20%">Adresse</th>
                        <th width="15%">Filière</th>
                        <th width="15%" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($stagiaires)): ?>
                        <?php foreach($stagiaires as $stgr): ?>
                            <tr>
                                <td><span class="badge-custom badge-gray">#<?= $stgr["code"] ?></span></td>
                                <td class="fw-bold"><?= htmlspecialchars($stgr["cin"]) ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-initials text-xs" style="width:32px; height:32px; font-size: 0.8rem;">
                                            <?= strtoupper(substr($stgr["nom"], 0, 1) . substr($stgr["prenom"], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($stgr["nom"]) ?> <?= htmlspecialchars($stgr["prenom"]) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($stgr["date_naissance"]) ?></td> 
                                <td class="text-secondary"><?= htmlspecialchars($stgr["adresse"]) ?></td>
                                <td><span class="badge-custom badge-blue"><?= htmlspecialchars($stgr["filiere"]) ?></span></td> 
                                <td class="text-end">
                                    <a href="modifST.php?modifId=<?= $stgr["code"] ?>" class="btn-outline-custom btn-sm me-1" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="deleteST.php?deleteId=<?= $stgr["code"] ?>" class="btn-danger-custom btn-sm" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox text-muted fs-1 d-block mb-3"></i>
                                <p class="text-secondary">Aucun stagiaire trouvé pour votre recherche.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>