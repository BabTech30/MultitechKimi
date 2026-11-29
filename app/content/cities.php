<?php
/**
 * Pages « ville » : une entrée par commune desservie (URL publique : /depannage-{slug}).
 * Montpellier n'a pas d'entrée ici : la page d'accueil la couvre.
 *
 * Chaque texte est propre à la commune. N'ajoutez ni avis, ni chiffre, ni délai
 * qui ne soit pas réel et vérifiable.
 */
return [
    'lattes' => [
        'zone' => 1,
        'name'  => 'Lattes',
        'cp'    => '34970',
        'delay' => null,
        'title' => "Dépannage plomberie, chauffage, clim à Lattes | Multitech34",
        'description' => "Dépannage 24h/24 à Lattes (34970) : plomberie, fuite, chauffage, climatisation, électricité. Entreprise lattoise pour syndics, bailleurs et particuliers.",
        'h1'    => "Dépannage multitechnique à Lattes (34970)",
        'lead'  => "Multitech34 est installée à Lattes : c'est ici que nous intervenons le plus vite, de jour comme de nuit. Un seul interlocuteur pour la plomberie, le chauffage, la climatisation et l'électricité, en logement comme en parties communes.",
        'quartiers' => ['Lattes-Centre', 'Boirargues', 'Maurin', 'Port Ariane'],
        'sections' => [
            [
                'h2'   => "Une entreprise de Lattes, à quelques minutes de chez vous",
                'html' => "<p>Notre siège se trouve à Lattes. Pour une fuite, une panne d'eau chaude ou un disjoncteur qui saute, nous partons de la commune elle-même : pour une urgence, nous intervenons en règle générale dans les <strong>{{delai}}</strong>, à Lattes-Centre comme à Boirargues, Maurin ou Port Ariane. Le <a href='/tarifs'>forfait dépannage est à {{prix:depannage}}</a>, déplacement et diagnostic inclus.</p>",
            ],
            [
                'h2'   => "Résidences récentes et eau très calcaire : les pannes que nous traitons à Lattes",
                'html' => "<p>Lattes compte de nombreuses résidences récentes, souvent équipées de pompes à chaleur, de climatisations réversibles et de chauffe-eau thermodynamiques. L'eau du secteur est très calcaire : elle entartre les chauffe-eau, grippe les groupes de sécurité et use prématurément la robinetterie. Nous dépannons ces équipements, les détartrons et pouvons poser un adoucisseur lorsque c'est justifié.</p><p>Pour les copropriétés, nous assurons la <a href='/recherche-de-fuite-montpellier'>recherche de fuite non destructive</a> avec rapport pour l'assurance, et nous proposons aux gestionnaires un <a href='/professionnels/contrat-astreinte-multitechnique'>contrat d'astreinte multitechnique</a>.</p>",
            ],
        ],
        'faq' => [
            [
                'q' => "En combien de temps intervenez-vous à Lattes ?",
                'a' => "Nous sommes basés à Lattes : pour une urgence, nous intervenons en règle générale dans les {{delai}}, 24h/24 et 7j/7, selon les interventions en cours.",
            ],
            [
                'q' => "Intervenez-vous aussi à Maurin et à Boirargues ?",
                'a' => "Oui. Maurin, Boirargues, Port Ariane et Lattes-Centre font partie de notre secteur immédiat, sans supplément de déplacement.",
            ],
            [
                'q' => "L'eau de Lattes est-elle vraiment calcaire ?",
                'a' => "Oui, l'eau du secteur est très dure. Un détartrage régulier du chauffe-eau et, si besoin, la pose d'un adoucisseur limitent les pannes et prolongent la durée de vie des équipements.",
            ],
        ],
    ],

    'perols' => [
        'zone' => 1,
        'name'  => 'Pérols',
        'cp'    => '34470',
        'delay' => null,
        'title' => "Dépannage plomberie, chauffage, clim à Pérols | Multitech34",
        'description' => "Dépannage à Pérols (34470), 24h/24 : plomberie, débouchage, chauffage, climatisation, électricité. Pour syndics, bailleurs et particuliers, depuis Lattes.",
        'h1'    => "Dépannage multitechnique à Pérols (34470)",
        'lead'  => "Pérols est la commune voisine de notre siège de Lattes : nous y dépannons logements, commerces et locaux professionnels, 24h/24 et 7j/7. Plomberie, chauffage, climatisation, électricité : vous n'appelez qu'une seule entreprise.",
        'quartiers' => ['Pérols-Centre', 'Les Cabanes de Pérols', 'Le Fenouillet', 'Parc des Expositions', 'Port de Pérols'],
        'sections' => [
            [
                'h2'   => "Logements, commerces et locaux d'activité à Pérols",
                'html' => "<p>Entre le centre du village, les Cabanes au bord de l'étang et les zones d'activité du Fenouillet et du Parc des Expositions, Pérols mêle maisons, petites copropriétés et locaux professionnels. Nous intervenons dans les trois cas : fuite sur une alimentation, WC ou évier bouché, climatisation d'une boutique ou d'un bureau en panne, tableau électrique qui disjoncte.</p><p>Pour les locaux commerciaux, nous planifions les interventions en dehors des heures d'ouverture quand la situation le permet, et nous assurons le <a href='/depannage-climatisation-montpellier'>dépannage et l'entretien des climatisations</a>.</p>",
            ],
            [
                'h2'   => "Près de l'étang : humidité, refoulements et corrosion",
                'html' => "<p>La proximité de l'étang et de la mer expose les installations à l'humidité et à l'air salin : unités extérieures de climatisation qui se corrodent, évacuations qui refoulent lors des fortes pluies. Nous réalisons le <a href='/debouchage-canalisation-montpellier'>débouchage des canalisations</a> et le contrôle des réseaux par caméra, puis nous vous disons clairement ce qui doit être réparé et ce qui peut attendre.</p>",
            ],
        ],
        'faq' => [
            [
                'q' => "Vous déplacez-vous à Pérols la nuit et le week-end ?",
                'a' => "Oui, nous intervenons à Pérols 24h/24 et 7j/7. Nous partons de Lattes, la commune voisine.",
            ],
            [
                'q' => "Dépannez-vous les commerces et bureaux du Fenouillet ?",
                'a' => "Oui. Nous intervenons dans les locaux professionnels de Pérols pour la plomberie, la climatisation et l'électricité, avec une facture adaptée aux entreprises.",
            ],
            [
                'q' => "Quel est le prix d'un dépannage à Pérols ?",
                'a' => "Le forfait dépannage et recherche de panne est à {{prix:depannage}}, déplacement et diagnostic inclus. Tout remplacement de matériel fait l'objet d'un devis gratuit avant travaux.",
            ],
        ],
    ],

    'palavas-les-flots' => [
        'zone' => 1,
        'name'  => 'Palavas-les-Flots',
        'cp'    => '34250',
        'delay' => null,
        'title' => "Dépannage plomberie, clim à Palavas-les-Flots | Multitech34",
        'description' => "Dépannage à Palavas-les-Flots (34250) : plomberie, fuite, climatisation, électricité, 24h/24. Syndics, bailleurs et particuliers, même en votre absence.",
        'h1'    => "Dépannage multitechnique à Palavas-les-Flots (34250)",
        'lead'  => "À Palavas-les-Flots, beaucoup de logements sont des résidences secondaires ou des locations saisonnières, souvent en copropriété. Nous y intervenons toute l'année, 24h/24 et 7j/7, y compris lorsque le propriétaire n'est pas sur place.",
        'quartiers' => ['Rive droite', 'Rive gauche', 'Front de mer', 'Port de plaisance', 'Le Prévost', 'Les Quatre Canaux'],
        'sections' => [
            [
                'h2'   => "Propriétaire absent : nous intervenons et nous vous rendons compte",
                'html' => "<p>Un voisin signale une fuite, un locataire saisonnier n'a plus d'eau chaude, et vous êtes à plusieurs centaines de kilomètres. Nous récupérons les clés auprès de votre agence, du gardien ou de la personne que vous désignez, nous réparons, puis nous vous envoyons un <strong>compte rendu avec photos</strong> avant et après intervention.</p><p>Les <a href='/professionnels/agences-immobilieres'>agences immobilières</a> et les <a href='/professionnels/syndic-copropriete'>syndics de copropriété</a> qui gèrent des immeubles à Palavas disposent du même service, avec une facturation regroupée.</p>",
            ],
            [
                'h2'   => "Avant la saison : remise en service des logements",
                'html' => "<p>Un appartement fermé tout l'hiver réserve des surprises : chauffe-eau entartré, joints secs qui fuient à la remise en eau, climatisation encrassée. L'air salin du bord de mer accélère aussi la corrosion des unités extérieures et de la robinetterie. Nous proposons une visite de remise en service avant l'arrivée des premiers occupants : remise en eau contrôlée, essai du chauffe-eau, entretien de la climatisation à {{prix:entretien_clim}}.</p>",
            ],
        ],
        'faq' => [
            [
                'q' => "Pouvez-vous intervenir à Palavas si je ne suis pas sur place ?",
                'a' => "Oui. Nous nous organisons avec votre agence, le gardien ou un proche pour l'accès, et nous vous envoyons un compte rendu avec photos après l'intervention.",
            ],
            [
                'q' => "Ma climatisation en bord de mer rouille : que faire ?",
                'a' => "L'air salin corrode les unités extérieures. Un entretien régulier avec rinçage de l'échangeur ralentit le phénomène ; lors d'un remplacement, nous posons des unités dotées d'un traitement anticorrosion.",
            ],
            [
                'q' => "Intervenez-vous dans les copropriétés du front de mer ?",
                'a' => "Oui, en parties privatives comme en parties communes : colonnes d'eau, évacuations, recherche de fuite entre appartements, éclairage et équipements électriques des communs.",
            ],
        ],
    ],

    'la-grande-motte' => [
        'zone' => 3,
        'name'  => 'La Grande-Motte',
        'cp'    => '34280',
        'delay' => null,
        'title' => "Dépannage plomberie, clim à La Grande-Motte | Multitech34",
        'description' => "Dépannage à La Grande-Motte (34280) : plomberie, recherche de fuite, climatisation, électricité en copropriété. Pour syndics, bailleurs et particuliers.",
        'h1'    => "Dépannage multitechnique à La Grande-Motte (34280)",
        'lead'  => "La Grande-Motte est une ville de copropriétés : la plupart des interventions se font en immeuble, entre parties privatives et parties communes. Nous dépannons plomberie, climatisation et électricité 24h/24 et 7j/7, avec un rapport écrit pour le syndic.",
        'quartiers' => ['Le Couchant', 'Le Levant', 'Centre-ville', 'Le Port', 'Le Ponant', 'Haute-Plage', 'Point Zéro', 'Le Golf'],
        'sections' => [
            [
                'h2'   => "Fuites en immeuble : trouver l'origine sans casser",
                'html' => "<p>Dans les immeubles de La Grande-Motte, une trace d'humidité au plafond peut venir de l'appartement du dessus, d'une colonne commune ou d'une terrasse. Avant tout travaux, il faut savoir d'où vient l'eau et qui est responsable. Notre <a href='/recherche-de-fuite-montpellier'>recherche de fuite non destructive</a> (caméra thermique, écoute acoustique) localise l'origine et donne lieu à un rapport utilisable par le syndic et les assureurs. Tarif : {{prix:fuite}}, rapport compris.</p><p>Les canalisations d'origine des immeubles vieillissent : nous intervenons sur les colonnes, les nourrices et les évacuations, puis nous assurons si besoin la <a href='/travaux-apres-degat-des-eaux-montpellier'>remise en état après dégât des eaux</a>.</p>",
            ],
            [
                'h2'   => "Air marin et logements saisonniers",
                'html' => "<p>Du Couchant au Ponant, les unités extérieures de climatisation installées en loggia ou en terrasse subissent les embruns. Nous les entretenons, les dépannons et les remplaçons par du matériel traité contre la corrosion. Pour les logements loués à la semaine, nous intervenons entre deux locataires et nous rendons compte au propriétaire ou à son gestionnaire.</p>",
            ],
        ],
        'faq' => [
            [
                'q' => "Travaillez-vous avec les syndics de La Grande-Motte ?",
                'a' => "Oui. Nous intervenons sur ordre de service, en parties communes comme en parties privatives, et nous remettons un rapport d'intervention avec photos. Voir notre page <a href='/professionnels/syndic-copropriete'>syndics de copropriété</a>.",
            ],
            [
                'q' => "Une fuite vient de chez mon voisin du dessus : qui appeler ?",
                'a' => "Prévenez votre voisin et le syndic, coupez l'eau si c'est possible, puis faites réaliser une recherche de fuite : le rapport permet aux assureurs d'établir les responsabilités.",
            ],
            [
                'q' => "Entretenez-vous les climatisations exposées aux embruns ?",
                'a' => "Oui. L'entretien de climatisation est à {{prix:entretien_clim}} pour une unité et comprend le nettoyage des unités, particulièrement utile en bord de mer où le sel encrasse et corrode les échangeurs.",
            ],
        ],
    ],

    'castelnau-le-lez' => [
        'zone' => 2,
        'name'  => 'Castelnau-le-Lez',
        'cp'    => '34170',
        'delay' => null,
        'title' => "Dépannage plomberie, clim à Castelnau-le-Lez | Multitech34",
        'description' => "Dépannage à Castelnau-le-Lez (34170), 24h/24 : plomberie, chauffage, pompe à chaleur, climatisation, électricité. Syndics, bailleurs et particuliers.",
        'h1'    => "Dépannage multitechnique à Castelnau-le-Lez (34170)",
        'lead'  => "À Castelnau-le-Lez, nous dépannons aussi bien les maisons du centre ancien que les résidences récentes proches du tramway. Pour une urgence, nous intervenons en règle générale dans les {{delai}}, 24h/24 et 7j/7.",
        'quartiers' => ['Centre ancien', 'Aube Rouge', 'Le Devois', 'Caylus', 'Mas de Rochet', 'Sablassou', 'Eurêka'],
        'sections' => [
            [
                'h2'   => "Résidences récentes : chauffage, eau chaude et pompes à chaleur",
                'html' => "<p>Les programmes neufs se sont multipliés à Castelnau-le-Lez, notamment le long de la ligne de tramway. Ces logements sont équipés de pompes à chaleur, de chaudières à condensation ou de chauffe-eau thermodynamiques, des appareils performants qui demandent un entretien suivi. Qualifiés <strong>RGE QualiPAC</strong>, nous assurons le <a href='/depannage-chauffage-montpellier'>dépannage du chauffage et de l'eau chaude</a> ainsi que l'entretien annuel : {{prix:entretien_chaudiere}} pour une chaudière gaz, {{prix:entretien_pac}} pour une pompe à chaleur.</p>",
            ],
            [
                'h2'   => "Maisons et immeubles anciens : réseaux à surveiller",
                'html' => "<p>Dans le centre ancien et les quartiers pavillonnaires, les pannes viennent plutôt de l'âge des installations : canalisations en acier ou en cuivre qui percent, évacuations colmatées par les racines, tableaux électriques d'un autre temps. Nous réparons, nous remettons en sécurité et nous établissons un devis gratuit lorsqu'une rénovation devient préférable à une énième réparation.</p><p>Les bailleurs peuvent nous confier l'entretien de leurs logements et la <a href='/professionnels/bailleurs-gestion-locative'>remise en état entre deux locataires</a>.</p>",
            ],
        ],
        'faq' => [
            [
                'q' => "Quel est votre délai d'intervention à Castelnau-le-Lez ?",
                'a' => "Pour une urgence, nous intervenons en règle générale dans les {{delai}}, selon les interventions en cours. Nous sommes joignables 24h/24 et 7j/7.",
            ],
            [
                'q' => "Dépannez-vous les pompes à chaleur des résidences neuves ?",
                'a' => "Oui. Nous sommes qualifiés RGE QualiPAC et titulaires de l'attestation de capacité pour les fluides frigorigènes : nous dépannons et entretenons pompes à chaleur et climatisations.",
            ],
            [
                'q' => "Mon tableau électrique est ancien : pouvez-vous le remettre en sécurité ?",
                'a' => "Oui. Nous recherchons l'origine des coupures, remplaçons les protections défaillantes et vous remettons un devis gratuit si le tableau doit être refait.",
            ],
        ],
    ],

    'mauguio' => [
        'zone' => 2,
        'name'  => 'Mauguio-Carnon',
        'cp'    => '34130',
        'delay' => null,
        'title' => "Dépannage plomberie, clim à Mauguio-Carnon | Multitech34",
        'description' => "Dépannage à Mauguio et Carnon (34130) : plomberie, débouchage, climatisation, électricité, 24h/24. Pour syndics, bailleurs et particuliers du pays de l'Or.",
        'h1'    => "Dépannage multitechnique à Mauguio et Carnon (34130)",
        'lead'  => "Mauguio et sa station littorale de Carnon forment une seule commune, mais deux réalités : un bourg de maisons de village d'un côté, des immeubles de bord de mer de l'autre. Nous intervenons dans les deux, 24h/24 et 7j/7.",
        'quartiers' => ['Mauguio-Centre', 'Carnon-Plage', 'Port de Carnon', 'Fréjorgues', 'Vauguières'],
        'sections' => [
            [
                'h2'   => "À Mauguio : maisons de village et locaux d'activité",
                'html' => "<p>Dans le centre de Mauguio, les maisons de village ont souvent des réseaux anciens, modifiés au fil des travaux : fuites encastrées, évacuations sous-dimensionnées, installations électriques à reprendre. Nous commençons par un diagnostic précis, au <a href='/tarifs'>forfait de {{prix:depannage_z2}}</a>, déplacement à Mauguio et Carnon inclus, avant de proposer une réparation ou un devis.</p><p>Du côté de Fréjorgues et de Vauguières, nous dépannons les locaux professionnels : sanitaires, climatisation de bureaux, alimentation électrique.</p>",
            ],
            [
                'h2'   => "À Carnon : copropriétés de bord de mer",
                'html' => "<p>Carnon-Plage et le port concentrent des immeubles occupés surtout à la belle saison. Les logements restent fermés plusieurs mois, et l'air salin attaque robinetterie et climatiseurs. Nous assurons la remise en service avant l'été, l'entretien des climatisations et les urgences signalées par les voisins ou le gardien quand le propriétaire est absent. Les gestionnaires d'immeubles trouveront notre organisation sur la page <a href='/professionnels'>professionnels de l'immobilier</a>.</p>",
            ],
        ],
        'faq' => [
            [
                'q' => "Intervenez-vous à Carnon comme à Mauguio ?",
                'a' => "Oui, sur toute la commune : Mauguio-Centre, Carnon-Plage, le port, Fréjorgues et Vauguières.",
            ],
            [
                'q' => "Pouvez-vous remettre en service un appartement de Carnon avant l'été ?",
                'a' => "Oui. Nous remettons l'eau sous contrôle, vérifions le chauffe-eau et entretenons la climatisation, puis nous vous envoyons un compte rendu si vous n'êtes pas sur place.",
            ],
            [
                'q' => "Mon évier refoule dans une maison de village : est-ce grave ?",
                'a' => "C'est souvent un bouchon dans une évacuation ancienne. Nous débouchons et, si le problème revient, nous inspectons la canalisation à la caméra pour en trouver la cause.",
            ],
        ],
    ],

    'saint-jean-de-vedas' => [
        'zone' => 1,
        'name'  => 'Saint-Jean-de-Védas',
        'cp'    => '34430',
        'delay' => null,
        'title' => "Dépannage plomberie à Saint-Jean-de-Védas | Multitech34",
        'description' => "Dépannage à Saint-Jean-de-Védas (34430) : plomberie, chauffage, climatisation, électricité, 24h/24. Pour entreprises, syndics, bailleurs et particuliers.",
        'h1'    => "Dépannage multitechnique à Saint-Jean-de-Védas (34430)",
        'lead'  => "À l'ouest de Montpellier, Saint-Jean-de-Védas réunit un centre-village, des quartiers résidentiels récents et d'importantes zones d'activité. Nous y dépannons logements et locaux professionnels, 24h/24 et 7j/7.",
        'quartiers' => ['Centre-village', 'Roque-Fraïsse', 'La Lauze', 'Marcel-Dassault', 'Saint-Jean-le-Sec', 'Le Rieucoulon'],
        'sections' => [
            [
                'h2'   => "Zones d'activité : limiter l'arrêt de votre entreprise",
                'html' => "<p>Dans les zones de La Lauze, de Marcel-Dassault ou du Rieucoulon, une panne de climatisation, des sanitaires hors service ou une coupure électrique gênent immédiatement salariés et clients. Nous intervenons en priorité sur ce qui bloque l'activité, puis nous revenons si nécessaire pour la réparation définitive. Un seul appel suffit pour la plomberie, la <a href='/depannage-climatisation-montpellier'>climatisation</a> et l'<a href='/depannage-electricite-montpellier'>électricité</a>.</p><p>Pour les locaux que vous gérez à l'année, le <a href='/professionnels/contrat-astreinte-multitechnique'>contrat d'astreinte</a> garantit un numéro prioritaire et un suivi écrit de chaque intervention.</p>",
            ],
            [
                'h2'   => "Quartiers résidentiels : Roque-Fraïsse et le village",
                'html' => "<p>Roque-Fraïsse rassemble des immeubles et des maisons récents, équipés de pompes à chaleur et de ventilations qu'il faut entretenir pour qu'ils tiennent leurs promesses. Dans le centre-village, les maisons plus anciennes appellent d'autres interventions : fuites sur des réseaux vieillissants, chauffe-eau entartrés par une eau très calcaire, tableaux électriques à sécuriser.</p>",
            ],
        ],
        'faq' => [
            [
                'q' => "Dépannez-vous les entreprises des zones d'activité de Saint-Jean-de-Védas ?",
                'a' => "Oui. Nous intervenons dans les bureaux, commerces et ateliers pour la plomberie, la climatisation et l'électricité, avec devis et facture au nom de la société.",
            ],
            [
                'q' => "Assurez-vous l'entretien des pompes à chaleur à Roque-Fraïsse ?",
                'a' => "Oui. Nous sommes qualifiés RGE QualiPAC ; l'entretien d'une climatisation est à {{prix:entretien_clim}}, celui d'une pompe à chaleur air-eau à {{prix:entretien_pac}}, avec attestation remise.",
            ],
            [
                'q' => "Intervenez-vous le dimanche à Saint-Jean-de-Védas ?",
                'a' => "Oui, nous sommes joignables 24h/24 et 7j/7, dimanches et jours fériés compris.",
            ],
        ],
    ],

    'le-grau-du-roi' => [
        'zone' => 3,
        'name'  => 'Le Grau-du-Roi',
        'cp'    => '30240',
        'delay' => null,
        'title' => "Dépannage plomberie, clim au Grau-du-Roi | Multitech34",
        'description' => "Dépannage au Grau-du-Roi et à Port-Camargue (30240) : plomberie, fuite, climatisation, électricité. Pour syndics, bailleurs et particuliers, toute l'année.",
        'h1'    => "Dépannage multitechnique au Grau-du-Roi (30240)",
        'lead'  => "Le Grau-du-Roi, dans le Gard, marque la limite est de notre zone d'intervention. Nous y travaillons surtout pour les copropriétés, les agences et les propriétaires de résidences secondaires, au Grau comme à Port-Camargue.",
        'quartiers' => ['Port-Camargue', 'Le Boucanet', 'Rive droite', 'Rive gauche', 'Centre-ville'],
        'sections' => [
            [
                'h2'   => "Port-Camargue et le Grau : des logements occupés par intermittence",
                'html' => "<p>Marinas de Port-Camargue, immeubles du Boucanet, appartements des deux rives : une grande partie des logements du Grau-du-Roi n'est occupée qu'une partie de l'année. Les pannes se déclarent souvent à la réouverture, ou en plein séjour d'un locataire. Nous intervenons à la demande du propriétaire, de l'agence ou du syndic, et nous transmettons un <strong>rapport avec photos</strong> à celui qui n'a pas pu se déplacer.</p><p>Pour un parc de plusieurs logements, nous organisons des tournées d'entretien et de remise en état hors saison : voir notre offre pour les <a href='/professionnels/agences-immobilieres'>agences immobilières</a>.</p>",
            ],
            [
                'h2'   => "Sel, humidité et équipements au bord de l'eau",
                'html' => "<p>Au bord des quais et de la plage, le sel et l'humidité sont permanents. Les unités extérieures de climatisation se corrodent, les contacts électriques s'oxydent, la robinetterie se grippe. Nous privilégions le matériel traité contre la corrosion et un entretien régulier, moins coûteux qu'un remplacement prématuré. En cas d'infiltration ou de fuite entre logements, notre <a href='/recherche-de-fuite-montpellier'>recherche de fuite</a> en localise l'origine sans démolition.</p>",
            ],
        ],
        'faq' => [
            [
                'q' => "Vous déplacez-vous jusqu'au Grau-du-Roi, dans le Gard ?",
                'a' => "Oui, Le Grau-du-Roi et Port-Camargue font partie de notre zone d'intervention. C'est la commune la plus éloignée de notre siège de Lattes : pour une urgence, appelez-nous afin que nous vous donnions un horaire d'arrivée réaliste.",
            ],
            [
                'q' => "Intervenez-vous dans les marinas de Port-Camargue ?",
                'a' => "Oui, pour la plomberie, la climatisation et l'électricité des logements, en lien avec le propriétaire, l'agence ou le syndic de la résidence.",
            ],
            [
                'q' => "Pouvez-vous préparer plusieurs logements avant la saison ?",
                'a' => "Oui. Nous regroupons les visites de remise en service et d'entretien sur une même tournée et nous remettons un compte rendu par logement.",
            ],
        ],
    ],
];
