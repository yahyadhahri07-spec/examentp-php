<?php include 'views/_header.php'; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($_SESSION['success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($_SESSION['error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!-- Welcome Card -->
<div class="row mb-4">
    <div class="col-12">
        <div class="welcome-card shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4><i class="fas fa-hand-wave me-2"></i> Bonjour, <?= htmlspecialchars($_SESSION['user_nom']) ?> !</h4>
                        <p class="mb-0 text-white-50">
                            <i class="fas fa-id-badge me-1"></i> Rôle :
                            <span class="badge bg-white text-primary ms-1">
                                <?php if ($_SESSION['user_role'] === 'conducteur'): ?>
                                    <i class="fas fa-steering-wheel me-1"></i> Conducteur
                                <?php elseif ($_SESSION['user_role'] === 'passager'): ?>
                                    <i class="fas fa-user me-1"></i> Passager
                                <?php else: ?>
                                    <i class="fas fa-users me-1"></i> Conducteur & Passager
                                <?php endif; ?>
                            </span>
                        </p>
                    </div>
                    <i class="fas fa-car-side fa-3x opacity-50 d-none d-md-block"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mb-4 g-3">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);">
                <i class="fas fa-road"></i>
            </div>
            <div class="stat-number"><?= count($mes_trajets) ?></div>
            <div class="stat-label">Trajets proposés</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, var(--success) 0%, #00B894 100%);">
                <i class="fas fa-ticket-alt"></i>
            </div>
            <div class="stat-number"><?= count($mes_reservations) ?></div>
            <div class="stat-label">Réservations</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, var(--secondary) 0%, #E74C6F 100%);">
                <i class="fas fa-search"></i>
            </div>
            <div class="stat-number">
                <?php
                    $tripCount = (new TripController($db))->listAll();
                    echo count($tripCount);
                ?>
            </div>
            <div class="stat-label">Trajets disponibles</div>
        </div>
    </div>
</div>

<?php if ($_SESSION['user_role'] === 'conducteur' || $_SESSION['user_role'] === 'both'): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-steering-wheel me-2"></i> Mes trajets proposés</h5>
            </div>
            <div class="card-body">
                <?php if (empty($mes_trajets)): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-road fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Vous n'avez proposé aucun trajet.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Trajet</th>
                                    <th>Date</th>
                                    <th>Prix</th>
                                    <th>Places</th>
                                    <th>Statut</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mes_trajets as $trip): ?>
                                    <tr>
                                        <td>
                                            <span class="fw-semibold"><?= htmlspecialchars($trip['depart']) ?></span>
                                            <i class="fas fa-arrow-right mx-1 text-muted small"></i>
                                            <span class="fw-semibold"><?= htmlspecialchars($trip['arrivee']) ?></span>
                                        </td>
                                        <td>
                                            <i class="fas fa-calendar-alt text-muted me-1"></i>
                                            <?= date('d/m/Y H:i', strtotime($trip['date_trajet'])) ?>
                                        </td>
                                        <td class="fw-bold text-primary"><?= number_format($trip['prix'], 2) ?> €</td>
                                        <td>
                                            <span class="badge bg-info"><?= $trip['places'] ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $trip['statut'] === 'actif' ? 'success' : ($trip['statut'] === 'complet' ? 'warning' : 'danger') ?>">
                                                <?php if ($trip['statut'] === 'actif'): ?>
                                                    <i class="fas fa-check-circle me-1"></i>
                                                <?php elseif ($trip['statut'] === 'complet'): ?>
                                                    <i class="fas fa-exclamation-circle me-1"></i>
                                                <?php else: ?>
                                                    <i class="fas fa-times-circle me-1"></i>
                                                <?php endif; ?>
                                                <?= $trip['statut'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="index.php?action=trip_bookings&trajet_id=<?= $trip['id'] ?>" class="btn btn-outline-info btn-sm">
                                                <i class="fas fa-list me-1"></i> Réservations
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                <a href="index.php?action=create_trip" class="btn btn-primary mt-3">
                    <i class="fas fa-plus-circle me-1"></i> Proposer un nouveau trajet
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header" style="background: linear-gradient(135deg, var(--success) 0%, #00B894 100%); color: white;">
                <h5 class="mb-0"><i class="fas fa-ticket-alt me-2"></i> Mes réservations</h5>
            </div>
            <div class="card-body">
                <?php if (empty($mes_reservations)): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-ticket-alt fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Vous n'avez aucune réservation.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Trajet</th>
                                    <th>Date</th>
                                    <th>Conducteur</th>
                                    <th>Prix</th>
                                    <th>Places</th>
                                    <th>Statut</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mes_reservations as $booking): ?>
                                    <tr>
                                        <td>
                                            <span class="fw-semibold"><?= htmlspecialchars($booking['depart']) ?></span>
                                            <i class="fas fa-arrow-right mx-1 text-muted small"></i>
                                            <span class="fw-semibold"><?= htmlspecialchars($booking['arrivee']) ?></span>
                                        </td>
                                        <td>
                                            <i class="fas fa-calendar-alt text-muted me-1"></i>
                                            <?= date('d/m/Y H:i', strtotime($booking['date_trajet'])) ?>
                                        </td>
                                        <td><i class="fas fa-user text-muted me-1"></i><?= htmlspecialchars($booking['conducteur_nom']) ?></td>
                                        <td class="fw-bold text-primary"><?= number_format($booking['prix'], 2) ?> €</td>
                                        <td><span class="badge bg-info"><?= $booking['places_reservees'] ?></span></td>
                                        <td>
                                            <span class="badge bg-<?= $booking['statut'] === 'confirme' ? 'success' : 'danger' ?>">
                                                <?php if ($booking['statut'] === 'confirme'): ?>
                                                    <i class="fas fa-check-circle me-1"></i>
                                                <?php else: ?>
                                                    <i class="fas fa-times-circle me-1"></i>
                                                <?php endif; ?>
                                                <?= $booking['statut'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($booking['statut'] === 'confirme'): ?>
                                                <a href="index.php?action=cancel_booking&booking_id=<?= $booking['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Annuler cette réservation ?')">
                                                    <i class="fas fa-times me-1"></i> Annuler
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                <a href="index.php?action=list_trips" class="btn btn-success mt-3">
                    <i class="fas fa-search me-1"></i> Voir les trajets disponibles
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'views/_footer.php'; ?>
