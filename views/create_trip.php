<?php include 'views/_header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i> Proposer un trajet</h4>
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

                <form method="POST" action="index.php?action=create_trip">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="depart" class="form-label">
                                <i class="fas fa-map-marker-alt text-primary"></i> Ville de départ *
                            </label>
                            <input type="text" class="form-control" id="depart" name="depart" placeholder="Paris" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="arrivee" class="form-label">
                                <i class="fas fa-flag-checkered text-success"></i> Ville d'arrivée *
                            </label>
                            <input type="text" class="form-control" id="arrivee" name="arrivee" placeholder="Lyon" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_trajet" class="form-label">
                                <i class="fas fa-calendar-alt text-primary"></i> Date et heure *
                            </label>
                            <input type="datetime-local" class="form-control" id="date_trajet" name="date_trajet" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="prix" class="form-label">
                                <i class="fas fa-euro-sign text-primary"></i> Prix (€) *
                            </label>
                            <input type="number" step="0.01" min="0" class="form-control" id="prix" name="prix" placeholder="15.00" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="places" class="form-label">
                                <i class="fas fa-users text-primary"></i> Places *
                            </label>
                            <input type="number" min="1" max="10" class="form-control" id="places" name="places" value="3" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="description" class="form-label">
                            <i class="fas fa-comment text-primary"></i> Description
                        </label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Point de rendez-vous, bagages autorisés, etc..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                        <i class="fas fa-upload me-2"></i> Publier le trajet
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'views/_footer.php'; ?>
