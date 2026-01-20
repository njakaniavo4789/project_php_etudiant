<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des Étudiants</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#0f172a;
    color:#e5e7eb;
}
.card{
    border-radius:16px;
}
</style>
</head>
<body>

<!-- NAVBAR -->
 <?php
    include 'navbar.php';
    require 'ConnectionBD.php';
    //recuperer tous les users
    $stmt=$conn->prepare("SELECT * FROM etudiant");
    $stmt->execute();
    $etudiant = $stmt->fetchAll(PDO::FETCH_ASSOC);
 ?>
<!-- NAVBAR -->

<div class="container mt-5">
  <div class="card shadow-lg p-4 bg-dark text-light">

    <h5 class="mb-4">
      <i class="bi bi-people"></i> Liste des étudiants
    </h5>

    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Filière</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
<?php foreach ($etudiant as $student): ?>
  <tr>
    <td><?= $student['id'] ?></td>
    <td><?= htmlspecialchars($student['nom']) ?></td>
    <td><?= htmlspecialchars($student['email']) ?></td>
    <td><?= htmlspecialchars($student['filiere']) ?></td>
    <td>
      <a href="edit.php?id=<?= $student['id'] ?>" class="btn btn-sm btn-warning">
        <i class="bi bi-pencil"></i>
      </a>
      <a href="delete.php?id=<?= $student['id'] ?>" 
         class="btn btn-sm btn-danger"
         onclick="return confirm('Supprimer cet étudiant ?')">
        <i class="bi bi-trash"></i>
      </a>
    </td>
  </tr>
<?php endforeach; ?>
</tbody>

      </table>
    </div>

  </div>
</div>

</body>
</html>
