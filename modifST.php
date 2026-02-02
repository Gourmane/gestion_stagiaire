<?php 
session_start();
require_once('db.php'); 

if (!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit;
}

$getId = $_GET["modifId"] ?? 0;
// Basic validation to ensure we have an ID
if(!$getId) {
    header("Location: index1.php");
    exit;
}

$user = $_SESSION['user'];

$cin = $_POST["cin"] ?? '';
$nom = $_POST["nom"] ?? '';
$prenom = $_POST["prenom"] ?? '';
$dateN = $_POST["date"] ?? '';
$adresse = $_POST["adresse"] ?? '';
$filiere = $_POST["filiere"] ?? '';
$statusMsg = '';

// Check if student exists
$selectST = $pdo->prepare("SELECT * FROM stagiaire WHERE code = ?");
$selectST->execute([$getId]);
$stagiaire = $selectST->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST["modifier"])){

    try{ 
        $modifierST = $pdo->prepare("UPDATE stagiaire SET cin = ? , nom = ? , prenom = ? , date_naissance = ? , adresse = ? , filiere = ? WHERE Code = ? ");
        $modifierST ->execute([$cin, $nom, $prenom, $dateN, $adresse, $filiere, $getId]);  
        
        $hist_insert = $pdo->prepare("INSERT INTO historique ( admin_email, operation, prenom_ST, nom_ST,   filiere_ST, date_operation, time_operation) VALUES (?,?,?,?,?,?,?)");
        $hist_insert->execute([$user['email'], "MODIFIER STAGIAIRE", $prenom, $nom, $filiere, date("Y-m-d"),  date("H:i:s")]);

        $statusMsg = "<div class='alert alert-success text-center'>Les détails du stagiaire ont été mis à jour avec succès !</div>";

    } catch (PDOException $e) {
       $statusMsg = "<div class='alert alert-danger text-center'>Erreur : ". $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Modifier Stagiaire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/styles.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"/>
</head>
<body>

<div class="dashboard-content">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <div class="card-custom p-4 p-md-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold">Modifier Stagiaire</h3>
                    <p class="text-secondary">Mettre à jour les informations de l'étudiant</p>
                </div>

                <?= $statusMsg ?>

                <form action="" method="POST">
                  <?php foreach ($stagiaire as $stgr) { ?>
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label text-secondary small text-uppercase fw-bold">CIN</label>
                            <input type="text" name="cin" id="cin" class="form-control" placeholder="CIN" value="<?= (isset($_POST["modifier"])) ? $cin : $stgr["cin"]; ?>" required />
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-secondary small text-uppercase fw-bold">Nom</label>
                            <input type="text" name="nom" id="nom" class="form-control" placeholder="Nom" value="<?= (isset($_POST["modifier"])) ? $nom : $stgr["nom"]; ?>" required />
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-secondary small text-uppercase fw-bold">Prénom</label>
                            <input type="text" name="prenom" id="prenom" class="form-control" placeholder="Prénom" value="<?= (isset($_POST["modifier"])) ? $prenom : $stgr["prenom"]; ?>" required />
                        </div>

                        <div class="col-12">
                            <label class="form-label text-secondary small text-uppercase fw-bold">Date de Naissance</label>
                            <input type="date" name="date" id="date" class="form-control" value="<?= (isset($_POST["modifier"])) ? $dateN : $stgr["date_naissance"]; ?>" required />
                        </div>

                        <div class="col-12">
                            <label class="form-label text-secondary small text-uppercase fw-bold">Adresse</label>
                            <textarea name="adresse" id="adresse" rows="2" class="form-control" placeholder="Adresse complète"><?= (isset($_POST["modifier"])) ? $adresse : $stgr["adresse"]; ?></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-secondary small text-uppercase fw-bold">Filière</label>
                            <select name="filiere" id="filiere" class="form-select" required>
                                <option value="<?= (isset($_POST["modifier"])) ? $filiere : $stgr["filiere"]; ?>" selected>
                                    Actuelle : <?= (isset($_POST["modifier"])) ? $filiere : $stgr["filiere"]; ?>
                                </option>
                                <option value="DEVELOPPMENT DIGITAL">DEVELOPPEMENT DIGITAL</option>
                                <option value="COMMERCE">COMMERCE</option>
                                <option value="INFOGRAPHIE">INFOGRAPHIE</option>
                            </select>
                        </div>
                    </div>

                  <?php } ?>
                  
                  <div class="mt-4">
                    <button type="submit" name="modifier" class="btn-primary-custom w-100 mb-3">
                         <i class="bi bi-arrow-repeat me-2"></i>Mettre à jour
                    </button>
                    <a href="index1.php" class="btn btn-outline-secondary w-100 border-0">
                         Annuler
                    </a>
                  </div>

                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>