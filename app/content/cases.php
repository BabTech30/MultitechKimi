<?php
/**
 * Réalisations : des chantiers RÉELS, avec photos.
 *
 * Tant que cette liste est vide, la page « Réalisations » n'existe pas et rien ne s'affiche.
 * Dès qu'une entrée est ajoutée : la page /realisations apparaît, avec son lien dans le pied
 * de page, sa ligne dans le sitemap et un bloc sur la page d'accueil.
 *
 * Les photos se déposent dans assets/img/chantiers/.
 *
 * Modèle à recopier entre les crochets de « return [ … ]; » :
 *
 *   'fuite-colonne-port-marianne' => [
 *       'title'    => "Fuite en pied de colonne dans une résidence de 40 lots",
 *       'city'     => "Montpellier – Port Marianne",
 *       'date'     => '2026-11',                    // année-mois
 *       'client'   => "Syndic de copropriété",      // sans nom, sauf accord écrit du client
 *       'service'  => 'fuite',                      // plomberie, fuite, debouchage, chauffage, climatisation, electricite, travaux
 *       'problem'  => "Ce qui se passait, en deux phrases.",
 *       'solution' => "Ce que nous avons fait, en deux ou trois phrases.",
 *       'result'   => "Le résultat pour le client : délai, coupure évitée, dossier d'assurance…",
 *       'photos'   => [
 *           ['file' => 'colonne-port-marianne-avant.jpg', 'label' => 'Avant', 'alt' => "Pied de colonne corrodé avant réparation"],
 *           ['file' => 'colonne-port-marianne-apres.jpg', 'label' => 'Après', 'alt' => "Pied de colonne remplacé"],
 *       ],
 *   ],
 */
return [
];
