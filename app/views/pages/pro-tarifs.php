<?php
$pro = cfg('pro');
$tiers = $pro['tiers'];
$zones = cfg('zones');
$exempt = (bool) cfg('vat_exempt');
$travel = static fn(array $t) => implode(' / ', array_map(static fn($v) => (int) $v === 0 ? 'inclus' : (int) $v . ' €', $t['travel']));
?>
<section class="page-hero page-hero--pro">
  <div class="container page-hero__grid">
    <div>
      <p class="eyebrow"><?= icon('euro', 'ico ico--sm') ?> Tarifs professionnels <?= (int) cfg('prices_year') ?></p>
      <h1>Tarifs pour syndics, bailleurs et agences immobilières à Montpellier</h1>
      <p class="lead">Une grille publique, en euros hors taxes : vous savez ce que coûtera une intervention avant de nous appeler. Trois niveaux, selon que vous nous sollicitez une fois, régulièrement, ou que vous nous confiez l'astreinte de vos immeubles.</p>
      <p class="actions">
        <a class="btn btn--call btn--lg" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> <?= e(cfg('phone_display')) ?></a>
        <a class="btn btn--light btn--lg" href="#demande">Ouvrir un compte pro</a>
      </p>
    </div>
    <aside class="panel">
      <h2>L'essentiel</h2>
      <ul class="checklist">
        <li><?= icon('check', 'ico ico--sm') ?> Taux horaire de <?= (int) $tiers['contrat']['hour'] ?> à <?= (int) $tiers['demande']['hour'] ?> € HT</li>
        <li><?= icon('check', 'ico ico--sm') ?> Compte professionnel gratuit, sans engagement de volume</li>
        <li><?= icon('check', 'ico ico--sm') ?> Urgences sous <?= e(cfg('urgent_delay')) ?> en règle générale, clients en compte d'abord</li>
        <li><?= icon('check', 'ico ico--sm') ?> Compte rendu photo après chaque intervention</li>
        <?php if ($exempt): ?><li><?= icon('check', 'ico ico--sm') ?> Pas de TVA : le montant HT est le montant facturé</li><?php endif; ?>
      </ul>
    </aside>
  </div>
</section>

<section class="section" aria-labelledby="tiers-title">
  <div class="container">
    <h2 id="tiers-title">Trois niveaux de collaboration</h2>
    <div class="table-wrap">
      <table class="table table--tiers">
        <thead>
          <tr><th></th><?php foreach ($tiers as $k => $t): ?><th<?= $k === 'contrat' ? ' class="is-best"' : '' ?>><?= e($t['label']) ?></th><?php endforeach; ?></tr>
        </thead>
        <tbody>
          <tr><th scope="row">Pour qui</th><?php foreach ($tiers as $t): ?><td><?= e($t['for']) ?></td><?php endforeach; ?></tr>
          <tr><th scope="row">Heure de main-d'œuvre — plomberie, électricité, petits travaux</th><?php foreach ($tiers as $t): ?><td class="table__price"><?= (int) $t['hour'] ?> € HT</td><?php endforeach; ?></tr>
          <tr><th scope="row">Heure de main-d'œuvre — recherche de fuite, chauffage, climatisation</th><?php foreach ($tiers as $t): ?><td class="table__price"><?= (int) $t['hour_tech'] ?> € HT</td><?php endforeach; ?></tr>
          <tr><th scope="row">Déplacement HT, zones 1 / 2 / 3</th><?php foreach ($tiers as $t): ?><td><?= e($travel($t)) ?></td><?php endforeach; ?></tr>
          <tr><th scope="row"><?= e(cfg('rates.evening_label')) ?></th><?php foreach ($tiers as $t): ?><td>+ <?= (int) $t['evening_pct'] ?> %</td><?php endforeach; ?></tr>
          <tr><th scope="row"><?= e(cfg('rates.night_label')) ?></th><?php foreach ($tiers as $t): ?><td>+ <?= (int) $t['night_pct'] ?> %</td><?php endforeach; ?></tr>
          <tr><th scope="row">Priorité sur les urgences</th><?php foreach ($tiers as $t): ?><td><?= e($t['priority']) ?></td><?php endforeach; ?></tr>
          <tr><th scope="row">Compte rendu photo</th><?php foreach ($tiers as $t): ?><td>Oui</td><?php endforeach; ?></tr>
          <tr><th scope="row">Facturation</th><?php foreach ($tiers as $t): ?><td><?= e($t['billing']) ?></td><?php endforeach; ?></tr>
        </tbody>
      </table>
    </div>
    <p class="note">Main-d'œuvre décomptée par quart d'heure. Pièces et fournitures en sus, sur justificatif. Zones : <?php $z = []; foreach ($zones as $n => $zone) { $z[] = '<strong>' . (int) $n . '</strong> ' . e($zone['cities']); } echo implode(' · ', $z); ?>.</p>
    <?php if ($exempt): ?>
    <p class="note"><strong><?= e(cfg('vat_mention')) ?>.</strong> Aucune TVA ne s'ajoute aux montants de cette page. Pour une copropriété ou un bailleur particulier, qui ne récupèrent pas la TVA, la comparaison avec un devis concurrent doit donc se faire sur son montant TTC.</p>
    <?php else: ?>
    <p class="note">Prix hors taxes ; la TVA s'ajoute au taux applicable aux travaux (10 % dans les logements achevés depuis plus de deux ans, 20 % dans les autres cas).</p>
    <?php endif; ?>
  </div>
