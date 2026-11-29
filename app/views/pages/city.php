<?php $services = content('services'); ?>
<section class="page-hero">
  <div class="container page-hero__grid">
    <div>
      <p class="eyebrow"><?= icon('pin', 'ico ico--sm') ?> <?= e($c['name']) ?> (<?= e($c['cp']) ?>) · <?= e(cfg('availability')) ?></p>
      <h1><?= e($c['h1']) ?></h1>
      <p class="lead"><?= e($c['lead']) ?></p>
      <p class="actions">
        <a class="btn btn--call btn--lg" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> <?= e(cfg('phone_display')) ?></a>
        <a class="btn btn--light btn--lg" href="#demande">Demander une intervention</a>
      </p>
    </div>
    <aside class="panel">
      <h2>À <?= e($c['name']) ?></h2>
      <ul class="checklist">
        <?php if (!empty($c['delay'])): ?><li><?= icon('clock', 'ico ico--sm') ?> Délai indicatif en urgence : <?= e($c['delay']) ?></li><?php endif; ?>
        <li><?= icon('check', 'ico ico--sm') ?> Urgences <?= e(cfg('availability')) ?></li>
        <li><?= icon('check', 'ico ico--sm') ?> Forfait dépannage <?= (int) cfg('prices.depannage.price') ?> € TTC, déplacement inclus</li>
        <li><?= icon('check', 'ico ico--sm') ?> Syndics, bailleurs, agences et particuliers</li>
      </ul>
      <?php if (!empty($c['quartiers'])): ?>
      <p class="panel__title">Secteurs desservis</p>
      <p class="muted"><?= e(implode(' · ', $c['quartiers'])) ?></p>
      <?php endif; ?>
    </aside>
  </div>
</section>

<section class="section">
  <div class="container container--narrow prose">
    <?php foreach ($c['sections'] as $sec): ?>
    <h2><?= e($sec['h2']) ?></h2>
    <?= $sec['html'] ?>
    <?php endforeach; ?>
  </div>
</section>

<section class="section section--alt" aria-labelledby="services-title">
  <div class="container">
    <h2 id="services-title">Nos dépannages à <?= e($c['name']) ?></h2>
    <div class="grid grid--4 cards cards--compact">
      <?php foreach ($services as $key => $s): ?>
      <a class="card" href="<?= e(service_path($key)) ?>">
        <span class="card__icon"><?= icon($s['icon']) ?></span>
        <h3><?= e($s['nav']) ?></h3>
        <p><?= e($s['card']) ?></p>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= view('partials/faq', ['faq' => $c['faq'], 'faqTitle' => 'Questions fréquentes à ' . $c['name']]) ?>

<section class="section section--alt">
  <div class="container">
    <p class="zones-inline"><strong>Nous intervenons aussi à :</strong> <a href="/">Montpellier</a><?php foreach (content('cities') as $other => $oc): if ($other === $slug) continue; ?>, <a href="<?= e(city_path($other)) ?>"><?= e($oc['name']) ?></a><?php endforeach; ?>.</p>
  </div>
  <div class="container container--narrow">
    <?= view('partials/lead-form', ['meta' => $meta, 'old' => ['city' => $c['name']], 'formTitle' => "Demander une intervention à " . $c['name']]) ?>
  </div>
</section>
