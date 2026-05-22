<?php include 'views/_header.php'; ?>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i> Réservations du trajet</h5>
            </div>
            <div class="card-body">
                <?php if ($trip): ?>
                    <div class="p-4 bg-light rounded-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold mb-1">
                                    <span class="text-primary"><?= htmlspecialchars($trip['depart']) ?></span>
                                    <i class="fas fa-arrow-right mx-2"></i>
                                    <span class="text-success"><?= htmlspecialchars($trip['arrivee']) ?></span>
                                </h5>
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt me-1"></i> <?= date('d/m/Y H:i', strtotime($trip['date_trajet'])) ?>
                                </small>
                            </div>
                            <span class="badge bg-info fs-6">
                                <i class="fas fa-users me-1"></i> <?= $trip['places'] ?> place(s)
                            </span>
                        </div>
                    </div>

                    <?php if (empty($bookings)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-ticket-alt fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">Aucune réservation pour ce trajet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Passager</th>
                                        <th>Email</th>
                                        <th>Places</th>
                                        <th>Réservé le</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $total = 0; ?>
                                    <?php foreach ($bookings as $booking): ?>
                                        <?php if ($booking['statut'] === 'confirme') $total += $booking['places_reservees']; ?>
                                        <tr>
                                            <td>
                                                <i class="fas fa-user-circle fa-lg text-primary me-2"></i>
                                                <?= htmlspecialchars($booking['passager_nom']) ?>
                                            </td>
                                            <td><?= htmlspecialchars($booking['passager_email']) ?></td>
                                            <td><span class="badge bg-info"><?= $booking['places_reservees'] ?></span></td>
                                            <td>
                                                <i class="fas fa-clock text-muted me-1"></i>
                                                <?= date('d/m/Y H:i', strtotime($booking['date_creation'])) ?>
                                            </td>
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
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3 p-3 bg-light rounded-3">
                            <strong>Total des places réservées :</strong>
                            <span class="badge bg-primary ms-2 fs-6"><?= $total ?></span>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-danger">Trajet introuvable.</div>
                <?php endif; ?>
                <a href="index.php?action=dashboard" class="btn btn-secondary mt-3">
                    <i class="fas fa-arrow-left me-1"></i> Retour au tableau de bord
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'views/_footer.php'; ?>
