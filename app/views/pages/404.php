<section class="section">
  <div class="container container--narrow center">
    <p class="eyebrow">Erreur 404</p>
    <h1>Cette page n'existe pas (ou plus)</h1>
    <p class="lead">Le plus simple est de repartir de l'accueil, ou de nous appeler si c'est urgent.</p>
    <p class="actions actions--center">
      <a class="btn btn--primary btn--lg" href="/">Retour à l'accueil</a>
      <a class="btn btn--call btn--lg" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> <?= e(cfg('phone_display')) ?></a>
    </p>
  </div>
</section>
