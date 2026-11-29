<?php $guides = content('guides'); ?>
<section class="page-hero page-hero--slim">
  <div class="container">
    <p class="eyebrow"><?= icon('file', 'ico ico--sm') ?> Guides pratiques</p>
    <h1>Guides pratiques : dégâts des eaux, entretien, copropriété</h1>
    <p class="lead">Des réponses claires aux questions que nous posent chaque semaine les gestionnaires d'immeubles, les bailleurs et les particuliers.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="grid grid--2 cards">
      <?php foreach ($guides as $slug => $g): ?>
      <a class="card" href="/guides/<?= e($slug) ?>">
        <span class="tag"><?= $g['audience'] === 'pros' ? 'Gestionnaires et bailleurs' : 'Particuliers et locataires' ?> · lecture <?= e($g['read']) ?></span>
        <h2 class="h3"><?= e($g['h1']) ?></h2>
        <p><?= e($g['lead']) ?></p>
        <span class="card__more">Lire le guide <?= icon('arrow', 'ico ico--sm') ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?= view('partials/cta') ?>
