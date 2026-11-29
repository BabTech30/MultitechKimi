<?php $nav = $nav ?? ''; $bare = !empty($bare); $newLeads = $newLeads ?? 0; ?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title ?? 'Tableau de bord') ?> — <?= e(cfg('brand')) ?></title>
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="<?= $bare ? 'is-bare' : '' ?>">
<?php if ($bare): ?>
<main class="auth"><?= $content ?></main>
<?php else: ?>
<aside class="side">
  <a class="side__brand" href="/admin"><span>M</span> <?= e(cfg('brand')) ?></a>
  <nav class="side__nav" aria-label="Tableau de bord">
    <a href="/admin"<?= $nav === 'dashboard' ? ' class="is-active"' : '' ?>><?= icon('chart') ?> Vue d'ensemble</a>
    <a href="/admin/demandes"<?= $nav === 'leads' ? ' class="is-active"' : '' ?>><?= icon('mail') ?> Demandes<?php if ($newLeads > 0): ?> <b class="badge"><?= (int) $newLeads ?></b><?php endif; ?></a>
    <a href="/admin/audience"<?= $nav === 'audience' ? ' class="is-active"' : '' ?>><?= icon('users') ?> Audience</a>
    <a href="/admin/google"<?= $nav === 'google' ? ' class="is-active"' : '' ?>><?= icon('search') ?> Positions Google</a>
    <a href="/admin/reglages"<?= $nav === 'settings' ? ' class="is-active"' : '' ?>><?= icon('wrench') ?> Réglages</a>
  </nav>
  <div class="side__foot">
    <a href="/" target="_blank" rel="noopener">Voir le site <?= icon('arrow', 'ico ico--sm') ?></a>
    <form method="post" action="/admin/deconnexion"><?= csrf_field() ?><button type="submit" class="linkbtn">Se déconnecter</button></form>
  </div>
</aside>
<main class="main">
  <?= $content ?>
</main>
<div class="tip" id="tip" hidden></div>
<script src="<?= asset('js/admin.js') ?>" defer></script>
<?php endif; ?>
</body>
</html>
