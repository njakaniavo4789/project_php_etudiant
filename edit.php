<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Étudiant</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(135deg,#020617,#1e293b);
}
.card{
    border-radius:18px;
}
</style>
</head>
<body>

<!-- NAVBAR -->
   <?php
   include 'navbar.php';
   require 'ConnectionBD.php';
   $id =isset($_GET['id']) ? $_GET['id']:null;
   //Recuperer l'utilisateur
   $stmt=$conn->prepare("SELECT * FROM etudiant WHERE id= :id");
   $stmt->bindParam(':id',$id);
   $stmt->execute();
   $student=$stmt->fetch(PDO::FETCH_ASSOC);
   if(!$student){
       die("Etudiant non trouver");
   }
   //traitement du formulaire
   if ($_SERVER['REQUEST_METHOD']==='POST') {
        $nom=$_POST['nom'];
        $prenom=$_POST['prenom'];
        $email=$_POST['email'];
        $tel=$_POST['tel'];
        $ddn=$_POST['ddn'];
        $sexe=$_POST['sexe'];
        $filiere=$_POST['filiere'];

        $stmt=$conn->prepare("UPDATE etudiant SET nom= :nom,prenom= :prenom,email= :email,tel= :tel,ddn= :ddn,sexe= :sexe,filiere= :filiere WHERE id= :id");
        $stmt->bindParam(':nom',$nom);
        $stmt->bindParam(':prenom',$prenom);
        $stmt->bindParam(':email',$email);
        $stmt->bindParam(':tel',$tel);
        $stmt->bindParam(':ddn',$ddn);
        $stmt->bindParam(':sexe',$sexe);
        $stmt->bindParam(':filiere',$filiere);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        header("Location: liste.php");
        exit;
   }
   ?>
<!-- NAVBAR -->


<div class="container mt-5 d-flex justify-content-center">
  <div class="col-md-6">
    <div class="card bg-dark text-light p-4 shadow-lg">

      <h5 class="mb-4">
        <i class="bi bi-pencil-square"></i> Modifier étudiant
      </h5>

      <form class="row g-3" method="POST">

        <div class="col-12 form-floating">
          <input type="text" class="form-control" name="nom" value="<?=htmlspecialchars($student['nom'])?>" required>
          <label>Nom</label>
        </div>
        <div class="col-12 form-floating">
          <input type="text" class="form-control" name="prenom" value="<?=htmlspecialchars($student['prenom'])?>" required>
          <label>Prenom</label>
        </div>

        <div class="col-12 form-floating">
          <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($student['email']) ?>" >
          <label>Email</label>
        </div>
                <div class="col-12 form-floating">
          <input type="text" class="form-control" name="tel" value="<?=htmlspecialchars($student['tel'])?>" required>
          <label>telephone</label>
        </div>
                <div class="col-12 form-floating">
          <input type="text" class="form-control" name="ddn" value="<?=htmlspecialchars($student['ddn'])?>" required>
          <label>Date de Naissance</label>
        </div>
        <div class="col-12 form-floating">
          <input type="text" class="form-control" name="sexe" value="<?=htmlspecialchars($student['sexe'])?>" required>
          <label>Sexe</label>
        </div>
        <div class="col-12 form-floating">
          <select class="form-select" name="filiere" required>
            <option value="Informatique" <?= $student['filiere'] === 'Informatique' ? 'selected' : '' ?>>Informatique</option>
            <option value="Gestion" <?= $student['filiere'] === 'Gestion' ? 'selected' : '' ?>>Gestion</option>
        </select>
          <label>Filière</label>
        </div>

        <div class="d-grid gap-2 mt-3">
          <button class="btn btn-success">
            <i class="bi bi-save"></i> Enregistrer
          </button>
        </div>

      </form>

    </div>
  </div>
</div>

</body>
</html>
