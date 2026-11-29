<form class="auth__card" method="post" action="/admin/installation">
  <p class="auth__brand"><span>M</span> <?= e(cfg('brand')) ?></p>
  <h1>Créer votre accès</h1>
  <p class="muted">Première visite : choisissez l'identifiant et le mot de passe du tableau de bord. Cette page disparaît ensuite définitivement.</p>
  <?php if ($error): ?><p class="alert alert--error" role="alert"><?= e($error) ?></p><?php endif; ?>
  <?= csrf_field() ?>
  <label>Identifiant<input type="text" name="username" autocomplete="username" required minlength="3" value="<?= e($_POST['username'] ?? '') ?>" autofocus></label>
  <label>Mot de passe (12 caractères minimum)<input type="password" name="password" autocomplete="new-password" required minlength="12"></label>
  <label>Confirmer le mot de passe<input type="password" name="password2" autocomplete="new-password" required minlength="12"></label>
  <button class="btn" type="submit">Créer mon accès</button>
</form>
