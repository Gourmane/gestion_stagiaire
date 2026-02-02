<?php
session_start();
require_once('db.php'); 

if (!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit;
}
?>
<?php
$search = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $search = trim($_POST['search']);
}

$sql = "SELECT * FROM historique";
$params = [];

if (!empty($search)) {
    $sql .= " WHERE admin_email LIKE :s1 OR operation LIKE :s2 OR prenom_ST LIKE :s3 OR nom_ST LIKE :s4 OR filiere_ST LIKE :s5";
    $stmt = $pdo->prepare($sql);
    $searchParam = '%' . $search . '%';
    $stmt->bindValue(':s1', $searchParam);
    $stmt->bindValue(':s2', $searchParam);
    $stmt->bindValue(':s3', $searchParam);
    $stmt->bindValue(':s4', $searchParam);
    $stmt->bindValue(':s5', $searchParam);
    $stmt->execute();
} else {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
}
$historique = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Historique des Opérations</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/styles.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"/>
</head>
<body>

<div class="dashboard-content">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Historique</h2>
            <p class="text-secondary">Journal d'audit des activités administratives</p>
        </div>
    </div>

    <!-- Stats/Filter Card -->
    <div class="card-custom mb-4 p-3">
        <form method="POST" class="row g-3 align-items-center">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" 
                           name="search" 
                           class="form-control border-start-0 ps-0" 
                           placeholder="Rechercher par e-mail, opération, nom, prénom..."
                           value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn-primary-custom justify-content-center">Filtrer</button>
            </div>
        </form>
    </div>

    <!-- Audit Log Table -->
    <div class="card-custom p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="20%">Admin</th>
                        <th width="15%">Opération</th>
                        <th width="20%">Cible (Stagiaire)</th>
                        <th width="15%">Filière</th>
                        <th width="15%">Date</th>
                        <th width="15%">Heure</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($historique)): ?>
                        <?php foreach($historique as $hist): ?>
                            <?php 
                                // Determine badge color based on operation
                                $op = strtoupper($hist["operation"]);
                                $badgeClass = 'badge-gray';
                                if(strpos($op, 'AJOUT') !== false) $badgeClass = 'badge-green';
                                if(strpos($op, 'SUPPRIM') !== false) $badgeClass = 'badge-custom bg-danger text-white';
                                if(strpos($op, 'MODIFI') !== false) $badgeClass = 'badge-blue';
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-initials text-xs" style="width:28px; height:28px; font-size: 0.7rem;">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <span class="text-dark small fw-bold"><?= htmlspecialchars($hist["admin_email"]) ?></span>
                                    </div>
                                </td>
                                <td><span class="badge-custom <?= $badgeClass ?>"><?= htmlspecialchars($hist["operation"]) ?></span></td>
                                <td class="fw-bold"><?= htmlspecialchars($hist["nom_ST"]) ?> <?= htmlspecialchars($hist["prenom_ST"]) ?></td>
                                <td class="text-secondary small"><?= htmlspecialchars($hist["filiere_ST"]) ?></td> 
                                <td><?= htmlspecialchars($hist["date_operation"]) ?></td>
                                <td class="text-secondary"><?= htmlspecialchars($hist["time_operation"]) ?></td> 
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-clock-history text-muted fs-1 d-block mb-3"></i>
                                <p class="text-secondary">Aucune activité enregistrée.</p>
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