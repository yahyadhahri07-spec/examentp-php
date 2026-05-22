<?php include 'views/_header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-1"><i class="fas fa-sign-in-alt"></i> Connexion</h4>
                <p class="mb-0">Accédez à votre compte</p>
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

                <form method="POST" action="index.php?action=login">
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope text-primary"></i> Email
                        </label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="vous@exemple.com" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock text-primary"></i> Mot de passe
                        </label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                        <i class="fas fa-arrow-right me-2"></i> Se connecter
                    </button>
                </form>

                <hr class="my-4">
                <p class="text-center mb-0">
                    Pas encore de compte ?
                    <a href="index.php?action=register" class="fw-bold text-primary text-decoration-none">
                        Inscrivez-vous <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'views/_footer.php'; ?>
