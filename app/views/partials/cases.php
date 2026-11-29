<?php
/** Bloc « Réalisations » (n'affiche rien tant qu'aucun chantier n'est renseigné). Paramètre : $limit. */
$cases = content('cases');
if (!$cases) {
    return;
}
?>
<section class="section" aria-labelledby="cases-title">
  <div class="container">
    <p class="eyebrow">Chantiers réels</p>
    <h2 id="cases-title">Nos dernières réalisations</h2>
    <div class="grid grid--3 cases">
      <?php foreach (array_slice($cases, 0, $limit ?? 3, true) as $slug => $case): ?>
      <?= view('partials/case-card', ['case' => $case, 'slug' => $slug]) ?>
      <?php endforeach; ?>
    </div>
    <p class="center"><a class="link-more" href="/realisations">Toutes les réalisations <?= icon('arrow', 'ico ico--sm') ?></a></p>
  </div>
</section>
