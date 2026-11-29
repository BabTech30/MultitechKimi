<?php
/**
 * Espace professionnels de l'immobilier. Une entrée = une page sous /professionnels/…
 *
 * NB : aucun délai garanti chiffré n'est annoncé ici. Dès que vos engagements
 * sont arrêtés (ex. « urgence : sur site en 2 h »), ajoutez-les dans 'offers'.
 */
return [

    // ---------------------------------------------------------------------- SYNDICS
    'syndic' => [
        'slug'  => 'syndic-copropriete',
        'nav'   => 'Syndics de copropriété',
        'icon'  => 'building',
        'card'  => "Parties communes, colonnes, fuites entre lots : un intervenant unique et un compte rendu photo à chaque passage.",
        'title' => "Plombier pour syndic de copropriété à Montpellier | Multitech34",
        'description' => "Dépannage et maintenance pour syndics de copropriété à Montpellier : astreinte 24h/24, recherche de fuite, compte rendu photo, facturation par immeuble.",
        'h1'    => "Dépannage et maintenance pour syndics de copropriété à Montpellier",
        'lead'  => "Une fuite en parties communes un vendredi soir, une colonne engorgée, un dégât des eaux entre deux lots : vous transmettez la demande, nous gérons l'accès, l'intervention et le compte rendu. Un seul prestataire pour la plomberie, le chauffage, la climatisation et l'électricité de vos immeubles.",
        'audience' => 'Syndics de copropriété',
        'pains' => [
            ['t' => "Des prestataires injoignables le soir et le week-end", 'd' => "Notre astreinte répond 24h/24 et 7j/7, y compris pour une simple mise en sécurité en attendant la réparation."],
            ['t' => "Des interventions sans retour d'information", 'd' => "Chaque passage donne lieu à un compte rendu avec photos avant/après, envoyé au gestionnaire."],
            ['t' => "Un artisan différent pour chaque corps de métier", 'd' => "Eau, chauffage, climatisation, électricité, finitions : un seul numéro, un seul responsable."],
            ['t' => "Des dossiers de sinistre qui s'enlisent", 'd' => "Rapport de recherche de fuite et devis détaillé par poste, prêts à transmettre à l'assureur de l'immeuble."],
        ],
        'offers' => [
            ['icon' => 'clock',  't' => "Astreinte 24h/24 et 7j/7", 'd' => "Un numéro prioritaire pour vos gestionnaires et, si vous le souhaitez, pour le conseil syndical ou le gardien. Les urgences de nos clients en compte passent avant toute autre demande."],
            ['icon' => 'camera', 't' => "Compte rendu photo systématique", 'd' => "Constat, cause, travaux réalisés, suites à prévoir : un document clair à verser au dossier de l'immeuble."],
            ['icon' => 'euro',   't' => "Tarifs et facturation dédiés", 'd' => "Grille tarifaire convenue à l'avance, bons de commande, facturation regroupée par immeuble."],
            ['icon' => 'wrench', 't' => "Entretien programmé", 'd' => "Curage préventif des colonnes, vérification des réseaux et équipements communs, selon un calendrier fixé avec vous."],
        ],
        'sections' => [
            [
                'h2' => "Ce que nous prenons en charge dans vos immeubles",
                'html' => <<<'HTML'
<ul>
<li><strong>Parties communes</strong> : colonnes d'eau et d'évacuation, nourrices, vannes d'arrêt, robinets de puisage, locaux techniques, éclairage et minuteries.</li>
<li><strong>Sinistres entre lots</strong> : <a href="/recherche-de-fuite-montpellier">recherche de fuite non destructive</a>, détermination de l'origine (privative ou commune), réparation, rapport.</li>
<li><strong>Engorgements</strong> : <a href="/debouchage-canalisation-montpellier">débouchage</a> en urgence des collecteurs et pieds de colonne, inspection caméra, curage préventif.</li>
<li><strong>Remise en état</strong> : <a href="/travaux-apres-degat-des-eaux-montpellier">travaux après dégât des eaux</a> dans les halls, cages d'escalier, parkings et locaux communs.</li>
</ul>
HTML,
            ],
            [
                'h2' => "Des documents utiles en assemblée générale",
                'html' => <<<'HTML'
<p>Pour les travaux qui doivent être votés, nous remettons un <strong>devis détaillé et illustré</strong> : constat photo, cause, solution proposée, variantes éventuelles, durée des travaux et incidence pour les occupants (coupures d'eau, accès). Les copropriétaires comprennent ce qu'ils votent, et vous n'avez pas à reformuler un devis technique.</p>
<p>Nos attestations d'assurance décennale et de responsabilité civile professionnelle sont fournies à l'ouverture du compte et à chaque renouvellement.</p>
HTML,
            ],
            [
                'h2' => "Comment démarrer",
                'html' => <<<'HTML'
<p>Un échange de vingt minutes suffit pour ouvrir un compte : liste des immeubles, contacts, consignes d'accès, circuit de validation des devis. Vous pouvez ensuite nous confier une première intervention ponctuelle pour juger sur pièces, puis formaliser un <a href="/professionnels/contrat-astreinte-multitechnique">contrat d'astreinte et de maintenance</a> si la collaboration vous convient.</p>
HTML,
            ],
        ],
        'faq' => [
            ['q' => "Intervenez-vous sans contrat, à la demande ?", 'a' => "Oui. Vous pouvez nous solliciter ponctuellement, sur bon de commande. Le contrat d'astreinte apporte en plus un numéro prioritaire, des conditions tarifaires fixées et un entretien programmé."],
            ['q' => "Qui prend rendez-vous avec les occupants ?", 'a' => "Nous. Vous nous transmettez les coordonnées, nous organisons l'accès et nous vous informons si un occupant reste injoignable."],
            ['q' => "Sous quel délai recevons-nous le compte rendu ?", 'a' => "Le compte rendu avec photos est adressé au gestionnaire après l'intervention, en règle générale le jour même ou le lendemain."],
            ['q' => "Sur quel secteur intervenez-vous ?", 'a' => "Montpellier, Lattes, Pérols, Castelnau-le-Lez, Mauguio-Carnon, Saint-Jean-de-Védas, Palavas-les-Flots, La Grande-Motte et Le Grau-du-Roi. Pour un immeuble situé un peu plus loin, consultez-nous."],
        ],
    ],

    // --------------------------------------------------------------------- BAILLEURS
    'bailleur' => [
        'slug'  => 'bailleurs-gestion-locative',
        'nav'   => 'Bailleurs & gestion locative',
        'icon'  => 'key',
        'card'  => "Pannes chez vos locataires, entretiens obligatoires, attestations : votre parc suivi par un seul prestataire.",
        'title' => "Dépannage pour bailleurs et gestion locative à Montpellier",
        'description' => "Bailleurs et gestionnaires locatifs à Montpellier : dépannage chez vos locataires, entretien chaudière et clim avec attestations, remise en état.",
        'h1'    => "Dépannage et entretien pour bailleurs et gestionnaires locatifs",
        'lead'  => "Vos locataires vous appellent pour une fuite, une panne d'eau chaude ou un disjoncteur qui saute. Nous prenons le relais : rendez-vous direct avec l'occupant, réparation, compte rendu photo et facture au bon destinataire. Que vous gériez trois logements ou trois cents.",
        'audience' => 'Bailleurs professionnels et gestionnaires locatifs',
        'pains' => [
            ['t' => "Des locataires qui relancent, des propriétaires qui s'impatientent", 'd' => "Nous appelons l'occupant dès réception de la demande et nous vous tenons informé à chaque étape."],
            ['t' => "Savoir qui doit payer", 'd' => "Le compte rendu précise la cause : usure, défaut d'entretien, vétusté de l'installation. Vous pouvez imputer la dépense sans débat."],
            ['t' => "Des entretiens obligatoires à suivre lot par lot", 'd' => "Nous planifions les visites annuelles et nous vous envoyons les attestations, classées par logement."],
            ['t' => "Des logements vacants trop longtemps", 'd' => "Remise en état technique entre deux locataires, chiffrée vite et réalisée d'un seul tenant."],
        ],
        'offers' => [
            ['icon' => 'phone',    't' => "Numéro direct pour vos locataires", 'd' => "Les urgences sont traitées 24h/24, selon les consignes de validation que vous avez fixées, et en priorité pour nos clients en compte."],
            ['icon' => 'calendar', 't' => "Entretiens planifiés", 'd' => "Chaudières, pompes à chaleur, climatisations, chauffe-eau : calendrier annuel et attestations à jour."],
            ['icon' => 'camera',   't' => "Compte rendu photo", 'd' => "Avant/après, cause de la panne, recommandations : un justificatif pour le propriétaire comme pour le locataire."],
            ['icon' => 'file',     't' => "Facturation adaptée", 'd' => "Facture au nom du propriétaire, du locataire ou du gestionnaire selon l'imputation, et relevé mensuel sur demande."],
        ],
        'sections' => [
            [
                'h2' => "Pannes en logement occupé : notre façon de faire",
                'html' => <<<'HTML'
<p>Vous nous transmettez la demande par téléphone, par e-mail ou via le <a href="/contact">formulaire d'intervention</a>. Nous contactons le locataire, nous qualifions la panne au téléphone — ce qui évite des déplacements inutiles — et nous convenons d'un créneau. Sur place, nous respectons le logement et ses occupants : protection des sols, explications claires, nettoyage en fin d'intervention.</p>
<p>Si la réparation dépasse le plafond que vous avez fixé, nous mettons en sécurité et nous vous adressons un devis avant d'aller plus loin.</p>
HTML,
            ],
            [
                'h2' => "Entretien obligatoire : chaudières, pompes à chaleur, climatisations",
                'html' => <<<'HTML'
<p>L'entretien annuel des chaudières et l'entretien biennal des pompes à chaleur et climatisations de 4 à 70 kW sont des obligations réglementaires. Nous réalisons les visites — <strong>109 € HT par appareil</strong> à partir de cinq logements groupés — et nous remettons l'attestation correspondante. Pour un parc, nous regroupons les visites par résidence afin de limiter les déplacements. Notre guide <a href="/guides/entretien-chaudiere-climatisation-obligations">obligations d'entretien : qui fait quoi, qui paie ?</a> résume la répartition entre bailleur et locataire.</p>
HTML,
            ],
            [
                'h2' => "Entre deux locataires",
                'html' => <<<'HTML'
<p>Robinetterie fatiguée, joints noircis, chauffe-eau entartré, prises abîmées, climatisation à désinfecter : nous réalisons la <a href="/professionnels/remise-en-etat-logement">remise en état technique du logement</a> avant le prochain état des lieux, en une seule intervention coordonnée.</p>
HTML,
            ],
        ],
        'faq' => [
            ['q' => "Pouvez-vous facturer directement le locataire quand la réparation lui incombe ?", 'a' => "Oui. Sur votre instruction, la facture est établie au nom du locataire, du propriétaire ou du gestionnaire. Le compte rendu d'intervention justifie l'imputation."],
            ['q' => "Comment gérez-vous un locataire absent ou injoignable ?", 'a' => "Nous faisons plusieurs tentatives de contact à des horaires différents, puis nous vous prévenons. Nous pouvons récupérer des clés auprès de vous ou d'un gardien si vous l'autorisez."],
            ['q' => "Proposez-vous des tarifs pour un parc de logements ?", 'a' => "Oui : taux horaire réduit dès l'ouverture d'un compte, et entretiens à 109 € HT par appareil à partir de cinq logements groupés. Voir les <a href=\"/professionnels/tarifs-professionnels\">tarifs professionnels</a>."],
            ['q' => "Intervenez-vous pour les bailleurs particuliers ?", 'a' => "Bien sûr. Un propriétaire qui loue un seul appartement bénéficie du même sérieux : rendez-vous avec le locataire, compte rendu photo et facture claire."],
        ],
    ],

    // ----------------------------------------------------------------------- AGENCES
    'agence' => [
        'slug'  => 'agences-immobilieres',
        'nav'   => 'Agences immobilières',
        'icon'  => 'home',
        'card'  => "Un partenaire technique réactif pour vos mandats de gestion, vos locations saisonnières et vos ventes.",
        'title' => "Artisan partenaire des agences immobilières à Montpellier",
        'description' => "Agences immobilières à Montpellier : dépannage plomberie, chauffage, clim, électricité pour vos biens en gestion. Compte rendu photo, interlocuteur unique, 24h/24.",
        'h1'    => "Le partenaire technique des agences immobilières à Montpellier",
        'lead'  => "Vos mandants et vos locataires jugent votre agence sur sa réactivité. Nous vous aidons à la tenir : une demande transmise le matin est qualifiée, planifiée et suivie, et vous recevez un compte rendu que vous pouvez transférer tel quel au propriétaire.",
        'audience' => 'Agences immobilières et administrateurs de biens',
        'pains' => [
            ['t' => "Trop de temps passé à coordonner des artisans", 'd' => "Un seul prestataire pour l'eau, le chauffage, la climatisation, l'électricité et les petites finitions."],
            ['t' => "Des propriétaires qui veulent des preuves", 'd' => "Photos avant/après et explication de la panne dans chaque compte rendu."],
            ['t' => "Des urgences en dehors des heures d'ouverture", 'd' => "Notre astreinte prend le relais le soir, le week-end et les jours fériés."],
            ['t' => "Des devis qui tardent", 'd' => "Devis gratuit, détaillé poste par poste, pour décider vite avec le mandant."],
        ],
        'offers' => [
            ['icon' => 'users',  't' => "Un interlocuteur unique", 'd' => "Vous savez qui appeler et qui se déplace. Pas de plateforme, pas de sous-traitance en cascade."],
            ['icon' => 'camera', 't' => "Compte rendu transférable", 'd' => "Rédigé pour être lu par un non-technicien : ce qui s'est passé, ce qui a été fait, ce qu'il reste à prévoir."],
            ['icon' => 'clock',  't' => "Astreinte 24h/24 et 7j/7", 'd' => "Vos locataires ne restent pas sans eau ni chauffage jusqu'au lundi. Les agences en compte sont servies en priorité."],
            ['icon' => 'euro',   't' => "Conditions professionnelles", 'd' => "Tarifs convenus à l'avance et facturation mensuelle regroupée possible."],
        ],
        'sections' => [
            [
                'h2' => "Gestion locative, saisonnier, transaction : trois besoins, une équipe",
                'html' => <<<'HTML'
<ul>
<li><strong>Gestion locative</strong> : dépannages en logement occupé, entretiens obligatoires, <a href="/professionnels/remise-en-etat-logement">remise en état entre deux locataires</a>.</li>
<li><strong>Location saisonnière</strong> : remise en service avant saison (eau, chauffe-eau, climatisation), interventions rapides entre deux séjours, notamment sur le littoral.</li>
<li><strong>Transaction</strong> : levée des petites réserves techniques avant une vente, chiffrage de travaux pour rassurer un acquéreur.</li>
</ul>
HTML,
            ],
            [
                'h2' => "Une organisation simple pour vos équipes",
                'html' => <<<'HTML'
<p>Vos gestionnaires nous transmettent la demande avec les coordonnées de l'occupant et le plafond d'engagement. Nous appelons, nous intervenons, nous rendons compte. Au-delà du plafond, vous recevez un devis avant travaux. En fin de mois, un relevé récapitule les interventions par bien, ce qui simplifie vos comptes rendus de gestion.</p>
<p>Pour aller plus loin, le <a href="/professionnels/contrat-astreinte-multitechnique">contrat d'astreinte et de maintenance</a> fixe par écrit les délais, le périmètre et les tarifs.</p>
HTML,
            ],
        ],
        'faq' => [
            ['q' => "Travaillez-vous avec les agences sans exclusivité ?", 'a' => "Oui. Vous pouvez nous confier une partie de vos biens ou seulement certaines typologies d'intervention. Aucun engagement de volume n'est demandé."],
            ['q' => "Intervenez-vous sur les locations de vacances du littoral ?", 'a' => "Oui, à Palavas-les-Flots, La Grande-Motte, Carnon et au Grau-du-Roi : remise en service avant saison et dépannage entre deux séjours."],
            ['q' => "Pouvons-nous tester avant de nous engager ?", 'a' => "C'est même ce que nous conseillons : confiez-nous quelques interventions ponctuelles, jugez la réactivité et la qualité des comptes rendus, puis décidez."],
        ],
    ],

    // ------------------------------------------------------------ CONTRAT D'ASTREINTE
    'contrat' => [
        'slug'  => 'contrat-astreinte-multitechnique',
        'nav'   => "Contrat d'astreinte & maintenance",
        'icon'  => 'shield',
        'card'  => "Astreinte 24h/24, entretien programmé, tarifs fixés, compte rendu photo : tout est écrit au contrat.",
        'title' => "Contrat d'astreinte et maintenance multitechnique Montpellier",
        'description' => "Contrat d'astreinte et de maintenance multitechnique à Montpellier : plomberie, chauffage, clim, électricité. 24h/24, compte rendu photo.",
        'h1'    => "Contrat d'astreinte et de maintenance multitechnique à Montpellier",
        'lead'  => "Un contrat, un numéro, quatre métiers. Vous savez à l'avance qui intervient sur vos immeubles et vos logements, dans quelles conditions et à quel prix — y compris la nuit et le week-end.",
        'audience' => 'Syndics, bailleurs et gestionnaires immobiliers',
        'pains' => [],
        'offers' => [
            ['icon' => 'clock',    't' => "Astreinte 24h/24 et 7j/7", 'd' => "Un numéro prioritaire et la priorité sur toute autre demande. Pour une urgence, nous intervenons en règle générale dans les {{delai}}."],
            ['icon' => 'calendar', 't' => "Maintenance préventive", 'd' => "Visites programmées : entretien des chaudières et climatisations, curage des colonnes, contrôle des équipements communs."],
            ['icon' => 'camera',   't' => "Compte rendu photo", 'd' => "Un rapport après chaque intervention et une synthèse périodique de l'activité sur votre patrimoine."],
            ['icon' => 'euro',     't' => "Tarifs et facturation convenus", 'd' => "Taux horaires et majorations réduits, déplacement inclus en zone 1, facturation mensuelle regroupée par immeuble ou par lot."],
        ],
        'sections' => [
            [
                'h2' => "Ce que couvre le contrat",
                'html' => <<<'HTML'
<table>
<thead><tr><th>Volet</th><th>Contenu</th></tr></thead>
<tbody>
<tr><td><strong>Dépannage</strong></td><td>Plomberie, chauffage, eau chaude, climatisation, électricité, débouchage ; mise en sécurité immédiate si la réparation doit être différée.</td></tr>
<tr><td><strong>Sinistres</strong></td><td>Recherche de fuite non destructive, rapport pour l'assurance, devis de remise en état.</td></tr>
<tr><td><strong>Préventif</strong></td><td>Entretiens réglementaires avec attestations, curage préventif, visites de contrôle selon le calendrier convenu.</td></tr>
<tr><td><strong>Suivi</strong></td><td>Compte rendu photo par intervention, relevé périodique, point régulier avec votre gestionnaire.</td></tr>
</tbody>
</table>
<p>Le périmètre est ajusté à votre patrimoine : une copropriété de vingt lots n'a pas les mêmes besoins qu'un parc locatif diffus ou qu'une résidence de tourisme.</p>
HTML,
            ],
            [
                'h2' => "Un contrat construit avec vous, pas un abonnement standard",
                'html' => <<<'HTML'
<p>Nous commençons par un état des lieux de vos immeubles ou logements : équipements, historique des pannes, points sensibles. Nous vous proposons ensuite un contrat qui précise noir sur blanc les niveaux d'urgence et les délais associés, le périmètre technique, les plafonds d'engagement sans devis, les modalités de compte rendu et la grille tarifaire.</p>
<p>Pour savoir quoi exiger d'un tel contrat — chez nous comme ailleurs —, lisez notre guide <a href="/guides/contrat-maintenance-multitechnique-copropriete">bien choisir son contrat de maintenance multitechnique</a>.</p>
HTML,
            ],
            [
                'h2' => "Pourquoi un prestataire local",
                'html' => <<<'HTML'
<p>Nous sommes basés à Lattes, aux portes de Montpellier. La personne qui décroche est celle qui connaît vos immeubles et qui se déplace. Vous ne passez ni par un centre d'appels, ni par une plateforme qui redistribue la demande. Et parce que nous sommes qualifiés <strong>RGE QualiPAC</strong> et titulaires de l'<strong>attestation de capacité fluides</strong>, les équipements de chauffage et de climatisation restent dans le même contrat.</p>
HTML,
            ],
        ],
        'faq' => [
            ['q' => "Quelle est la durée d'engagement ?", 'a' => "Elle est fixée avec vous. Nous proposons en général un contrat annuel renouvelable, après une période d'essai sur des interventions ponctuelles."],
            ['q' => "Comment le prix est-il établi ?", 'a' => "L'abonnement dépend du nombre de lots ou de logements ; les interventions sont facturées au temps passé, à un taux horaire réduit. Tout est détaillé sur la page <a href=\"/professionnels/tarifs-professionnels\">tarifs professionnels</a>."],
            ['q' => "Le contrat remplace-t-il les contrats d'entretien des équipements collectifs ?", 'a' => "Il peut les intégrer ou les compléter. Nous faisons le point sur vos contrats existants pour éviter les doublons et les angles morts."],
            ['q' => "Quels délais d'intervention garantissez-vous ?", 'a' => "Pour une urgence (fuite active, engorgement, panne de chauffage en hiver), nous intervenons en règle générale dans les {{delai}} suivant votre appel, et les clients sous contrat passent avant toute autre demande. Les demandes courantes sont planifiées avec vous. Ces engagements sont écrits au contrat."],
        ],
    ],

    // ---------------------------------------------------------------- REMISE EN ÉTAT
    'remise' => [
        'slug'  => 'remise-en-etat-logement',
        'nav'   => 'Remise en état de logement',
        'icon'  => 'wrench',
        'card'  => "Entre deux locataires : plomberie, électricité, chauffage, climatisation et finitions remis d'aplomb en une intervention.",
        'title' => "Remise en état logement entre deux locations Montpellier",
        'description' => "Remise en état de logements entre deux locataires à Montpellier : plomberie, électricité, chauffage, climatisation, finitions. Devis rapide.",
        'h1'    => "Remise en état de logement entre deux locataires",
        'lead'  => "Entre l'état des lieux de sortie et l'arrivée du prochain locataire, chaque jour compte. Nous remettons d'aplomb tout ce qui est technique dans le logement, en une seule intervention coordonnée, pour qu'il soit reloué sans réserve.",
        'audience' => 'Bailleurs, agences immobilières et gestionnaires locatifs',
        'pains' => [],
        'offers' => [
            ['icon' => 'drop',   't' => "Plomberie et sanitaires", 'd' => "Robinetterie, joints, mécanismes de chasse, siphons, flexibles, évacuations ralenties, chauffe-eau."],
            ['icon' => 'bolt',   't' => "Électricité", 'd' => "Prises et interrupteurs abîmés, points lumineux, vérification du tableau, mise en sécurité."],
            ['icon' => 'flame',  't' => "Chauffage et climatisation", 'd' => "Entretien avec attestation, purge des radiateurs, désinfection de la climatisation."],
            ['icon' => 'hammer', 't' => "Petites finitions", 'd' => "Reprise de placo, de peinture et de carrelage liée à une réparation ou à un ancien dégât des eaux."],
        ],
        'sections' => [
            [
                'h2' => "Une visite, une liste, un devis",
                'html' => <<<'HTML'
<p>À partir de l'état des lieux de sortie ou d'une visite sur place, nous dressons la liste des points à reprendre, photos à l'appui, et nous distinguons ce qui relève de l'usure normale de ce qui est imputable au locataire sortant. Vous recevez un <strong>devis gratuit</strong>, classé par priorité : indispensable pour relouer, recommandé, optionnel.</p>
HTML,
            ],
            [
                'h2' => "Les contrôles qui évitent les appels du nouveau locataire",
                'html' => <<<'HTML'
<p>Nous profitons du logement vide pour vérifier ce qui génère le plus de réclamations dans les premières semaines d'un bail : pression et température de l'eau chaude, écoulement de chaque évacuation, étanchéité des joints de douche et de baignoire, fonctionnement de la VMC, de chaque prise et de chaque radiateur. Les entretiens obligatoires arrivant à échéance sont réalisés dans la foulée, avec attestation.</p>
<p>En fin d'intervention, un compte rendu photo atteste de l'état technique du logement à la date de remise en location.</p>
HTML,
            ],
        ],
        'faq' => [
            ['q' => "En combien de temps pouvez-vous intervenir ?", 'a' => "Nous chiffrons rapidement après la visite et nous planifions l'intervention en fonction de la date d'entrée du prochain locataire. Indiquez-nous cette date dès votre demande."],
            ['q' => "Faites-vous aussi le ménage et les peintures complètes ?", 'a' => "Non. Nous nous concentrons sur la remise en état technique et sur les finitions liées à nos réparations. Pour une réfection complète des peintures ou un nettoyage de fin de bail, faites appel à un prestataire spécialisé."],
            ['q' => "Fournissez-vous un justificatif pour retenir une somme sur le dépôt de garantie ?", 'a' => "Notre devis et notre facture détaillent chaque réparation et sa cause. Ce sont des pièces que le bailleur peut produire pour justifier une retenue, dans le respect des règles applicables au dépôt de garantie."],
        ],
    ],
];
