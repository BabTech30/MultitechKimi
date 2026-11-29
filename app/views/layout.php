<?php
/** Mise en page commune : en-tête, navigation, pied de page. */
$meta = $meta ?? [];
$title = $meta['title'] ?? cfg('brand');
$description = $meta['description'] ?? '';
$canonical = url($meta['path'] ?? '/');
$noindex = !empty($meta['noindex']);
$active = $active ?? '';
$crumbs = $crumbs ?? [];
$nodes = array_merge([schema_business()], $schema ?? []);
if ($crumbs) {
    $nodes[] = schema_breadcrumb($crumbs);
}
$services = content('services');
$pros = content('pros');
$cities = content('cities');
$a = cfg('address');
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<?php if ($description !== ''): ?>
<meta name="description" content="<?= e($description) ?>">
<?php endif; ?>
<?php if ($noindex): ?>
<meta name="robots" content="noindex, follow">
<?php else: ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?>
<meta name="theme-color" content="#14503f">
<meta name="format-detection" content="telephone=no">
<meta property="og:locale" content="fr_FR">
<meta property="og:site_name" content="<?= e(cfg('brand')) ?>">
<meta property="og:type" content="<?= e($meta['og_type'] ?? 'website') ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e(url('/assets/img/og.png')) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="stylesheet" href="<?= asset('css/site.css') ?>">
<?= schema_script($nodes) . "\n" ?>
</head>
<body>
<a class="skip" href="#contenu">Aller au contenu</a>

<div class="topbar">
  <div class="container topbar__in">
    <span><?= icon('clock', 'ico ico--sm') ?> Urgences <?= e(cfg('availability')) ?> · Montpellier, Lattes et alentours</span>
    <a href="/professionnels">Syndics, bailleurs, agences : espace professionnels <?= icon('arrow', 'ico ico--sm') ?></a>
  </div>
</div>

<header class="site-header">
  <div class="container site-header__in">
    <a class="brand" href="/" aria-label="<?= e(cfg('brand')) ?> — accueil">
      <span class="brand__mark" aria-hidden="true">M</span>
      <span class="brand__text"><strong><?= e(cfg('brand')) ?></strong><small><?= e(cfg('baseline')) ?></small></span>
    </a>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu" aria-label="Ouvrir le menu"><?= icon('menu') ?></button>

    <nav class="nav" id="menu" aria-label="Navigation principale">
      <div class="nav__item nav__item--drop">
        <a href="/#services" class="nav__link<?= $active === 'services' ? ' is-active' : '' ?>">Dépannage</a>
        <div class="nav__drop">
          <?php foreach ($services as $key => $s): ?>
          <a href="<?= e(service_path($key)) ?>"><?= icon($s['icon'], 'ico ico--sm') ?> <?= e($s['nav']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="nav__item nav__item--drop">
        <a href="/professionnels" class="nav__link<?= $active === 'pros' ? ' is-active' : '' ?>">Professionnels</a>
        <div class="nav__drop">
          <?php foreach ($pros as $key => $p): ?>
          <a href="<?= e(pro_path($key)) ?>"><?= icon($p['icon'], 'ico ico--sm') ?> <?= e($p['nav']) ?></a>
          <?php endforeach; ?>
          <a href="/professionnels/tarifs-professionnels"><?= icon('euro', 'ico ico--sm') ?> Tarifs professionnels</a>
        </div>
      </div>
      <a href="/tarifs" class="nav__link<?= $active === 'tarifs' ? ' is-active' : '' ?>">Tarifs</a>
      <a href="/zones-intervention" class="nav__link<?= $active === 'zones' ? ' is-active' : '' ?>">Zones</a>
      <a href="/guides" class="nav__link<?= $active === 'guides' ? ' is-active' : '' ?>">Guides</a>
      <a href="/contact" class="nav__link<?= $active === 'contact' ? ' is-active' : '' ?>">Contact</a>
    </nav>

    <a class="btn btn--call header-call" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> <span><?= e(cfg('phone_display')) ?></span></a>
  </div>
</header>

<main id="contenu">
<?php if ($crumbs): ?>
  <nav class="breadcrumb container" aria-label="Fil d'Ariane">
    <ol>
      <?php $n = count($crumbs); $i = 0; foreach ($crumbs as $label => $href): $i++; ?>
      <li><?php if ($i < $n): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php else: ?><span aria-current="page"><?= e($label) ?></span><?php endif; ?></li>
      <?php endforeach; ?>
    </ol>
  </nav>
<?php endif; ?>
<?= $content ?>
</main>

<footer class="site-footer">
  <div class="container site-footer__grid">
    <div>
      <p class="site-footer__brand"><?= e(cfg('brand')) ?></p>
      <p>Dépannage et maintenance multitechnique à Montpellier et alentours. Un seul interlocuteur pour l'eau, le chauffage, la climatisation et l'électricité.</p>
      <address>
        <?= e($a['street']) ?><br><?= e($a['postcode'] . ' ' . $a['city']) ?><br>
        <a href="<?= e(tel_href()) ?>"><?= e(cfg('phone_display')) ?></a><br>
        <a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a>
        <?php if (wa_enabled()): ?><br><a href="<?= e(wa_href()) ?>" target="_blank" rel="noopener">WhatsApp : envoyez une photo de la panne</a><?php endif; ?>
      </address>
    </div>
    <div>
      <p class="site-footer__title">Dépannage</p>
      <ul>
        <?php foreach ($services as $key => $s): ?>
        <li><a href="<?= e(service_path($key)) ?>"><?= e($s['nav']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <p class="site-footer__title">Professionnels</p>
      <ul>
        <?php foreach ($pros as $key => $p): ?>
        <li><a href="<?= e(pro_path($key)) ?>"><?= e($p['nav']) ?></a></li>
        <?php endforeach; ?>
        <li><a href="/professionnels/tarifs-professionnels">Tarifs professionnels</a></li>
      </ul>
      <p class="site-footer__title">Informations</p>
      <ul>
        <li><a href="/tarifs">Tarifs</a></li>
        <li><a href="/guides">Guides pratiques</a></li>
        <?php if (content('cases')): ?><li><a href="/realisations">Réalisations</a></li><?php endif; ?>
        <li><a href="/a-propos">À propos</a></li>
        <li><a href="/contact">Contact</a></li>
      </ul>
    </div>
    <div>
      <p class="site-footer__title">Zones d'intervention</p>
      <ul>
        <li><a href="/">Montpellier</a></li>
        <?php foreach ($cities as $slug => $c): ?>
        <li><a href="<?= e(city_path($slug)) ?>"><?= e($c['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="container site-footer__legal">
    <p>© <?= date('Y') ?> <?= e(cfg('brand')) ?><?= cfg('siret') ? ' · SIRET ' . e(cfg('siret')) : '' ?> · <a href="/mentions-legales">Mentions légales</a> · <a href="/politique-de-confidentialite">Confidentialité</a></p>
    <p>Pour Lucille ❤️</p>
  </div>
</footer>

<div class="mobile-bar">
  <a class="btn btn--call" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> Appeler</a>
  <?php if (wa_enabled()): ?><a class="btn btn--wa" href="<?= e(wa_href()) ?>" target="_blank" rel="noopener"><?= icon('chat') ?> WhatsApp</a><?php endif; ?>
  <a class="btn btn--primary" href="/contact"><?= icon('file') ?> Devis</a>
</div>

<script src="<?= asset('js/site.js') ?>" defer></script>
</body>
</html>
