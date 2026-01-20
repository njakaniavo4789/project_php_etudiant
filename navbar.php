<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>EduManager</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* ================================
       GLASSMORPHISM NAVBAR
    ================================= */
    body {
      padding-top: 90px;
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      min-height: 100vh;
      color: white;
    }

    .glass-navbar {
      background: rgba(15, 15, 25, 0.7);
      backdrop-filter: blur(12px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding: 0.7rem 0;
    }

    /* Logo */
    .logo-circle {
      width: 42px;
      height: 42px;
      background: linear-gradient(135deg, #0d6efd, #6610f2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.2rem;
    }

    /* Liens */
    .nav-modern {
      color: #ddd !important;
      padding: 8px 16px;
      border-radius: 14px;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .nav-modern i {
      margin-right: 6px;
    }

    .nav-modern:hover {
      background: rgba(255, 255, 255, 0.12);
      color: #fff !important;
      transform: translateY(-2px);
    }

    /* Bouton CTA */
    .btn-gradient {
      background: linear-gradient(135deg, #0d6efd, #6610f2);
      color: white;
      border-radius: 30px;
      padding: 8px 22px;
      font-weight: 600;
      transition: all 0.3s ease;
      border: none;
    }

    .btn-gradient:hover {
      transform: scale(1.05);
      box-shadow: 0 12px 30px rgba(102, 16, 242, 0.6);
    }
  </style>
</head>

<body>

<!-- ================================
     NAVBAR
================================= -->
<nav class="navbar navbar-expand-lg navbar-dark glass-navbar fixed-top">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
      <span class="logo-circle">
        <i class="bi bi-mortarboard-fill"></i>
      </span>
      EduManager
    </a>

    <!-- Toggle Mobile -->
    <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#menu">
      <i class="bi bi-list fs-2"></i>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3 mt-3 mt-lg-0">

        <li class="nav-item">
          <a class="nav-link nav-modern" href="index.php">
            <i class="bi bi-person-plus-fill"></i>
            Inscription
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link nav-modern" href="liste.php">
            <i class="bi bi-people-fill"></i>
            Étudiants
          </a>
        </li>
        <li class="nav-item">
            <a class="btn btn-gradient ms-lg-3" href="logout.php">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
