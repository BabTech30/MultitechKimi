<?php $pros = content('pros'); ?>
<section class="page-hero page-hero--pro">
  <div class="container page-hero__grid">
    <div>
      <p class="eyebrow"><?= icon('building', 'ico ico--sm') ?> Espace professionnels de l'immobilier</p>
      <h1>Dépannage et maintenance multitechnique pour syndics, bailleurs et agences à Montpellier</h1>
      <p class="lead">Quatre métiers — plomberie, chauffage, climatisation, électricité —, un seul prestataire et un compte rendu après chaque passage. Vous transmettez la demande ; nous gérons le reste, jour et nuit.</p>
      <p class="actions">
        <a class="btn btn--call btn--lg" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> <?= e(cfg('phone_display')) ?></a>
        <a class="btn btn--light btn--lg" href="#demande">Ouvrir un compte pro</a>
      </p>
    </div>
    <aside class="panel">
      <h2>Ce que vous obtenez</h2>
      <ul class="checklist">
        <li><?= icon('check', 'ico ico--sm') ?> Astreinte <?= e(cfg('availability')) ?></li>
        <li><?= icon('check', 'ico ico--sm') ?> Vos urgences traitées en priorité</li>
        <li><?= icon('check', 'ico ico--sm') ?> Compte rendu avec photos avant/après</li>
        <li><?= icon('check', 'ico ico--sm') ?> <a href="/professionnels/tarifs-professionnels">Grille tarifaire publique</a>, dès <?= (int) cfg('pro.tiers.contrat.hour') ?> € HT de l'heure</li>
        <li><?= icon('check', 'ico ico--sm') ?> Urgences sous <?= e(cfg('urgent_delay')) ?> en règle générale</li>
        <li><?= icon('check', 'ico ico--sm') ?> Facturation regroupée par immeuble ou par lot</li>
        <li><?= icon('check', 'ico ico--sm') ?> Prise de rendez-vous directe avec l'occupant</li>
        <li><?= icon('check', 'ico ico--sm') ?> Entretiens obligatoires avec attestations</li>
      </ul>
    </aside>
  </div>
</section>

<section class="section" aria-labelledby="who-title">
  <div class="container">
    <p class="eyebrow">Une offre par métier de l'immobilier</p>
    <h2 id="who-title">Vous êtes…</h2>
    <div class="grid grid--3 cards">
      <?php foreach ($pros as $key => $p): ?>
      <a class="card" href="<?= e(pro_path($key)) ?>">
        <span class="card__icon"><?= icon($p['icon']) ?></span>
        <h3><?= e($p['nav']) ?></h3>
        <p><?= e($p['card']) ?></p>
        <span class="card__more">Voir l'offre <?= icon('arrow', 'ico ico--sm') ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--alt" aria-labelledby="how-title">
  <div class="container">
    <p class="eyebrow">Organisation</p>
    <h2 id="how-title">De la demande au compte rendu</h2>
    <?= view('partials/steps', ['pro' => true]) ?>
  </div>
</section>

<section class="section">
  <div class="container layout-aside">
    <article class="prose">
      <h2>Pourquoi confier vos immeubles à une entreprise multitechnique ?</h2>
      <p>Dans un immeuble, les pannes ne respectent pas les corps de métier. Une infiltration fait disjoncter l'éclairage des communs ; un chauffe-eau qui fuit abîme le plafond du voisin ; une climatisation mal évacuée déclenche un dégât des eaux. Avec plusieurs artisans, chaque sinistre devient une chaîne d'appels, de rendez-vous et de renvois de responsabilité.</p>
      <p>Une entreprise multitechnique traite la cause et ses conséquences dans la même intervention, sous une seule responsabilité. Pour un gestionnaire, cela signifie moins de coordination, des délais plus courts et un seul compte rendu à lire.</p>
      <h2>Ce qui est écrit, pas seulement promis</h2>
      <p>Les conditions de notre collaboration — niveaux d'urgence et délais associés, périmètre, plafonds d'engagement sans devis, tarifs — sont fixées par écrit, soit dans un simple accord de fonctionnement, soit dans un <a href="/professionnels/contrat-astreinte-multitechnique">contrat d'astreinte et de maintenance</a>. Nos attestations d'assurance décennale et de responsabilité civile professionnelle vous sont remises à l'ouverture du compte.</p>
      <h2>Commencez par une intervention test</h2>
      <p>Le meilleur moyen de juger un prestataire reste de le voir travailler. Confiez-nous une première intervention, lisez le compte rendu, interrogez l'occupant. Si le résultat vous convient, nous formalisons la suite.</p>
    </article>
    <aside class="sidebar">
      <div class="panel panel--sticky">
        <p class="panel__title">Qualifications et assurances</p>
        <ul class="checklist checklist--muted">
          <?php foreach (cfg('certifications') as $c): ?><li><?= icon('shield', 'ico ico--sm') ?> <span><strong><?= e($c['label']) ?></strong><br><small><?= e($c['detail']) ?></small></span></li><?php endforeach; ?>
        </ul>
        <hr>
        <p class="panel__title">À lire</p>
        <ul class="linklist">
          <?php foreach (content('guides') as $slug => $g): if ($g['audience'] !== 'pros') continue; ?>
          <li><a href="/guides/<?= e($slug) ?>"><?= e($g['h1']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</section>

<?= view('partials/reviews') ?>
<?= view('partials/cases', ['limit' => 3]) ?>

<section class="section section--alt">
  <div class="container container--narrow">
    <?= view('partials/lead-form', ['meta' => $meta, 'formType' => 'syndic', 'formService' => 'contrat', 'formTitle' => "Ouvrir un compte professionnel", 'formIntro' => "Présentez-nous votre patrimoine en deux lignes : nous vous rappelons pour un premier échange, sans engagement."]) ?>
  </div>
</section>
