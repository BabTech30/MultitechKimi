<section class="page-hero page-hero--slim">
  <div class="container">
    <p class="eyebrow"><?= icon('camera', 'ico ico--sm') ?> Réalisations</p>
    <h1>Nos réalisations à Montpellier et alentours</h1>
    <p class="lead">Des chantiers réels, photos à l'appui : le problème, ce que nous avons fait, le résultat pour le client.</p>
  </div>
</section>
<section class="section">
  <div class="container container--narrow cases cases--full">
    <?php foreach (content('cases') as $slug => $case): ?>
    <?= view('partials/case-card', ['case' => $case, 'slug' => $slug, 'full' => true]) ?>
    <?php endforeach; ?>
  </div>
</section>
<?= view('partials/cta') ?>
