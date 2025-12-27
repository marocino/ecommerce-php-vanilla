<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1 class="auth-title">Inscription</h1>
            <p class="auth-subtitle">Créez votre compte gratuitement</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="nom" class="form-label">Nom complet</label>
                <input 
                    type="text" 
                    name="nom" 
                    id="nom" 
                    class="form-control" 
                    required
                    value="<?= htmlspecialchars($nom ?? '') ?>"
                    placeholder="Jean Dupont">
                <small class="form-helper">Votre nom et prénom</small>
            </div>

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
                <small class="form-helper">Nous ne partagerons jamais votre email</small>
            </div>

            <div class="form-group">
                <label for="adresse" class="form-label">Adresse de livraison</label>
                <input 
                    type="text" 
                    name="adresse" 
                    id="adresse" 
                    class="form-control" 
                    required
                    value="<?= htmlspecialchars($adresse ?? '') ?>"
                    placeholder="10 Rue de la Paix, 75001 Paris">
                <small class="form-helper">Adresse complète avec code postal et ville</small>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Mot de passe</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    class="form-control" 
                    required
                    placeholder="••••••••"
                    minlength="6">
                <small class="form-helper">Minimum 6 caractères</small>
            </div>

            <div class="form-group">
                <label for="password_confirm" class="form-label">Confirmer le mot de passe</label>
                <input 
                    type="password" 
                    name="password_confirm" 
                    id="password_confirm" 
                    class="form-control" 
                    required
                    placeholder="••••••••"
                    minlength="6">
            </div>

            <button type="submit" class="btn btn-secondary btn-block btn-lg">
                Créer mon compte
            </button>
        </form>

        <div class="auth-divider">
            <p>OU</p>
        </div>

        <div class="auth-link">
            <p>Vous avez déjà un compte ? <a href="login">Se connecter</a></p>
        </div>
    </div>
</div>
