<?php $cities = content('cities'); ?>
<section class="page-hero page-hero--slim">
  <div class="container">
    <p class="eyebrow"><?= icon('pin', 'ico ico--sm') ?> Zone d'intervention</p>
    <h1>Nos zones d'intervention autour de Montpellier</h1>
    <p class="lead">Basés à Lattes, nous couvrons Montpellier et les communes du sud et de l'est de la métropole, jusqu'au littoral. Urgences <?= e(cfg('availability')) ?>, intervention sous <?= e(cfg('urgent_delay')) ?> en règle générale. Le déplacement est inclus dans le forfait ; il est simplement ajusté selon la distance.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="grid grid--3 cards">
      <a class="card" href="/">
        <span class="card__icon"><?= icon('pin') ?></span>
        <h3>Montpellier <small>34000 · 34070 · 34080 · 34090</small></h3>
        <p>Tous les quartiers : Écusson, Antigone, Port Marianne, Hôpitaux-Facultés, Croix d'Argent, Mosson, Prés d'Arènes, Les Cévennes.</p>
        <span class="card__more">Zone 1 · forfait dépannage <?= (int) cfg('prices.depannage.price') ?> € TTC</span>
      </a>
      <?php foreach ($cities as $slug => $c): ?>
      <a class="card" href="<?= e(city_path($slug)) ?>">
        <span class="card__icon"><?= icon('pin') ?></span>
        <h3><?= e($c['name']) ?> <small><?= e($c['cp']) ?></small></h3>
        <p><?= e(implode(' · ', array_slice($c['quartiers'], 0, 5))) ?></p>
        <span class="card__more">Zone <?= (int) ($c['zone'] ?? 1) ?> · forfait dépannage <?= (int) cfg('prices.depannage.price') + (int) cfg('zones.' . ($c['zone'] ?? 1) . '.fee') ?> € TTC <?= icon('arrow', 'ico ico--sm') ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <p class="note">Votre commune n'est pas dans la liste ? Appelez-nous : selon l'intervention, nous nous déplaçons aussi dans les communes limitrophes.</p>
  </div>
</section>
<?= view('partials/cta') ?>
