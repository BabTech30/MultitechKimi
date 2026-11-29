<?php
$pros = content('pros');
$formType = ['syndic' => 'syndic', 'bailleur' => 'bailleur', 'agence' => 'agence'][$key] ?? 'autre-pro';
?>
<section class="page-hero page-hero--pro">
  <div class="container page-hero__grid">
    <div>
      <p class="eyebrow"><?= icon($p['icon'], 'ico ico--sm') ?> <?= e($p['audience']) ?></p>
      <h1><?= e($p['h1']) ?></h1>
      <p class="lead"><?= e($p['lead']) ?></p>
      <p class="actions">
        <a class="btn btn--call btn--lg" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> <?= e(cfg('phone_display')) ?></a>
        <a class="btn btn--light btn--lg" href="#demande">Être rappelé</a>
      </p>
    </div>
    <aside class="panel">
      <h2>En résumé</h2>
      <ul class="checklist">
        <?php foreach ($p['offers'] as $o): ?><li><?= icon('check', 'ico ico--sm') ?> <?= e($o['t']) ?></li><?php endforeach; ?>
        <li><?= icon('check', 'ico ico--sm') ?> Assurance décennale et RC pro</li>
      </ul>
    </aside>
  </div>
</section>

<?php if ($p['pains']): ?>
<section class="section" aria-labelledby="pains-title">
  <div class="container">
    <p class="eyebrow">Ce que vous vivez — ce que nous changeons</p>
    <h2 id="pains-title">Vos irritants, nos réponses</h2>
    <div class="grid grid--2 pains">
      <?php foreach ($p['pains'] as $pain): ?>
      <div class="pain"><h3><?= e($pain['t']) ?></h3><p><?= icon('arrow', 'ico ico--sm') ?> <?= e($pain['d']) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section section--alt" aria-labelledby="offers-title">
  <div class="container">
    <h2 id="offers-title">Notre offre</h2>
    <ul class="features features--grid">
      <?php foreach ($p['offers'] as $o): ?>
      <li><?= icon($o['icon']) ?><div><h3><?= e($o['t']) ?></h3><p><?= e($o['d']) ?></p></div></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section">
  <div class="container layout-aside">
    <article class="prose">
      <?php foreach ($p['sections'] as $sec): ?>
      <h2><?= e($sec['h2']) ?></h2>
      <?= $sec['html'] ?>
      <?php endforeach; ?>
    </article>
    <aside class="sidebar">
      <div class="panel panel--sticky">
        <h2>Parlons de votre patrimoine</h2>
        <p>Un premier échange de vingt minutes, sans engagement.</p>
        <a class="btn btn--call btn--block" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> <?= e(cfg('phone_display')) ?></a>
        <?php if (wa_enabled()): ?><a class="btn btn--wa btn--block" href="<?= e(wa_href(mb_strtolower($p['nav']))) ?>" target="_blank" rel="noopener"><?= icon('chat') ?> Photo par WhatsApp</a><?php endif; ?>
        <a class="btn btn--primary btn--block" href="#demande">Être rappelé</a>
        <hr>
        <p class="panel__title">Autres offres professionnelles</p>
        <ul class="linklist">
          <li><a href="/professionnels/tarifs-professionnels"><strong>Tarifs professionnels</strong></a></li>
          <?php foreach ($pros as $k => $other): if ($k === $key) continue; ?>
          <li><a href="<?= e(pro_path($k)) ?>"><?= e($other['nav']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</section>

<section class="section section--alt" aria-labelledby="how-title">
  <div class="container">
    <h2 id="how-title">De la demande au compte rendu</h2>
    <?= view('partials/steps', ['pro' => true]) ?>
  </div>
</section>

<?= view('partials/faq', ['faq' => $p['faq']]) ?>

<section class="section section--alt">
  <div class="container container--narrow">
    <?= view('partials/lead-form', ['meta' => $meta, 'formType' => $formType, 'formService' => $key === 'contrat' ? 'contrat' : 'autre', 'formTitle' => "Être rappelé par " . cfg('owner_first'), 'formIntro' => "Indiquez vos coordonnées et quelques mots sur votre patrimoine."]) ?>
  </div>
</section>
