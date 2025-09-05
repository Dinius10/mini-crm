<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_PATH ?>public/assets/css/app.css">
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><?= APP_NAME ?></a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>dashboard/index">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>leads/index">Leads</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>users/index">Usuarios</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>auth/logout">Salir</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">
