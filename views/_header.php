<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Covoiturage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-car-side"></i>
            Covoiturage
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=dashboard">
                            <i class="fas fa-th-large"></i> Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=list_trips">
                            <i class="fas fa-search"></i> Trajets
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=create_trip">
                            <i class="fas fa-plus-circle"></i> Proposer
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-light btn-sm" href="index.php?action=logout">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <span class="nav-link text-white-50">
                            <i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['user_nom']) ?>
                        </span>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=login">
                            <i class="fas fa-sign-in-alt"></i> Connexion
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-light" href="index.php?action=register">
                            <i class="fas fa-user-plus"></i> Inscription
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php if (!isset($_SESSION['user_id']) && in_array($action ?? '', ['login', 'register', ''])): ?>
<div class="hero-section">
    <div class="container position-relative" style="z-index: 1;">
        <h1><i class="fas fa-car-side me-2"></i> Covoiturage</h1>
        <p>Voyagez malin, partagez votre route !</p>
    </div>
</div>
<?php endif; ?>

<div class="container mt-4 fade-in">
