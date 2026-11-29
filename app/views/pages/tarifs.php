<?php
$rates = cfg('rates');
$forfait = (int) cfg('prices.depannage.price');
$quarter = (int) $rates['quarter'];
$groups = [];
foreach (cfg('prices') as $key => $p) {
    $groups[$p['group']][$key] = $p;
}
$fmt = static function (array $p): string {
    if ((int) $p['price'] === 0) {
        return 'Gratuit';
    }
    return (!empty($p['from']) ? 'dès ' : '') . (!empty($p['plus']) ? '+ ' : '') . (int) $p['price'] . ' €';
};
?>
<section class="page-hero page-hero--slim">
  <div class="container">
    <p class="eyebrow"><?= icon('euro', 'ico ico--sm') ?> Tarifs <?= (int) cfg('prices_year') ?> · particuliers</p>
    <h1>Tarifs de dépannage à Montpellier : plomberie, chauffage, climatisation, électricité</h1>
    <p class="lead">Tous nos prix sont affichés, y compris la main-d'œuvre, le déplacement et les majorations. Et vous recevez un devis avant toute réparation : vous décidez en connaissance de cause.</p>
  </div>
</section>

<section class="section" aria-labelledby="calc-title">
  <div class="container">
    <h2 id="calc-title">Comment se calcule le prix d'un dépannage</h2>
    <div class="grid grid--3 prices">
      <div class="price-card">
        <p class="price-card__label">1. Forfait dépannage</p>
        <p class="price-card__price"><?= $forfait ?> €<small> TTC</small></p>
        <p class="price-card__note">Déplacement en zone 1 et diagnostic, jusqu'à 30 minutes sur place. Si vous ne donnez pas suite au devis, vous ne réglez que ce forfait.</p>
      </div>
      <div class="price-card">
        <p class="price-card__label">2. Main-d'œuvre de réparation</p>
        <p class="price-card__price"><?= $quarter ?> €<small> TTC le quart d'heure</small></p>
        <p class="price-card__note">Soit <?= 4 * $quarter ?> € TTC l'heure. Décompte par quart d'heure entamé, à partir de la fin du diagnostic. Pièces et fournitures en sus.</p>
      </div>
      <div class="price-card">
        <p class="price-card__label">3. Travaux plus importants</p>
        <p class="price-card__price">Devis gratuit</p>
        <p class="price-card__note">Remplacement d'un appareil, reprise d'un réseau, remise en état après sinistre : devis écrit, détaillé et sans engagement.</p>
      </div>
    </div>
    <div class="callout callout--example">
      <p><strong>Exemple.</strong> Fuite sous un évier à Montpellier, un mardi à 15 h, réparée en 45 minutes après le diagnostic : <?= $forfait ?> € + 3 × <?= $quarter ?> € = <strong><?= $forfait + 3 * $quarter ?> € TTC</strong>, plus les pièces remplacées.</p>
    </div>
  </div>
</section>

<section class="section section--alt" aria-labelledby="zones-title">
  <div class="container">
    <div class="split">
      <div>
        <h2 id="zones-title">Déplacement : trois zones autour de Lattes</h2>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Zone</th><th>Communes</th><th>Forfait dépannage</th></tr></thead>
            <tbody>
              <?php foreach (cfg('zones') as $zone): ?>
              <tr><td><strong><?= e($zone['label']) ?></strong></td><td><?= e($zone['cities']) ?></td><td class="table__price"><?= $forfait + (int) $zone['fee'] ?> €</td></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p class="note">Nous partons de Lattes : le forfait tient compte du temps de trajet. Les autres prix de cette page s'entendent en zone 1 ; ajoutez <?= (int) cfg('zones.2.fee') ?> € en zone 2 et <?= (int) cfg('zones.3.fee') ?> € en zone 3.</p>
      </div>
      <div>
        <h2>Majorations d'horaires</h2>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Créneau</th><th>Majoration</th></tr></thead>
            <tbody>
              <tr><td>Du lundi au vendredi, 7 h – 18 h</td><td class="table__price">Aucune</td></tr>
              <tr><td><?= e($rates['evening_label']) ?></td><td class="table__price">+ <?= (int) $rates['evening_pct'] ?> %</td></tr>
              <tr><td><?= e($rates['night_label']) ?></td><td class="table__price">+ <?= (int) $rates['night_pct'] ?> %</td></tr>
            </tbody>
          </table>
        </div>
        <p class="note">La majoration s'applique au forfait et à la main-d'œuvre, pas aux pièces. Le tarif applicable vous est confirmé au téléphone avant tout déplacement.</p>
      </div>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="grid-title">
  <div class="container container--narrow">
    <h2 id="grid-title">Prix des prestations courantes</h2>
    <?php foreach ($groups as $group => $items): ?>
    <h3 class="table-title"><?= e($group) ?></h3>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Prestation</th><th>Prix TTC</th><th>Ce qui est compris</th></tr></thead>
        <tbody>
          <?php foreach ($items as $p): ?>
          <tr><td><strong><?= e($p['label']) ?></strong></td><td class="table__price"><?= e($fmt($p)) ?></td><td><?= e($p['note']) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endforeach; ?>
    <p class="note">Prix en euros toutes taxes comprises, pour les particuliers, en zone 1 et aux horaires de journée.<?= cfg('vat_exempt') ? ' ' . e(cfg('vat_mention')) . '.' : '' ?> Un devis écrit est remis avant toute prestation.</p>

    <div class="callout">
      <p class="eyebrow"><?= icon('building', 'ico ico--sm') ?> Syndics, bailleurs, agences immobilières</p>
      <h2>Une grille dédiée aux professionnels</h2>
      <p>Taux horaire à partir de <?= (int) cfg('pro.tiers.contrat.hour') ?> € HT, déplacement inclus en zone 1 sous contrat, majorations réduites, facturation mensuelle regroupée et priorité sur les urgences. <a href="/professionnels/tarifs-professionnels">Voir les tarifs professionnels</a>.</p>
    </div>
  </div>
</section>

<?= view('partials/faq', ['faq' => $faq, 'faqTitle' => 'Questions fréquentes sur les tarifs']) ?>
<?= view('partials/cta') ?>
