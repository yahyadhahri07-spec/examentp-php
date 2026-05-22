<?php include 'views/_header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-ticket-alt me-2"></i> Réserver un trajet</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php foreach ($errors as $error): ?>
                            <?= htmlspecialchars($error) ?><br>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($trip): ?>
                    <div class="p-4 bg-light rounded-3 mb-4">
                        <div class="text-center mb-3">
                            <h5 class="fw-bold mb-0">
                                <span class="text-primary"><?= htmlspecialchars($trip['depart']) ?></span>
                                <i class="fas fa-arrow-right mx-2"></i>
                                <span class="text-success"><?= htmlspecialchars($trip['arrivee']) ?></span>
                            </h5>
                        </div>
                        <div class="row text-center g-3">
                            <div class="col-4">
                                <small class="text-muted d-block">Date</small>
                                <strong><i class="fas fa-calendar-alt me-1"></i><?= date('d/m/Y', strtotime($trip['date_trajet'])) ?></strong>
                            </div>
                            <div class="col-4">
                                <small class="text-muted d-block">Heure</small>
                                <strong><i class="fas fa-clock me-1"></i><?= date('H:i', strtotime($trip['date_trajet'])) ?></strong>
                            </div>
                            <div class="col-4">
                                <small class="text-muted d-block">Prix</small>
                                <strong class="text-primary"><i class="fas fa-euro-sign me-1"></i><?= number_format($trip['prix'], 2) ?></strong>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span><i class="fas fa-user text-muted me-1"></i> <?= htmlspecialchars($trip['conducteur_nom']) ?></span>
                            <span><span class="badge bg-info"><i class="fas fa-users me-1"></i><?= $trip['places'] ?> disponible(s)</span></span>
                        </div>
                    </div>

                    <form method="POST" action="index.php?action=book&trajet_id=<?= $trip['id'] ?>">
                        <div class="mb-4">
                            <label for="places_reservees" class="form-label">
                                <i class="fas fa-user-plus text-primary"></i> Nombre de places à réserver *
                            </label>
                            <input type="number" class="form-control form-control-lg" id="places_reservees" name="places_reservees" min="1" max="<?= $trip['places'] ?>" value="1" required>
                            <div class="form-text">Maximum : <?= $trip['places'] ?> place(s) disponible(s)</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg">
                            <i class="fas fa-check-circle me-2"></i> Confirmer la réservation
                        </button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-danger text-center py-4">
                        <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
                        <p class="mb-0">Trajet introuvable.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'views/_footer.php'; ?>
