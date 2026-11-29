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
- <?= $p['label'] ?> : <?= (int) $p['price'] === 0 ? 'gratuit' : (!empty($p['from']) ? 'à partir de ' : '') . (!empty($p['plus']) ? '+ ' : '') . $p['price'] . ' €' ?> — <?= $p['note'] . "\n" ?>
<?php endforeach; ?>

- Main-d'œuvre : <?= (int) cfg('rates.quarter') ?> € TTC par quart d'heure (<?= 4 * (int) cfg('rates.quarter') ?> € l'heure), après le diagnostic.
- Majorations : +<?= (int) cfg('rates.evening_pct') ?> % le soir (18 h – 22 h) et le samedi ; +<?= (int) cfg('rates.night_pct') ?> % la nuit, le dimanche et les jours fériés.
<?php foreach (cfg('zones') as $zone): ?>
- <?= $zone['label'] ?> (<?= $zone['cities'] ?>) : forfait dépannage <?= (int) cfg('prices.depannage.price') + (int) $zone['fee'] ?> € TTC.
<?php endforeach; ?>
- Délai habituel pour une urgence : <?= cfg('urgent_delay') ?>, en priorité pour les clients professionnels en compte.
<?php if (cfg('vat_exempt')): ?>
- <?= cfg('vat_mention') ?>.
<?php endif; ?>

## Tarifs professionnels (HT) — syndics, bailleurs, agences
<?php foreach (cfg('pro.tiers') as $t): ?>
- <?= $t['label'] ?> : <?= $t['hour'] ?> € HT l'heure (plomberie, électricité), <?= $t['hour_tech'] ?> € HT l'heure (recherche de fuite, chauffage, climatisation).
<?php endforeach; ?>
<?php foreach (cfg('pro.subscription') as $s): ?>
- Abonnement d'astreinte, <?= mb_strtolower($s['label']) ?> : <?= $s['price'] ?> (<?= $s['note'] ?>).
<?php endforeach; ?>
- Détail : <?= url('/professionnels/tarifs-professionnels') . "\n" ?>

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
