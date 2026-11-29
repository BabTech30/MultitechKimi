<?php
$services = content('services');
$pros = content('pros');
$cities = content('cities');
$guides = content('guides');
?>
<section class="hero">
  <div class="container hero__grid">
    <div>
      <p class="eyebrow">Montpellier · Lattes · littoral — <?= e(cfg('availability')) ?></p>
      <h1>Dépannage et maintenance multitechnique à Montpellier</h1>
      <p class="lead">Plomberie, chauffage, climatisation, électricité, remise en état après sinistre et petits dépannages : <strong>un seul interlocuteur</strong> pour vos immeubles et vos logements, de jour comme de nuit. Au service des syndics, bailleurs, agences immobilières et particuliers.</p>
      <p class="actions">
        <a class="btn btn--call btn--lg" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> <?= e(cfg('phone_display')) ?></a>
        <a class="btn btn--light btn--lg" href="#demande">Demander une intervention</a>
      </p>
      <?php if (wa_enabled()): ?><p class="wa-line"><a href="<?= e(wa_href()) ?>" target="_blank" rel="noopener"><?= icon('chat') ?> Envoyez une photo de la panne par WhatsApp</a> — nous vous répondons avec un premier avis.</p><?php endif; ?>
      <ul class="chips">
        <li><?= icon('check', 'ico ico--sm') ?> Forfait dépannage <?= (int) cfg('prices.depannage.price') ?> € TTC, déplacement inclus</li>
        <li><?= icon('check', 'ico ico--sm') ?> Urgences sous <?= e(cfg('urgent_delay')) ?></li>
        <li><?= icon('check', 'ico ico--sm') ?> RGE QualiPAC</li>
        <li><?= icon('check', 'ico ico--sm') ?> Attestation fluides</li>
        <li><?= icon('check', 'ico ico--sm') ?> Assurance décennale</li>
      </ul>
    </div>
    <div class="hero__doors">
      <a class="door door--pro" href="/professionnels">
        <?= icon('building', 'ico ico--lg') ?>
        <span><strong>Professionnels de l'immobilier</strong>Syndics, bailleurs, agences : astreinte, compte rendu photo, facturation dédiée.</span>
        <?= icon('arrow') ?>
      </a>
      <a class="door" href="#services">
        <?= icon('home', 'ico ico--lg') ?>
        <span><strong>Particuliers</strong>Une panne à la maison ? Dépannage rapide, prix annoncé avant intervention.</span>
        <?= icon('arrow') ?>
      </a>
    </div>
  </div>
</section>

<section class="section" id="services" aria-labelledby="services-title">
  <div class="container">
    <p class="eyebrow">Sept métiers, un seul numéro</p>
    <h2 id="services-title">Quelle panne devons-nous résoudre ?</h2>
    <div class="grid grid--4 cards">
      <?php foreach ($services as $key => $s): ?>
      <a class="card" href="<?= e(service_path($key)) ?>">
        <span class="card__icon"><?= icon($s['icon']) ?></span>
        <h3><?= e($s['nav']) ?></h3>
        <p><?= e($s['card']) ?></p>
        <span class="card__more">En savoir plus <?= icon('arrow', 'ico ico--sm') ?></span>
      </a>
      <?php endforeach; ?>
      <a class="card card--accent" href="<?= e(tel_href()) ?>">
        <span class="card__icon"><?= icon('phone') ?></span>
        <h3>Vous ne savez pas d'où vient la panne ?</h3>
        <p>C'est justement l'intérêt du multitechnique : appelez, nous trouvons la cause, quel que soit le corps de métier.</p>
        <span class="card__more"><?= e(cfg('phone_display')) ?></span>
      </a>
    </div>
  </div>
</section>

