<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$lang = current_lang();
$L = load_lang($lang);
$other = $lang === 'fr' ? 'en' : 'fr';
?>
<!DOCTYPE html>
<html lang="<?php echo h($lang); ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ELEVATE By IBN</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">ELEVATE By IBN</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="/">Accueil</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="/catalogue?track=sap" data-bs-toggle="dropdown">SAP Training</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/catalogue?track=sap">Catalogue SAP</a></li>
            <li><a class="dropdown-item" href="/formateurs">Formateurs</a></li>
            <li><a class="dropdown-item" href="/certifications">Certifications</a></li>
            <li><a class="dropdown-item" href="/parcours?track=sap">Parcours SAP</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="/catalogue?track=odoo" data-bs-toggle="dropdown">Odoo Training</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/catalogue?track=odoo">Catalogue Odoo</a></li>
            <li><a class="dropdown-item" href="/formateurs">Formateurs</a></li>
            <li><a class="dropdown-item" href="/certifications">Certifications</a></li>
            <li><a class="dropdown-item" href="/parcours?track=odoo">Parcours Odoo</a></li>
          </ul>
        </li>
        
        <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="/?lang=<?php echo $other; ?>"><?php echo strtoupper($other); ?></a></li>
      </ul>
    </div>
  </div>
</nav>

<header class="hero-section text-white">
  <div class="container py-5">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <h1 class="display-4 fw-bold">ELEVATE By IBN</h1>
        <p class="lead">Centre international de formation SAP et Odoo pour les professionnels et les entreprises.</p>
        <div class="d-flex gap-3 mt-4">
          <a href="/catalogue" class="btn btn-light btn-lg">Découvrir nos formations</a>
          <a href="/contact" class="btn btn-outline-light btn-lg">Contacter un formateur</a>
        </div>
      </div>
      <div class="col-lg-6">
        <img src="/assets/images/ibn-group-team.jpeg" alt="Formation professionnelle" class="img-fluid rounded shadow">
      </div>
    </div>
  </div>
</header>

<section class="container py-5">
  <h2 class="text-center mb-4">Formations SAP et Odoo</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="/assets/images/courses/fi.jpg" class="card-img-top" alt="SAP FI">
        <div class="card-body">
          <h5 class="card-title">SAP FI</h5>
          <p class="card-text">Finance et comptabilité.</p>
          <a href="/catalogue?track=sap" class="btn btn-primary">Voir le catalogue</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="/assets/images/courses/mm.jpg" class="card-img-top" alt="SAP MM">
        <div class="card-body">
          <h5 class="card-title">SAP MM</h5>
          <p class="card-text">Gestion des matériaux.</p>
          <a href="/catalogue?track=sap" class="btn btn-primary">Voir le catalogue</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="/assets/images/courses/odoo-ventes.jpg" class="card-img-top" alt="Odoo">
        <div class="card-body">
          <h5 class="card-title">Odoo</h5>
          <p class="card-text">ERP open source.</p>
          <a href="/catalogue?track=odoo" class="btn btn-primary">Voir le catalogue</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bg-light py-5">
  <div class="container">
    <h2 class="text-center mb-4">Pourquoi choisir ELEVATE By IBN ?</h2>
    <div class="row g-4 text-center">
      <div class="col-md-3"><div class="p-3"><h5>Formation pratique</h5><p>Labs et exercices réels.</p></div></div>
      <div class="col-md-3"><div class="p-3"><h5>Formateurs experts</h5><p>Accompagnement personnalisé.</p></div></div>
      <div class="col-md-3"><div class="p-3"><h5>Projets professionnels</h5><p>Mise en situation réelle.</p></div></div>
      <div class="col-md-3"><div class="p-3"><h5>Certifications</h5><p>Préparation aux examens.</p></div></div>
    </div>
  </div>
</section>

<section class="container py-5">
  <div class="row align-items-center">
    <div class="col-lg-6">
      <h2>IBN Group</h2>
      <p>Services IT, formation et conseil pour les entreprises.</p>
      <a href="https://www.linkedin.com/in/ibn-group-755332227/" target="_blank" class="btn btn-primary">LinkedIn IBN Group</a>
    </div>
    <div class="col-lg-6">
      <img src="/assets/images/hero-ibn-group.jpg" alt="IBN Group" class="img-fluid rounded">
    </div>
  </div>
</section>

<footer class="bg-dark text-white py-4">
  <div class="container text-center">
    <p class="mb-1">© ELEVATE By IBN</p>
    <p class="mb-0">Contact: contact@ibn-group.com</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
