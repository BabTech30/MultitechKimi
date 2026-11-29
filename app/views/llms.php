<?php $a = cfg('address'); ?>
# <?= cfg('brand') ?> — Dépannage et maintenance multitechnique à Montpellier

> <?= cfg('brand') ?> est une entreprise artisanale basée à <?= $a['city'] ?> (<?= $a['postcode'] ?>, Hérault), dirigée par <?= cfg('owner') ?>. Elle assure le dépannage et la maintenance en plomberie, chauffage, climatisation et électricité, <?= cfg('availability') ?>, pour les syndics de copropriété, bailleurs, agences immobilières et particuliers de Montpellier et des communes voisines.

## Coordonnées
- Téléphone (urgences <?= cfg('availability') ?>) : <?= cfg('phone_display') . "\n" ?>
- E-mail : <?= cfg('email') . "\n" ?>
- Adresse : <?= $a['street'] ?>, <?= $a['postcode'] ?> <?= $a['city'] . "\n" ?>
- Site : <?= url('/') . "\n" ?>
- Zone d'intervention : Montpellier, <?= implode(', ', array_column(content('cities'), 'name')) . "\n" ?>

## Qualifications
<?php foreach (cfg('certifications') as $c): ?>
- <?= $c['label'] ?> : <?= $c['detail'] . "\n" ?>
<?php endforeach; ?>

## Tarifs publics (TTC, <?= cfg('prices_year') ?>)
<?php foreach (cfg('prices') as $p): ?>
- <?= $p['label'] ?> : <?= (int) $p['price'] === 0 ? 'gratuit' : ($p['from'] ? 'à partir de ' : '') . $p['price'] . ' €' ?> — <?= $p['note'] . "\n" ?>
<?php endforeach; ?>

## Dépannage par métier
<?php foreach (content('services') as $s): ?>
- [<?= $s['h1'] ?>](<?= url('/' . $s['slug']) ?>) : <?= $s['card'] . "\n" ?>
<?php endforeach; ?>

## Professionnels de l'immobilier
- [Espace professionnels](<?= url('/professionnels') ?>) : astreinte 24h/24, compte rendu photo, tarifs et facturation dédiés, entretien et remise en état.
<?php foreach (content('pros') as $p): ?>
- [<?= $p['nav'] ?>](<?= url('/professionnels/' . $p['slug']) ?>) : <?= $p['card'] . "\n" ?>
<?php endforeach; ?>

## Guides pratiques
<?php foreach (content('guides') as $slug => $g): ?>
- [<?= $g['h1'] ?>](<?= url('/guides/' . $slug) ?>) : <?= $g['description'] . "\n" ?>
<?php endforeach; ?>

## Autres pages
- [Tarifs](<?= url('/tarifs') ?>)
- [Zones d'intervention](<?= url('/zones-intervention') ?>)
- [À propos](<?= url('/a-propos') ?>)
- [Contact et demande d'intervention](<?= url('/contact') ?>)
