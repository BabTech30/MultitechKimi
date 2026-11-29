<?php
$a = cfg('address');
$todo = static fn($v) => $v ? e($v) : '<mark>à compléter avant la mise en ligne</mark>';
?>
<section class="section">
  <div class="container container--narrow prose">
    <h1>Mentions légales</h1>

    <h2>Éditeur du site</h2>
    <p>
      <strong><?= e(cfg('brand')) ?></strong><?= cfg('legal_form') ? ' — ' . e(cfg('legal_form')) : '' ?><br>
      <?= e($a['street']) ?>, <?= e($a['postcode'] . ' ' . $a['city']) ?>, France<br>
      SIRET : <?= $todo(cfg('siret')) ?><br>
      <?php if (cfg('vat_exempt')): ?><?= e(cfg('vat_mention')) ?><br><?php elseif (cfg('vat')): ?>TVA intracommunautaire : <?= e(cfg('vat')) ?><br><?php endif; ?>
      Téléphone : <a href="<?= e(tel_href()) ?>"><?= e(cfg('phone_display')) ?></a><br>
      E-mail : <a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a><br>
      Directeur de la publication : <?= e(cfg('owner')) ?>
    </p>

    <h2>Assurances professionnelles</h2>
    <p>Assurance de responsabilité civile décennale et professionnelle : <?= $todo(cfg('insurer')) ?>. Couverture géographique : France métropolitaine. Les attestations sont communiquées sur simple demande.</p>

    <h2>Qualifications</h2>
    <ul>
      <?php foreach (cfg('certifications') as $c): ?><li><strong><?= e($c['label']) ?></strong> — <?= e($c['detail']) ?></li><?php endforeach; ?>
    </ul>

    <h2>Hébergement</h2>
    <p><?= e(cfg('host_name')) ?>.</p>

    <h2>Tarifs et devis</h2>
    <p>Les prix de la page <a href="/tarifs">tarifs</a> sont exprimés en euros toutes taxes comprises et s'entendent pour les particuliers<?= cfg('vat_exempt') ? ' (' . e(cfg('vat_mention')) . ')' : '' ?>. Ceux de la page <a href="/professionnels/tarifs-professionnels">tarifs professionnels</a> sont exprimés hors taxes. Un devis écrit et gratuit est remis avant toute prestation.</p>

    <h2>Médiation de la consommation</h2>
    <p>Conformément au Code de la consommation, tout client particulier peut recourir gratuitement à un médiateur de la consommation en cas de litige non résolu. Coordonnées du médiateur : <mark>à compléter avant la mise en ligne</mark>.</p>

    <h2>Propriété intellectuelle</h2>
    <p>Les textes, la mise en page et les éléments graphiques de ce site sont la propriété de <?= e(cfg('brand')) ?>. Toute reproduction sans autorisation est interdite.</p>

    <h2>Données personnelles</h2>
    <p>Voir la <a href="/politique-de-confidentialite">politique de confidentialité</a>.</p>
  </div>
</section>