<section class="section section--alt" aria-labelledby="pros-title">
  <div class="container">
    <div class="split">
      <div>
        <p class="eyebrow">Syndics · bailleurs · agences immobilières</p>
        <h2 id="pros-title">Le prestataire technique qui vous rend des comptes</h2>
        <p class="lead">Vous gérez des immeubles et des logements ; vous n'avez pas le temps de courir après quatre artisans. Nous prenons la demande, nous organisons l'accès avec l'occupant, nous réparons et nous vous envoyons la preuve.</p>
        <p class="actions">
          <a class="btn btn--primary btn--lg" href="/professionnels">Découvrir l'offre professionnels</a>
          <a class="btn btn--ghost btn--lg" href="/contact?profil=pro">Ouvrir un compte pro</a>
        </p>
      </div>
      <ul class="features">
        <li><?= icon('clock') ?><div><h3>Astreinte 24h/24 et 7j/7</h3><p>Un numéro prioritaire pour vos gestionnaires, soirs, week-ends et jours fériés compris.</p></div></li>
        <li><?= icon('camera') ?><div><h3>Compte rendu photo</h3><p>Avant/après, cause, suites à prévoir : un document à transférer tel quel au propriétaire ou à l'assureur.</p></div></li>
        <li><?= icon('euro') ?><div><h3>Tarifs et facturation pros</h3><p><a href="/professionnels/tarifs-professionnels">Grille publique</a> : taux horaire dès <?= (int) cfg('pro.tiers.contrat.hour') ?> € HT, facturation regroupée par immeuble ou par lot.</p></div></li>
        <li><?= icon('wrench') ?><div><h3>Entretien et remise en état</h3><p>Entretiens obligatoires avec attestations, curage préventif, logements remis en état entre deux locataires.</p></div></li>
      </ul>
    </div>
    <div class="grid grid--3 cards cards--compact">
      <?php foreach ($pros as $key => $p): ?>
      <a class="card" href="<?= e(pro_path($key)) ?>">
        <span class="card__icon"><?= icon($p['icon']) ?></span>
        <h3><?= e($p['nav']) ?></h3>
        <p><?= e($p['card']) ?></p>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="how-title">
  <div class="container">
    <p class="eyebrow">Simple et sans surprise</p>
    <h2 id="how-title">Comment se passe une intervention ?</h2>
    <?= view('partials/steps') ?>
  </div>
</section>

<section class="section section--alt" aria-labelledby="prices-title">
  <div class="container">
    <p class="eyebrow">Tarifs affichés</p>
    <h2 id="prices-title">Vous connaissez le prix avant notre arrivée</h2>
    <?= view('partials/prices', ['priceKeys' => ['depannage', 'fuite', 'entretien_clim']]) ?>
    <p class="center"><a class="link-more" href="/tarifs">Voir tous les tarifs <?= icon('arrow', 'ico ico--sm') ?></a></p>
  </div>
</section>

<section class="section" aria-labelledby="trust-title">
  <div class="container">
    <div class="split">
      <div>
        <p class="eyebrow">Qualifications et assurances</p>
        <h2 id="trust-title">Des garanties que vous pouvez vérifier</h2>
        <p>Nous n'affichons que ce que nous pouvons prouver. Les attestations d'assurance et de qualification sont transmises sur simple demande, et systématiquement à l'ouverture d'un compte professionnel.</p>
        <p><a class="link-more" href="/a-propos">Qui est derrière <?= e(cfg('brand')) ?> ? <?= icon('arrow', 'ico ico--sm') ?></a></p>
      </div>
      <?= view('partials/trust') ?>
    </div>
  </div>
</section>

<?= view('partials/reviews') ?>
<?= view('partials/cases', ['limit' => 3]) ?>

<section class="section section--alt" aria-labelledby="zones-title">
  <div class="container">
    <p class="eyebrow">Zone d'intervention</p>
    <h2 id="zones-title">Montpellier et ses alentours, jusqu'au littoral</h2>
    <p class="lead">Basés à Lattes, nous intervenons dans tous les quartiers de Montpellier — Écusson, Antigone, Port Marianne, Hôpitaux-Facultés, Croix d'Argent, Mosson, Prés d'Arènes — et dans les communes voisines.</p>
    <ul class="taglist">
      <?php foreach ($cities as $slug => $c): ?>
      <li><a href="<?= e(city_path($slug)) ?>"><?= icon('pin', 'ico ico--sm') ?> <?= e($c['name']) ?> <small><?= e($c['cp']) ?></small></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section" aria-labelledby="guides-title">
  <div class="container">
    <p class="eyebrow">Guides pratiques</p>
    <h2 id="guides-title">Les réponses aux questions qu'on nous pose le plus</h2>
    <div class="grid grid--4 cards cards--compact">
      <?php foreach ($guides as $slug => $g): ?>
      <a class="card" href="/guides/<?= e($slug) ?>">
        <span class="tag"><?= $g['audience'] === 'pros' ? 'Gestionnaires' : 'Particuliers' ?> · <?= e($g['read']) ?></span>
        <h3><?= e($g['h1']) ?></h3>
        <span class="card__more">Lire le guide <?= icon('arrow', 'ico ico--sm') ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= view('partials/faq', ['faq' => $faq]) ?>

<section class="section section--alt">
  <div class="container container--narrow">
    <?= view('partials/lead-form', ['meta' => $meta, 'formTitle' => "Demander une intervention ou un devis", 'formIntro' => "Réponse rapide. Pour une urgence, le téléphone reste le plus efficace."]) ?>
  </div>
</section>
