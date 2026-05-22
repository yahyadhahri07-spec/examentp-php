<?php include 'views/_header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 bg-white">
            <div class="card-body p-4">
                <h4 class="mb-3"><i class="fas fa-search text-primary me-2"></i> Rechercher un trajet</h4>
                <form method="GET" action="index.php" class="row g-3">
                    <input type="hidden" name="action" value="list_trips">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-map-marker-alt text-primary"></i></span>
                            <input type="text" class="form-control" name="search_depart" placeholder="Ville de départ" value="<?= htmlspecialchars($_GET['search_depart'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-flag-checkered text-success"></i></span>
                            <input type="text" class="form-control" name="search_arrivee" placeholder="Ville d'arrivée" value="<?= htmlspecialchars($_GET['search_arrivee'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i> Chercher
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (empty($trips)): ?>
    <div class="alert alert-info text-center py-4">
        <i class="fas fa-info-circle fa-2x mb-2"></i>
        <p class="mb-0 fs-5">Aucun trajet disponible pour le moment.</p>
    </div>
<?php else: ?>
    <h5 class="mb-3 text-muted">
        <i class="fas fa-list me-2"></i> <?= count($trips) ?> trajet(s) trouvé(s)
    </h5>
    <div class="row">
        <?php foreach ($trips as $trip): ?>
            <div class="col-md-6 mb-4">
                <div class="card trip-card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title mb-1">
                                    <span class="text-primary"><?= htmlspecialchars($trip['depart']) ?></span>
                                    <i class="fas fa-arrow-right mx-2 text-muted"></i>
                                    <span class="text-success"><?= htmlspecialchars($trip['arrivee']) ?></span>
                                </h5>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i> <?= htmlspecialchars($trip['conducteur_nom']) ?>
                                </small>
                            </div>
                            <span class="badge bg-info">
                                <i class="fas fa-user me-1"></i><?= $trip['places'] ?> place(s)
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-light text-dark me-2">
                                    <i class="fas fa-calendar me-1"></i> <?= date('d/m/Y', strtotime($trip['date_trajet'])) ?>
                                </span>
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-clock me-1"></i> <?= date('H:i', strtotime($trip['date_trajet'])) ?>
                                </span>
                            </div>
                            <span class="fs-5 fw-bold text-primary">
                                <?= number_format($trip['prix'], 2) ?> €
                            </span>
                        </div>
                        <?php if (!empty($trip['description'])): ?>
                            <p class="card-text mt-3 mb-0 text-muted small">
                                <i class="fas fa-quote-left me-1"></i> <?= htmlspecialchars($trip['description']) ?>
                            </p>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php if (isset($trip['conducteur_id']) && $trip['conducteur_id'] == $_SESSION['user_id']): ?>
                                <button type="button" class="btn btn-secondary btn-sm mt-3 w-100" disabled>
                                    <i class="fas fa-user-check me-1"></i> Votre trajet
                                </button>
                            <?php else: ?>
                                <a href="index.php?action=book&trajet_id=<?= $trip['id'] ?>" class="btn btn-primary btn-sm mt-3 w-100">
                                    <i class="fas fa-ticket-alt me-1"></i> Réserver
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'views/_footer.php'; ?>