</section>

<section class="section section--alt" aria-labelledby="sub-title">
  <div class="container">
    <div class="split">
      <div>
        <h2 id="sub-title">Abonnement du contrat d'astreinte</h2>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Patrimoine</th><th>Abonnement</th></tr></thead>
            <tbody>
              <?php foreach ($pro['subscription'] as $s): ?>
              <tr><td><strong><?= e($s['label']) ?></strong></td><td><span class="table__price"><?= e($s['price']) ?></span><br><small class="muted"><?= e($s['note']) ?></small></td></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p class="note">L'abonnement couvre le numéro prioritaire <?= e(cfg('availability')) ?>, la priorité sur toute autre demande, les taux horaires et majorations réduits, le déplacement en zone 1 et une synthèse périodique. Les interventions sont facturées au temps passé. <a href="/professionnels/contrat-astreinte-multitechnique">Détail du contrat d'astreinte</a>.</p>
      </div>
      <div>
        <h2>Forfaits professionnels</h2>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Prestation</th><th>Prix</th></tr></thead>
            <tbody>
              <?php foreach ($pro['packages'] as $p): ?>
              <tr><td><strong><?= e($p['label']) ?></strong><br><small class="muted"><?= e($p['note']) ?></small></td><td class="table__price"><?= e($p['price']) ?></td></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container container--narrow prose">
    <h2>Deux exemples chiffrés</h2>
    <p><strong>Fuite sur une nourrice en parties communes, un jeudi à 10 h, immeuble à Montpellier, compte pro.</strong> Déplacement <?= (int) $tiers['compte']['travel'][0] ?> € + 1 h 30 de main-d'œuvre à <?= (int) $tiers['compte']['hour'] ?> € = <strong><?= (int) $tiers['compte']['travel'][0] + (int) round(1.5 * $tiers['compte']['hour']) ?> € HT</strong>, plus les pièces. Compte rendu photo envoyé au gestionnaire.</p>
    <p><strong>La même intervention un samedi à 20 h, immeuble sous contrat d'astreinte.</strong> Déplacement inclus + 1 h 30 à <?= (int) $tiers['contrat']['hour'] ?> € majorée de <?= (int) $tiers['contrat']['evening_pct'] ?> % = <strong><?= (int) round(1.5 * $tiers['contrat']['hour'] * (1 + $tiers['contrat']['evening_pct'] / 100)) ?> € HT</strong>, plus les pièces. Sans contrat, la même intervention reviendrait à <?= (int) round(($tiers['demande']['travel'][0] + 1.5 * $tiers['demande']['hour']) * (1 + $tiers['demande']['evening_pct'] / 100)) ?> € HT.</p>
    <h2>Ce qui est toujours compris</h2>
    <ul>
      <li>La prise de rendez-vous avec l'occupant, le gardien ou le conseil syndical.</li>
      <li>Le compte rendu d'intervention avec photos avant/après.</li>
      <li>Un devis avant tous travaux dépassant le plafond d'engagement que vous avez fixé.</li>
      <li>Nos attestations d'assurance décennale et de responsabilité civile professionnelle.</li>
    </ul>
    <p>Les particuliers trouveront leurs prix, exprimés toutes taxes comprises, sur la page <a href="/tarifs">tarifs</a>.</p>
  </div>
</section>

<section class="section section--alt">
  <div class="container container--narrow">
    <?= view('partials/lead-form', ['meta' => $meta, 'formType' => 'syndic', 'formService' => 'contrat', 'formTitle' => "Ouvrir un compte professionnel", 'formIntro' => "Gratuit et sans engagement de volume. Nous vous rappelons pour un premier échange."]) ?>
  </div>
</section>
