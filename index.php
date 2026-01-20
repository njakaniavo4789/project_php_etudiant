<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription Étudiant</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background: radial-gradient(circle at top, #6366f1, #020617);
    min-height: 100vh;
}

.card{
    border-radius: 18px;
    border: none;
}

.form-control, .form-select{
    border-radius: 12px;
}

.btn-modern{
    background: linear-gradient(to right, #6366f1, #0ea5e9);
    color: #fff;
    border-radius: 12px;
    font-weight: 500;
}

.btn-modern:hover{
    opacity: 0.95;
}
</style>
</head>

<body>

<?php
require 'ConnectionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom     = $_POST['nom'];
    $prenom  = $_POST['prenom'];
    $email   = $_POST['email'];
    $tel     = $_POST['tel'];
    $filiere = $_POST['filiere'];
    $ddn     = $_POST['ddn'];
    $sexe    = $_POST['sexe'];
    $niveau  = $_POST['niveau'];

    $stmt = $conn->prepare("
        INSERT INTO etudiant 
        (nom, prenom, email, tel, filiere, ddn, sexe, niveau) 
        VALUES 
        (:nom, :prenom, :email, :tel, :filiere, :ddn, :sexe, :niveau)
    ");

    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':prenom', $prenom);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':tel', $tel);
    $stmt->bindParam(':filiere', $filiere);
    $stmt->bindParam(':ddn', $ddn);
    $stmt->bindParam(':sexe', $sexe);
    $stmt->bindParam(':niveau', $niveau);

    if ($stmt->execute()) {
        header("Location: liste.php");
        exit;
    } else {
        print_r($stmt->errorInfo());
    }
}
?>
<?php include 'navbar.php';  ?>

<div class="container d-flex justify-content-center align-items-center">
    <div class="col-lg-6 col-md-8">
        <div class="card shadow-sm p-4">

            <h5 class="text-center mb-4 fw-bold">
                <i class="bi bi-mortarboard text-primary"></i>
                Inscription Étudiant
            </h5>

            <form class="row g-3" method="POST">

                <!-- Nom -->
                <div class="col-md-6 form-floating">
                    <input type="text" class="form-control" placeholder="Nom" name='nom' required>
                    <label><i class="bi bi-person"></i> Nom</label>
                </div>

                <!-- Prénom -->
                <div class="col-md-6 form-floating">
                    <input type="text" class="form-control" placeholder="Prénom" name='prenom' required >
                    <label><i class="bi bi-person-fill"></i> Prénom</label>
                </div>

                <!-- Email -->
                <div class="col-md-6 form-floating">
                    <input type="email" class="form-control" placeholder="Email" name='email' required >
                    <label><i class="bi bi-envelope"></i> Email</label>
                </div>

                <!-- Téléphone -->
                <div class="col-md-6 form-floating">
                    <input type="tel" class="form-control" placeholder="Téléphone" name='tel' required >
                    <label><i class="bi bi-telephone"></i> Téléphone</label>
                </div>

                <!-- Filière -->
                <div class="col-md-6 form-floating">
                    <select class="form-select" name='filiere' required  >
                        <option>Informatique</option>
                        <option>Gestion</option>
                        <option>Droit</option>
                    </select>
                    <label><i class="bi bi-laptop"></i> Filière</label>
                </div>

                <!-- Niveau -->
                <div class="col-md-6 form-floating" >
                    <select class="form-select" name='niveau' required >
                        <option>Licence</option>
                        <option>Master</option>
                    </select>
                    <label><i class="bi bi-bar-chart"></i> Niveau</label>
                </div>

                <!-- Date -->
                <div class="col-md-6 form-floating">
                    <input type="date" class="form-control" name='ddn' required>
                    <label><i class="bi bi-calendar"></i> Naissance</label>
                </div>

                <!-- Sexe -->
                <div class="col-md-6 form-floating">
                    <select class="form-select"name='sexe' required>
                        <option>Homme</option>
                        <option>Femme</option>
                    </select>
                    <label><i class="bi bi-gender-ambiguous"></i> Sexe</label>
                </div>

                <!-- Checkbox -->
                <div class="col-12 form-check small">
                    <input class="form-check-input" type="checkbox">
                    <label class="form-check-label">
                        J’accepte les conditions
                    </label>
                </div>

                <!-- Bouton -->
                <div class="col-12 d-grid">
                    <button class="btn btn-modern">
                        <i class="bi bi-send"></i> Valider
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
