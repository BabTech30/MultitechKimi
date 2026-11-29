<?php
/**
 * Configuration de l'entreprise — SOURCE UNIQUE DE VÉRITÉ.
 *
 * Tout ce qui s'affiche sur le site (téléphone, adresse, tarifs, zones)
 * vient de ce fichier : on modifie ici, toutes les pages suivent.
 *
 * Les réglages propres au serveur (mot de passe MySQL, etc.) vont dans
 * app/config.local.php, qui n'est jamais envoyé sur GitHub.
 */
return [
    // --- Identité -----------------------------------------------------------
    'brand'        => 'Multitech34',
    'baseline'     => 'Dépannage multitechnique',
    'owner'        => 'Bastien Ferrer',
    'owner_first'  => 'Bastien',
    'founded_year' => null,          // ex. 2015 — laissez null tant que non confirmé
    'siret'        => '',            // À RENSEIGNER (obligation légale, mentions légales)
    'vat'          => '',            // N° TVA intracommunautaire, si assujetti
    'legal_form'   => '',            // ex. « Entreprise individuelle », « SASU »…
    'insurer'      => '',            // Assureur décennale + n° de police (obligation légale)
    'host_name'    => 'Hostinger International Ltd., 61 Lordou Vironos Street, 6023 Larnaca, Chypre',

    // --- Coordonnées (identiques PARTOUT : site, fiche Google, annuaires) ---
    'phone_display' => '06 49 95 52 98',
    'phone_e164'    => '+33649955298',
    'email'         => 'babferrer@icloud.com',
    // WhatsApp : même numéro que le téléphone. Laissez '' pour retirer les boutons WhatsApp du site.
    'whatsapp_e164' => '+33649955298',
    'address'       => [
        'street'   => '18 plan de New York',
        'postcode' => '34970',
        'city'     => 'Lattes',
        'region'   => 'Occitanie',
        'country'  => 'FR',
    ],
    'geo' => ['lat' => 43.5667, 'lng' => 3.9000],

    // Adresse du site. Laissez vide : elle est détectée automatiquement.
    // À fixer (ex. 'https://www.multitech34.fr') une fois le domaine choisi.
    'site_url' => '',

    // Liens externes — à compléter quand ils existent (fiche Google, etc.)
    'google_business_url' => '',
    'google_review_url'   => '',
    'social'              => [],     // ex. ['https://www.facebook.com/…', 'https://www.linkedin.com/…']

    // --- Avis clients : UNIQUEMENT des avis réels, recopiés tels quels ---------
    // Tant que la liste est vide, aucun bloc « avis » ne s'affiche sur le site.
    // Exemple d'entrée :
    //   ['author' => 'Claire M.', 'role' => 'Gestionnaire de copropriété, Montpellier',
    //    'text' => 'Texte exact de l\'avis…', 'date' => '2026-12', 'source' => 'Google'],
    'reviews' => [],
    // Note moyenne et nombre d'avis de la fiche Google, ex. ['value' => 4.9, 'count' => 23]. null = non affiché.
    'rating'  => null,

    // --- Preuves de confiance (uniquement ce qui est réel et vérifiable) ----
    'certifications' => [
        ['label' => 'RGE QualiPAC',            'detail' => 'Qualification pour l\'installation de pompes à chaleur'],
        ['label' => 'Attestation de capacité fluides', 'detail' => 'Manipulation des fluides frigorigènes (climatisation, PAC)'],
        ['label' => 'Assurance décennale',     'detail' => 'Travaux couverts 10 ans, attestation fournie sur demande'],
        ['label' => 'Responsabilité civile pro', 'detail' => 'Interventions couvertes en parties privatives et communes'],
    ],

    // --- Disponibilité et délais (indicatifs) --------------------------------
    'availability' => '24h/24 et 7j/7',
    'delays'       => ['Lattes' => '30 min', 'Montpellier' => '45 min'],

    // --- Tarifs publics (TTC) ------------------------------------------------
    'prices_year' => 2026,
    'prices' => [
        'depannage'      => ['label' => 'Forfait dépannage / recherche de panne', 'price' => 89,  'from' => false, 'note' => 'Déplacement inclus sur la zone d\'intervention'],
        'fuite'          => ['label' => 'Recherche de fuite non destructive',      'price' => 149, 'from' => false, 'note' => 'Caméra thermique / acoustique, rapport pour l\'assurance'],
        'entretien'      => ['label' => 'Entretien chaudière gaz ou climatisation', 'price' => 119, 'from' => true,  'note' => 'Attestation d\'entretien remise'],
        'hygiene'        => ['label' => 'Forfait Hygiène+ (désinfection climatisation)', 'price' => 139, 'from' => false, 'note' => 'Nettoyage et désinfection des unités'],
        'chauffe_eau'    => ['label' => 'Remplacement de chauffe-eau (main-d\'œuvre)', 'price' => 350, 'from' => false, 'note' => 'Dépose, pose, raccordement et essais — hors matériel'],
        'devis'          => ['label' => 'Devis de travaux (remplacement, installation)', 'price' => 0, 'from' => false, 'note' => 'Gratuit et sans engagement'],
    ],

    // --- Notifications -------------------------------------------------------
    // Adresse qui reçoit les demandes de devis (par défaut : l'e-mail ci-dessus).
    'notify_email' => '',

    // --- Suivi Google : mots-clés prioritaires (affichés dans le tableau de bord)
    'target_keywords' => [
        'dépannage plomberie montpellier',
        'plombier urgence montpellier',
        'dépannage multitechnique montpellier',
        'maintenance multitechnique montpellier',
        'plombier syndic copropriété montpellier',
        'recherche de fuite montpellier',
        'débouchage canalisation montpellier',
        'dépannage chauffage montpellier',
        'dépannage climatisation montpellier',
        'dépannage électricité montpellier',
        'plombier lattes',
        'contrat astreinte copropriété montpellier',
    ],

    // --- Base de données -----------------------------------------------------
    // Par défaut : SQLite (aucun réglage à faire). Pour MySQL, voir config.local.example.php
    'db' => [
        'driver' => 'sqlite',
        'path'   => __DIR__ . '/../storage/multitech34.sqlite',
    ],
];
