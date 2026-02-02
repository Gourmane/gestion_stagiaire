<?php 
session_start();
require_once('db.php'); 
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];
$getId = $_GET["deleteId"] ?? 0;
$statusMsg = '';
$isSuccess = false;

if($getId) {
    try {
        // Fetch details for history (preserving original multiple query logic)
        $selectEtud = $pdo->query("SELECT * FROM stagiaire WHERE code = $getId");
        
        $selectNom = $pdo->query("SELECT nom FROM stagiaire WHERE code = $getId");
        $echoNom = $selectNom->fetchAll(PDO::FETCH_ASSOC);

        $selectPrenom = $pdo->query("SELECT prenom FROM stagiaire WHERE code = $getId");
        $echoPrenom = $selectPrenom->fetchAll(PDO::FETCH_ASSOC);

        $selectfiliere = $pdo->query("SELECT filiere FROM stagiaire WHERE code = $getId");
        $echofiliere = $selectfiliere->fetchAll(PDO::FETCH_ASSOC);

        $f = ''; $n = ''; $p = '';

        foreach ($echofiliere as $fil) { $f = $fil["filiere"] ?? ''; }
        foreach ($echoNom as $nom) { $n = $nom["nom"] ?? ''; }
        foreach ($echoPrenom as $pre) { $p = $pre["prenom"] ?? ''; }
        
        $etudiant = $selectEtud->fetchAll(PDO::FETCH_ASSOC);

        // History Log
        $hist_insert = $pdo->prepare(
            "INSERT INTO historique (admin_email,operation,
             prenom_ST, nom_ST, filiere_ST, 
             date_operation, time_operation) 
            VALUES (?,?,?,?,?,?,?)");

        $hist_insert->execute(
            [$user['email'], "SUPPRIMER STAGIAIRE"
            , $p, $n, $f, date("Y-m-d"), date("H:i:s")]);

        // Delete Action
        $deleteST = $pdo->prepare("DELETE FROM stagiaire WHERE code = ? ");
        $deleteST->execute([$getId]); 

        $statusMsg = "Stagiaire supprimé avec succès !";
        $isSuccess = true;

    } catch (PDOException $e) {
        $statusMsg = "Erreur lors de la suppression : " . $e->getMessage();
        $isSuccess = false;
    }
} else {
    $statusMsg = "ID introuvable.";
    $isSuccess = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Suppression Stagiaire</title>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
 <link href="assets/styles.css" rel="stylesheet">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"/>
</head>
<body>

<div class="dashboard-content">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6 col-lg-5">
            
            <div class="card-custom p-5 text-center">
                <div class="mb-4">
                    <?php if($isSuccess): ?>
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="bi bi-check-lg text-success display-4"></i>
                        </div>
                    <?php else: ?>
                         <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="bi bi-exclamation-triangle-fill text-danger display-4"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <h3 class="fw-bold mb-3"><?= $isSuccess ? 'Succès' : 'Erreur' ?></h3>
                <p class="text-secondary mb-4"><?= $statusMsg ?></p>

                <a href="index1.php" class="btn-primary-custom px-5 py-2 text-decoration-none">
                    <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>