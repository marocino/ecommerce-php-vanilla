<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1 class="auth-title">Connexion</h1>
            <p class="auth-subtitle">Connectez-vous à votre compte</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    class="form-control" 
                    required
                    value="<?= htmlspecialchars($email ?? '') ?>"
                    placeholder="votre@email.com">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Mot de passe</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    class="form-control" 
                    required
                    placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">
                Se connecter
            </button>
        </form>

        <div class="auth-divider">
            <p>OU</p>
        </div>

        <div class="auth-link">
            <p>Pas encore de compte ? <a href="register">Créer un compte</a></p>
        </div>
        
        <div class="text-center mt-3">
            <p class="text-secondary" style="font-size: 0.875rem;">
                💡 <strong>Compte de test :</strong><br>
                Email: <code>jean.dupont@test.com</code><br>
                Mot de passe: <code>password123</code>
            </p>
        </div>
    </div>
</div>
