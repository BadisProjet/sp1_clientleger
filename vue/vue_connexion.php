<div class="login-panel">
    <p class="login-panel__eyebrow">Accès sécurisé</p>
    <h2 class="login-panel__title">Connexion</h2>
    <p class="login-panel__sub">Saisissez vos identifiants professionnels.</p>

    <form method="post" autocomplete="on" class="login-panel__form">
        <div class="field">
            <label for="login-email">Adresse email</label>
            <input id="login-email" type="email" name="email" required autocomplete="username" placeholder="nom@totoecole.com">
        </div>
        <div class="field">
            <label for="login-mdp">Mot de passe</label>
            <input id="login-mdp" type="password" name="mdp" required autocomplete="current-password" placeholder="••••••••">
        </div>
        <div class="login-panel__actions">
            <input type="reset" class="btn btn--ghost" value="Effacer">
            <input type="submit" class="btn btn--primary" name="Connexion" value="Se connecter">
        </div>
    </form>
</div>
