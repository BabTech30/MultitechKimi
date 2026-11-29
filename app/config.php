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

    // --- Disponibilité et délais ----------------------------------------------
    'availability' => '24h/24 et 7j/7',
    // Délai habituel pour une urgence (annoncé tel quel sur le site : ne promettez que ce que vous tenez).
    'urgent_delay' => '2 à 4 heures',

    // --- TVA ---------------------------------------------------------------------
    // true = franchise en base (aucune TVA facturée). Passez à false le jour où l'entreprise
    // devient redevable de la TVA : les mentions du site s'adaptent, mais les PRIX sont à revoir.
    'vat_exempt'  => true,
    'vat_mention' => 'TVA non applicable, art. 293 B du CGI',

    // --- Zones de déplacement (depuis Lattes) -------------------------------------
    // fee : supplément particuliers (€) ajouté au forfait dépannage.
    'zones' => [
        1 => ['label' => 'Zone 1', 'cities' => 'Lattes, Montpellier, Pérols, Palavas-les-Flots, Saint-Jean-de-Védas', 'fee' => 0],
        2 => ['label' => 'Zone 2', 'cities' => 'Castelnau-le-Lez, Mauguio, Carnon', 'fee' => 10],
        3 => ['label' => 'Zone 3', 'cities' => 'La Grande-Motte, Le Grau-du-Roi', 'fee' => 25],
    ],

    // --- Main-d'œuvre et majorations (particuliers) --------------------------------
    'rates' => [
        'quarter'       => 19,   // € par quart d'heure entamé, au-delà du diagnostic
        'evening_pct'   => 30,   // soir et samedi
        'evening_label' => 'Soir (18 h – 22 h) et samedi',
        'night_pct'     => 50,   // nuit, dimanche, jours fériés
        'night_label'   => 'Nuit (22 h – 7 h), dimanche et jours fériés',
    ],

    // --- Tarifs publics particuliers (€) -------------------------------------------
    // from : affiche « dès » · plus : affiche « + » (supplément) · group : rubrique de la page tarifs.
    // Dans les textes des pages, {{prix:cle}} est remplacé par le prix : on ne modifie qu'ici.
    'prices_year' => 2026,
    'prices' => [
        'depannage'      => ['group' => 'Dépannage', 'label' => 'Forfait dépannage / recherche de panne', 'price' => 89, 'note' => 'Déplacement en zone 1 et diagnostic jusqu\'à 30 minutes sur place'],
        'devis'          => ['group' => 'Dépannage', 'label' => 'Devis de travaux (remplacement, installation)', 'price' => 0, 'note' => 'Gratuit et sans engagement'],

        'fuite_simple'   => ['group' => 'Recherche de fuite', 'label' => 'Recherche de fuite simple', 'price' => 149, 'note' => 'Contrôle visuel, test au compteur, mise en pression'],
        'fuite'          => ['group' => 'Recherche de fuite', 'label' => 'Recherche de fuite instrumentée', 'price' => 290, 'note' => 'Caméra thermique, écoute acoustique, rapport pour l\'assurance'],

        'debouchage'     => ['group' => 'Débouchage', 'label' => 'Débouchage manuel (WC, évier, douche)', 'price' => 109, 'note' => 'Déplacement en zone 1 inclus'],
        'furet'          => ['group' => 'Débouchage', 'label' => 'Débouchage au furet électrique', 'price' => 159, 'note' => 'Canalisation encombrée plus loin dans le réseau'],
        'haute_pression' => ['group' => 'Débouchage', 'label' => 'Nettoyage haute pression', 'price' => 249, 'note' => 'Décapage de la canalisation sur sa longueur'],
        'camera'         => ['group' => 'Débouchage', 'label' => 'Inspection par caméra', 'price' => 149, 'note' => 'Images remises ; offerte avec un nettoyage haute pression'],

        'chauffe_eau'    => ['group' => 'Eau chaude et chauffage', 'label' => 'Remplacement de chauffe-eau jusqu\'à 200 L (main-d\'œuvre)', 'price' => 350, 'note' => 'Dépose, pose, raccordement et essais — hors appareil'],
        'chauffe_eau_xl' => ['group' => 'Eau chaude et chauffage', 'label' => 'Chauffe-eau horizontal ou 300 L (main-d\'œuvre)', 'price' => 430, 'note' => 'Dépose, pose, raccordement et essais — hors appareil'],
        'groupe_securite' => ['group' => 'Eau chaude et chauffage', 'label' => 'Groupe de sécurité fourni et posé', 'price' => 149, 'note' => 'Pièce et main-d\'œuvre'],
        'entretien_chaudiere' => ['group' => 'Eau chaude et chauffage', 'label' => 'Entretien de chaudière gaz', 'price' => 139, 'note' => 'Attestation d\'entretien remise'],
        'entretien_pac'  => ['group' => 'Eau chaude et chauffage', 'label' => 'Entretien de pompe à chaleur air-eau', 'price' => 189, 'note' => 'Attestation d\'entretien remise'],
        'desembouage'    => ['group' => 'Eau chaude et chauffage', 'label' => 'Désembouage du circuit de chauffage', 'price' => 490, 'from' => true, 'note' => 'Sur devis, selon le nombre de radiateurs'],

        'entretien_clim' => ['group' => 'Climatisation', 'label' => 'Entretien de climatisation, 1 unité intérieure', 'price' => 129, 'note' => 'Attestation d\'entretien remise'],
        'clim_unite'     => ['group' => 'Climatisation', 'label' => 'Unité intérieure supplémentaire', 'price' => 55, 'plus' => true, 'note' => 'Par unité, lors de la même visite'],
        'hygiene'        => ['group' => 'Climatisation', 'label' => 'Forfait Hygiène+ : entretien et désinfection', 'price' => 169, 'note' => 'Nettoyage en profondeur et désinfection, 1 unité'],

        'disjoncteur'    => ['group' => 'Électricité', 'label' => 'Remplacement d\'un disjoncteur, fourni et posé', 'price' => 119, 'from' => true, 'note' => 'Selon le calibre'],
        'differentiel'   => ['group' => 'Électricité', 'label' => 'Remplacement d\'un interrupteur différentiel 30 mA', 'price' => 189, 'from' => true, 'note' => 'Fourni et posé'],
    ],

    // --- Tarifs professionnels de l'immobilier (€ HT) -------------------------------
    'pro' => [
        'tiers' => [
            'demande' => ['label' => 'À la demande', 'for' => 'Premier contact, intervention test', 'hour' => 69, 'hour_tech' => 82, 'travel' => [45, 55, 70], 'evening_pct' => 30, 'night_pct' => 50, 'priority' => 'Selon disponibilité', 'billing' => 'À l\'intervention'],
            'compte'  => ['label' => 'Compte pro', 'for' => 'Agences, bailleurs et syndics réguliers — ouverture gratuite', 'hour' => 65, 'hour_tech' => 78, 'travel' => [40, 50, 65], 'evening_pct' => 30, 'night_pct' => 50, 'priority' => 'Avant les demandes sans compte', 'billing' => 'Mensuelle, regroupée'],
            'contrat' => ['label' => 'Contrat d\'astreinte', 'for' => 'Immeubles et parcs suivis', 'hour' => 60, 'hour_tech' => 72, 'travel' => [0, 15, 30], 'evening_pct' => 15, 'night_pct' => 25, 'priority' => 'Avant toute autre demande', 'billing' => 'Mensuelle, regroupée'],
        ],
        // Abonnement mensuel du contrat d'astreinte
        'subscription' => [
            ['label' => 'Copropriété', 'price' => '2,50 € HT par lot et par mois', 'note' => 'Minimum 45 € HT par immeuble — soit 100 € HT par mois pour 40 lots'],
            ['label' => 'Parc locatif', 'price' => '4 € HT par logement et par mois', 'note' => 'Minimum 60 € HT par mois'],
        ],
        'packages' => [
            ['label' => 'Recherche de fuite en copropriété, rapport inclus', 'price' => '260 € HT', 'note' => 'Premier lot ; 60 € HT par lot supplémentaire visité'],
            ['label' => 'Contrôle technique avant relocation — studio, T2', 'price' => '129 € HT', 'note' => 'Eau chaude, évacuations, joints, VMC, prises, radiateurs ; compte rendu photo'],
            ['label' => 'Contrôle technique avant relocation — T3, T4', 'price' => '169 € HT', 'note' => 'Les réparations sont ensuite facturées au tarif du compte'],
            ['label' => 'Entretien de chaudière ou de climatisation, par appareil', 'price' => '109 € HT', 'note' => 'À partir de 5 logements groupés ; 45 € HT par unité de climatisation supplémentaire'],
            ['label' => 'Curage préventif de colonnes, remise en état de logement', 'price' => 'Sur devis', 'note' => 'Devis gratuit, détaillé poste par poste'],
        ],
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
