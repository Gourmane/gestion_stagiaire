<?php
session_start();
require_once('db.php'); 

if (!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit;
}

$cin = $_POST["cin"] ?? '';
$nom = $_POST["nom"] ?? '';
$prenom = $_POST["prenom"] ?? '';
$dateN = $_POST["date"] ?? '';
$adresse = $_POST["adresse"] ?? '';
$filiere = $_POST["filiere"] ?? '';
$user = $_SESSION['user'];
$statusMsg = '';

if (isset($_POST["save"])){

  if(!empty($cin) && !empty($nom) && !empty($prenom) && !empty($dateN) && !empty($adresse) && !empty($filiere)){

    $insertSt = $pdo->prepare("INSERT INTO stagiaire (cin, nom, prenom, date_naissance, adresse, filiere) VALUES (?,?,?,?,?,?)");
    $insertSt->execute([$cin, $nom, $prenom, $dateN, $adresse, $filiere]);

    $hist_insert = $pdo->prepare(
      "INSERT INTO historique ( admin_email, operation, 
      prenom_ST, nom_ST, filiere_ST, date_operation, 
      time_operation) 
      VALUES (?,?,?,?,?,?,?)");

     $hist_insert->execute(
      [$user['email'], "AJOUTER STAGIAIRE", 
      $prenom, $nom, $filiere, 
      date("Y-m-d"), date("H:i:s")]);
     
     $statusMsg = "<div class='alert alert-success text-center'>Insertion réussie</div>";    
  }else{
    $statusMsg = "<div class='alert alert-danger text-center'>Veuillez remplir les valeurs obligatoires.</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajouter un stagiaire</title>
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
                    <h3 class="fw-bold">Nouveau Stagiaire</h3>
                    <p class="text-secondary">Remplissez le formulaire pour ajouter un étudiant</p>
                </div>

                <?= $statusMsg ?>

                <form method="post">
                    <input type="hidden" name="code" value="">
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label text-secondary small text-uppercase fw-bold">CIN</label>
                            <input type="text" name="cin" class="form-control" placeholder="Entrez le CIN" value="" required>
                        </div>

                        <div class="col-md-6">
                             <label class="form-label text-secondary small text-uppercase fw-bold">Nom</label>
                            <input type="text" name="nom" class="form-control" placeholder="Nom" value="" required>
                        </div>
                        
                        <div class="col-md-6">
                             <label class="form-label text-secondary small text-uppercase fw-bold">Prénom</label>
                            <input type="text" name="prenom" class="form-control" placeholder="Prénom" value="" required>
                        </div>

                        <div class="col-12">
                             <label class="form-label text-secondary small text-uppercase fw-bold">Date de Naissance</label>
                            <input type="date" name="date" class="form-control" value="" required>
                        </div>

                        <div class="col-12">
                             <label class="form-label text-secondary small text-uppercase fw-bold">Adresse</label>
                            <textarea  name="adresse" placeholder="Adresse complète" class="form-control"  rows="2"></textarea>
                        </div>

                        <div class="col-12">
                            <label for="filiere" class="form-label text-secondary small text-uppercase fw-bold">Filière</label>
                            <select name="filiere" id="filiere" class="form-select" required>
                                <option value="" selected disabled>Choisir une filière...</option>
                                <option value="DEVELOPPMENT DIGITAL">DEVELOPPEMENT DIGITAL</option>
                                <option value="COMMERCE">COMMERCE</option>
                                <option value="INFOGRAPHIE">INFOGRAPHIE</option>
                            </select>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn-primary-custom w-100 mb-3" name="save">
                                <i class="bi bi-check-lg me-2"></i>Enregistrer
                            </button>
                            <a href="index1.php" class="btn btn-outline-secondary w-100 border-0">
                                Annuler
                            </a>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>