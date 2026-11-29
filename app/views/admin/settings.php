<header class="head"><div><h1>Réglages</h1><p class="muted">Ce qu'il reste à régler, et votre mot de passe.</p></div></header>
<?php if ($notice): ?><p class="alert alert--ok" role="status"><?= e($notice) ?></p><?php endif; ?>
<?php if ($error): ?><p class="alert alert--error" role="alert"><?= e($error) ?></p><?php endif; ?>
<section class="cols">
  <div class="card">
    <h2>Liste de contrôle</h2>
    <ul class="todo">
      <?php foreach ($checklist as $c): ?>
      <li class="<?= $c['done'] ? 'is-done' : '' ?>"><span class="todo__box" aria-hidden="true"><?= $c['done'] ? '✓' : '' ?></span><div><strong><?= e($c['label']) ?></strong><br><small class="muted"><?= e($c['help']) ?></small></div></li>
      <?php endforeach; ?>
    </ul>
    <h3>Où modifier les informations du site ?</h3>
    <p class="muted">Téléphone, adresse, tarifs, certifications : fichier <code>app/config.php</code>. Textes des pages : dossier <code>app/content/</code>. Chaque modification envoyée sur GitHub est publiée automatiquement si le déploiement Git de Hostinger est activé.</p>
  </div>
  <div class="card">
    <h2>Changer de mot de passe</h2>
    <form method="post" class="stack">
      <?= csrf_field() ?>
      <label>Mot de passe actuel<input type="password" name="current" autocomplete="current-password" required></label>
      <label>Nouveau mot de passe (12 caractères minimum)<input type="password" name="password" autocomplete="new-password" required minlength="12"></label>
      <label>Confirmer le nouveau mot de passe<input type="password" name="password2" autocomplete="new-password" required minlength="12"></label>
      <button class="btn" type="submit">Modifier</button>
    </form>
    <h3>Adresse de notification</h3>
    <p class="muted">Les demandes sont envoyées à <code><?= e(cfg('notify_email') ?: cfg('email')) ?></code>. Pour changer : <code>app/config.php</code>, ligne « notify_email ».</p>
  </div>
</section>
