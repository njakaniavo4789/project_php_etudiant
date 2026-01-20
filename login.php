<?php
session_start();
require "ConnectionBD.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!empty($_POST["username"]) && !empty($_POST["password"])) {

        $username = $_POST["username"];
        $password = $_POST["password"];

        $stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $password === $user["password"]){
            $_SESSION["id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            header("Location: index.php");
            exit;
        } else {
            $error = "Nom d'utilisateur ou mot de passe incorrect";
        }

    } else {
        $error = "Veuillez remplir tous les champs";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
  min-height:100vh;
  background: linear-gradient(135deg,#020617,#0f172a);
  display:flex;
  align-items:center;
  justify-content:center;
  color:#e5e7eb;
}
.card{
  background: rgba(15,23,42,0.95);
  backdrop-filter: blur(12px);
  border-radius:20px;
  box-shadow:0 25px 60px rgba(0,0,0,0.6);
  border:none;
}
.form-control{
  background:#020617;
  color:#fff;
  border:1px solid #334155;
}
.form-control:focus{
  background:#020617;
  color:#fff;
  border-color:#38bdf8;
  box-shadow:none;
}
.btn-login{
  background: linear-gradient(135deg,#38bdf8,#6366f1);
  border:none;
  padding:12px;
  font-weight:600;
}
</style>
</head>

<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="card p-4">

        <h3 class="text-center mb-4">
          <i class="bi bi-shield-lock"></i> Connexion
        </h3>

        <?php if ($error): ?>
          <div class="alert alert-danger text-center">
            <?= $error ?>
          </div>
        <?php endif; ?>

        <form method="POST">
          <div class="form-floating mb-3">
            <input type="text" class="form-control" name="username" placeholder="Username" required>
            <label><i class="bi bi-person"></i> Username</label>
          </div>

          <div class="form-floating mb-4">
            <input type="password" class="form-control" name="password" placeholder="Mot de passe" required>
            <label><i class="bi bi-lock"></i> Mot de passe</label>
          </div>

          <button class="btn btn-login w-100">
            <i class="bi bi-box-arrow-in-right"></i> Se connecter
          </button>
        </form>

      </div>
    </div>
  </div>
</div>

</body>
</html>
