<?php $a = cfg('address'); ?>
<section class="page-hero page-hero--slim">
  <div class="container">
    <p class="eyebrow">À propos</p>
    <h1><?= e(cfg('brand')) ?> : un artisan multitechnique, basé à Lattes</h1>
    <p class="lead">Derrière <?= e(cfg('brand')) ?>, il y a <?= e(cfg('owner')) ?>. Un seul interlocuteur pour l'eau, le chauffage, la climatisation et l'électricité : celui qui décroche est celui qui se déplace.</p>
  </div>
</section>

<section class="section">
  <div class="container layout-aside">
    <article class="prose">
      <h2>Pourquoi « multitechnique » ?</h2>
      <p>Parce que les pannes ne se rangent pas par corps de métier. Une fuite abîme un plafond et fait sauter un disjoncteur ; une climatisation mal évacuée provoque un dégât des eaux. Plutôt que de renvoyer le client vers trois entreprises, <?= e(cfg('owner_first')) ?> a fait le choix de maîtriser l'ensemble de la chaîne : trouver la cause, réparer, remettre en état.</p>
      <h2>Notre façon de travailler</h2>
      <ul>
        <li><strong>Expliquer avant d'intervenir.</strong> Vous savez ce qui est en panne, pourquoi, et combien coûtera la réparation avant qu'elle ne commence.</li>
        <li><strong>Afficher les prix.</strong> Le forfait dépannage et les prestations courantes sont publiés sur la page <a href="/tarifs">tarifs</a>.</li>
        <li><strong>Rendre compte.</strong> Photos avant/après et compte rendu écrit : indispensable pour un gestionnaire, rassurant pour un particulier.</li>
        <li><strong>Dire non quand il le faut.</strong> Si un chantier dépasse notre périmètre, nous le disons et nous vous orientons.</li>
      </ul>
      <h2>Au service des professionnels de l'immobilier</h2>
      <p>Une part importante de notre activité est consacrée aux syndics de copropriété, aux bailleurs et aux agences immobilières de Montpellier et du littoral : astreinte, interventions en logement occupé, entretiens réglementaires, remise en état entre deux locataires. Tout est détaillé dans l'<a href="/professionnels">espace professionnels</a>.</p>
      <h2>Informations légales</h2>
      <p>
        <?= e(cfg('brand')) ?><?= cfg('legal_form') ? ' — ' . e(cfg('legal_form')) : '' ?><br>
        <?= e($a['street']) ?>, <?= e($a['postcode'] . ' ' . $a['city']) ?><br>
        <?php if (cfg('siret')): ?>SIRET : <?= e(cfg('siret')) ?><br><?php endif; ?>
        Téléphone : <a href="<?= e(tel_href()) ?>"><?= e(cfg('phone_display')) ?></a>
      </p>
    </article>
    <aside class="sidebar">
      <div class="panel panel--sticky">
        <p class="panel__title">Qualifications et assurances</p>
        <ul class="checklist checklist--muted">
          <?php foreach (cfg('certifications') as $c): ?><li><?= icon('shield', 'ico ico--sm') ?> <span><strong><?= e($c['label']) ?></strong><br><small><?= e($c['detail']) ?></small></span></li><?php endforeach; ?>
        </ul>
        <hr>
        <a class="btn btn--call btn--block" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> <?= e(cfg('phone_display')) ?></a>
        <a class="btn btn--primary btn--block" href="/contact">Demander un devis</a>
      </div>
    </aside>
  </div>
</section>
<?= view('partials/cta') ?>
