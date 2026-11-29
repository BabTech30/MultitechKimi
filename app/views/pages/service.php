<?php
$services = content('services');
$formTypeGuess = 'particulier';
?>
<section class="page-hero">
  <div class="container page-hero__grid">
    <div>
      <p class="eyebrow"><?= icon($s['icon'], 'ico ico--sm') ?> Dépannage <?= e(mb_strtolower($s['nav'])) ?> · <?= e(cfg('availability')) ?></p>
      <h1><?= e($s['h1']) ?></h1>
      <p class="lead"><?= e($s['lead']) ?></p>
      <p class="actions">
        <a class="btn btn--call btn--lg" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> <?= e(cfg('phone_display')) ?></a>
        <a class="btn btn--light btn--lg" href="#demande">Demander une intervention</a>
      </p>
    </div>
    <aside class="panel">
      <h2>Nous intervenons pour</h2>
      <ul class="checklist">
        <?php foreach ($s['urgent'] as $u): ?><li><?= icon('check', 'ico ico--sm') ?> <?= e($u) ?></li><?php endforeach; ?>
      </ul>
    </aside>
  </div>
</section>

<section class="section">
  <div class="container layout-aside">
    <article class="prose">
      <?php foreach ($s['sections'] as $sec): ?>
      <h2><?= e($sec['h2']) ?></h2>
      <?= $sec['html'] ?>
      <?php endforeach; ?>

      <div class="callout">
        <p class="eyebrow"><?= icon('building', 'ico ico--sm') ?> Professionnels de l'immobilier</p>
        <h2><?= e($s['pro']['h2']) ?></h2>
        <?= $s['pro']['html'] ?>
      </div>
    </article>
    <aside class="sidebar">
      <div class="panel panel--sticky">
        <h2>Besoin d'aide maintenant ?</h2>
        <p>Urgences <?= e(cfg('availability')) ?>. Délais indicatifs : <?php $d = []; foreach (cfg('delays') as $city => $delay) { $d[] = e($delay) . ' à ' . e($city); } echo implode(', ', $d); ?>.</p>
        <a class="btn btn--call btn--block" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> <?= e(cfg('phone_display')) ?></a>
        <?php if (wa_enabled()): ?><a class="btn btn--wa btn--block" href="<?= e(wa_href(mb_strtolower($s['nav']))) ?>" target="_blank" rel="noopener"><?= icon('chat') ?> Photo par WhatsApp</a><?php endif; ?>
        <a class="btn btn--primary btn--block" href="#demande">Formulaire de demande</a>
        <hr>
        <p class="panel__title">Qualifications</p>
        <ul class="checklist checklist--muted">
          <?php foreach (cfg('certifications') as $c): ?><li><?= icon('shield', 'ico ico--sm') ?> <?= e($c['label']) ?></li><?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</section>

<section class="section section--alt" aria-labelledby="prices-title">
  <div class="container">
    <h2 id="prices-title">Tarifs <?= e(mb_strtolower($s['nav'])) ?></h2>
    <?= view('partials/prices', ['priceKeys' => $s['prices']]) ?>
    <p class="center"><a class="link-more" href="/tarifs">Voir tous les tarifs <?= icon('arrow', 'ico ico--sm') ?></a></p>
  </div>
</section>

<section class="section" aria-labelledby="how-title">
  <div class="container">
    <h2 id="how-title">Déroulé d'une intervention</h2>
    <?= view('partials/steps') ?>
  </div>
</section>

<?= view('partials/faq', ['faq' => $s['faq'], 'faqTitle' => 'Questions fréquentes — ' . mb_strtolower($s['nav'])]) ?>

<section class="section section--alt" aria-labelledby="related-title">
  <div class="container">
    <h2 id="related-title">Services liés</h2>
    <div class="grid grid--3 cards cards--compact">
      <?php foreach ($s['related'] as $rk): $r = $services[$rk]; ?>
      <a class="card" href="<?= e(service_path($rk)) ?>">
        <span class="card__icon"><?= icon($r['icon']) ?></span>
        <h3><?= e($r['nav']) ?></h3>
        <p><?= e($r['card']) ?></p>
      </a>
      <?php endforeach; ?>
    </div>
    <p class="zones-inline"><strong>Zones d'intervention :</strong> <a href="/">Montpellier</a><?php foreach (content('cities') as $slug => $c): ?>, <a href="<?= e(city_path($slug)) ?>"><?= e($c['name']) ?></a><?php endforeach; ?>.</p>
  </div>
</section>

<section class="section">
  <div class="container container--narrow">
    <?= view('partials/lead-form', ['meta' => $meta, 'formService' => $key, 'formTitle' => "Demander une intervention", 'formIntro' => "Décrivez la panne : nous vous rappelons rapidement."]) ?>
  </div>
</section>
