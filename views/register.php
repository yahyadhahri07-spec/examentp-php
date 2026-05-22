<?php include 'views/_header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-1"><i class="fas fa-user-plus"></i> Inscription</h4>
                <p class="mb-0">Créez votre compte gratuitement</p>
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

                <form method="POST" action="index.php?action=register">
                    <div class="mb-3">
                        <label for="nom" class="form-label">
                            <i class="fas fa-user text-primary"></i> Nom complet *
                        </label>
                        <input type="text" class="form-control" id="nom" name="nom" placeholder="Jean Dupont" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope text-primary"></i> Email *
                        </label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="vous@exemple.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="telephone" class="form-label">
                            <i class="fas fa-phone text-primary"></i> Téléphone
                        </label>
                        <input type="text" class="form-control" id="telephone" name="telephone" placeholder="+33 6 12 34 56 78">
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">
                            <i class="fas fa-id-card text-primary"></i> Je suis *
                        </label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="passager">Passager</option>
                            <option value="conducteur">Conducteur</option>
                            <option value="both">Les deux</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock text-primary"></i> Mot de passe *
                            </label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Min. 6 caractères" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirm" class="form-label">
                                <i class="fas fa-check-circle text-primary"></i> Confirmation *
                            </label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Répétez le mot de passe" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg mt-2">
                        <i class="fas fa-user-plus me-2"></i> Créer mon compte
                    </button>
                </form>

                <hr class="my-4">
                <p class="text-center mb-0">
                    Déjà inscrit ?
                    <a href="index.php?action=login" class="fw-bold text-primary text-decoration-none">
                        Connectez-vous <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'views/_footer.php'; ?>
