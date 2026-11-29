<form class="auth__card" method="post" action="/admin/connexion">
  <p class="auth__brand"><span>M</span> <?= e(cfg('brand')) ?></p>
  <h1>Tableau de bord</h1>
  <?php if ($error): ?><p class="alert alert--error" role="alert"><?= e($error) ?></p><?php endif; ?>
  <?= csrf_field() ?>
  <label>Identifiant<input type="text" name="username" autocomplete="username" required value="<?= e($_POST['username'] ?? '') ?>" autofocus></label>
  <label>Mot de passe<input type="password" name="password" autocomplete="current-password" required></label>
  <button class="btn" type="submit">Se connecter</button>
</form>
