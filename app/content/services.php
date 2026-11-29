<?php
/**
 * Pages « dépannage » par métier. Une entrée = une page.
 * Pour modifier un texte, changez-le ici : la page se met à jour toute seule.
 */
return [

    // ------------------------------------------------------------------ PLOMBERIE
    'plomberie' => [
        'slug'  => 'depannage-plomberie-montpellier',
        'nav'   => 'Plomberie',
        'icon'  => 'drop',
        'card'  => "Fuite, chauffe-eau en panne, WC ou robinetterie : réparation immédiate, forfait dépannage affiché.",
        'title' => "Dépannage plomberie Montpellier 24h/24 | Multitech34",
        'description' => "Dépannage plomberie à Montpellier 24h/24 : fuite, chauffe-eau, WC, robinetterie. Forfait {{prix:depannage}} déplacement inclus. Syndics, bailleurs, particuliers.",
        'h1'    => "Dépannage plomberie à Montpellier, 24h/24 et 7j/7",
        'lead'  => "Une fuite, un chauffe-eau qui lâche, un WC qui déborde : nous intervenons à Montpellier, Lattes et dans les communes voisines, de jour comme de nuit. Vous connaissez le prix du déplacement et du diagnostic avant notre arrivée : {{prix:depannage}}.",
        'urgent' => [
            "Fuite sur canalisation, raccord ou flexible",
            "Chauffe-eau qui fuit ou ne chauffe plus",
            "WC bouché, chasse d'eau qui coule",
            "Robinet ou mitigeur cassé",
            "Fuite sur colonne ou en parties communes",
            "Groupe de sécurité, vanne ou compteur défaillant",
        ],
        'sections' => [
            [
                'h2' => "Un dépannage qui répare, pas un simple colmatage",
                'html' => <<<'HTML'
<p>À l'arrivée, nous coupons l'eau si nécessaire, nous sécurisons la zone, puis nous cherchons la cause avant de toucher à quoi que ce soit. La plupart des pannes courantes sont réparées sur place, dès le premier passage : remplacement d'un flexible, d'un joint, d'un mécanisme de chasse, d'un groupe de sécurité ou d'un tronçon de tuyau en cuivre, PER ou multicouche.</p>
<p>Si la réparation demande une pièce spécifique ou des travaux plus lourds, nous mettons l'installation en sécurité et nous vous remettons un <strong>devis écrit et gratuit</strong> avant toute suite. Rien n'est engagé sans votre accord.</p>
HTML,
            ],
            [
                'h2' => "Chauffe-eau, sanitaires, robinetterie : ce que nous prenons en charge",
                'html' => <<<'HTML'
<ul>
<li><strong>Chauffe-eau électrique ou thermodynamique</strong> : résistance, thermostat, groupe de sécurité, remplacement complet de l'appareil.</li>
<li><strong>Sanitaires</strong> : WC, chasse d'eau, lavabo, douche, baignoire, évacuations.</li>
<li><strong>Robinetterie</strong> : mitigeurs, robinets d'arrêt, vannes, réducteurs de pression.</li>
<li><strong>Réseaux</strong> : alimentation, évacuation, colonnes montantes et nourrices en immeuble.</li>
<li><strong>Traitement du calcaire</strong> : l'eau du secteur de Montpellier est très calcaire ; nous installons et entretenons des adoucisseurs qui protègent chauffe-eau et robinetterie.</li>
</ul>
<p>Quand l'origine de la fuite n'est pas visible, nous passons à la <a href="/recherche-de-fuite-montpellier">recherche de fuite non destructive</a> ; quand l'évacuation est en cause, au <a href="/debouchage-canalisation-montpellier">débouchage de canalisation</a>.</p>
HTML,
            ],
            [
                'h2' => "Combien coûte un dépannage plomberie à Montpellier ?",
                'html' => <<<'HTML'
<p>Notre <strong>forfait dépannage est de {{prix:depannage}}</strong> : il comprend le déplacement en zone 1 (Montpellier, Lattes, Pérols, Palavas, Saint-Jean-de-Védas) et le diagnostic, jusqu'à trente minutes sur place. La réparation est ensuite facturée par quart d'heure, pièces en sus, et son montant vous est annoncé avant d'être engagé. Le remplacement d'un chauffe-eau jusqu'à 200 litres est facturé {{prix:chauffe_eau}} de main-d'œuvre (dépose de l'ancien, pose, raccordement, essais), hors appareil.</p>
<p>Tous nos prix publics sont regroupés sur la page <a href="/tarifs">tarifs</a>.</p>
HTML,
            ],
        ],
        'pro' => [
            'h2' => "Syndics et bailleurs : une fuite dans un immeuble que vous gérez ?",
            'html' => <<<'HTML'
<p>Nous intervenons en parties communes comme en logement occupé. Nous prenons rendez-vous directement avec l'occupant, et vous recevez après l'intervention un <strong>compte rendu avec photos</strong> : cause, réparation réalisée, suites à prévoir. De quoi alimenter le dossier d'assurance sans relancer personne. Voir notre <a href="/professionnels/syndic-copropriete">offre pour les syndics</a> et pour la <a href="/professionnels/bailleurs-gestion-locative">gestion locative</a>.</p>
HTML,
        ],
        'prices' => ['depannage', 'chauffe_eau', 'groupe_securite'],
        'faq' => [
            ['q' => "Intervenez-vous la nuit, le dimanche et les jours fériés ?", 'a' => "Oui. Nous assurons les urgences de plomberie 24h/24 et 7j/7 à Montpellier, Lattes et dans les communes voisines. Le plus rapide est de nous appeler directement."],
            ['q' => "En combien de temps pouvez-vous arriver ?", 'a' => "Pour une urgence, nous intervenons en règle générale dans les {{delai}} qui suivent votre appel, selon votre adresse et les interventions en cours. Nos clients professionnels en compte passent en priorité. Nous vous donnons une heure d'arrivée réaliste au téléphone."],
            ['q' => "Que faire en attendant le plombier ?", 'a' => "Coupez l'eau au robinet d'arrêt du logement ou au compteur, coupez l'électricité si l'eau s'approche de prises ou d'appareils, épongez et prenez quelques photos pour l'assurance. Notre <a href=\"/guides/fuite-d-eau-que-faire-en-attendant-le-plombier\">guide des gestes d'urgence</a> détaille chaque étape."],
            ['q' => "Fournissez-vous une facture pour l'assurance ?", 'a' => "Oui. Chaque intervention donne lieu à une facture détaillée. Sur demande, nous y joignons un compte rendu avec photos précisant l'origine du sinistre."],
        ],
        'related' => ['fuite', 'debouchage', 'travaux'],
    ],

    // ------------------------------------------------------------ RECHERCHE DE FUITE
    'fuite' => [
        'slug'  => 'recherche-de-fuite-montpellier',
        'nav'   => 'Recherche de fuite',
        'icon'  => 'search',
        'card'  => "Localisation sans casse par caméra thermique, écoute acoustique et caméra d'inspection. Rapport pour l'assurance.",
        'title' => "Recherche de fuite Montpellier sans casse | Multitech34",
        'description' => "Recherche de fuite non destructive à Montpellier : caméra thermique, écoute acoustique, caméra d'inspection. Dès {{prix:fuite_simple}}, rapport pour l'assurance.",
        'h1'    => "Recherche de fuite non destructive à Montpellier",
        'lead'  => "Une tache d'humidité au plafond, un compteur qui tourne, une facture d'eau qui double : nous localisons la fuite sans casser, puis nous vous remettons un rapport exploitable par votre assureur. Recherche simple : {{prix:fuite_simple}} ; recherche instrumentée avec rapport : {{prix:fuite}}.",
        'urgent' => [
            "Tache ou auréole au plafond, mur humide",
            "Surconsommation d'eau inexpliquée",
            "Fuite entre deux logements",
            "Fuite encastrée sous carrelage ou en dalle",
            "Infiltration depuis une colonne ou une gaine",
            "Baisse de pression du circuit de chauffage",
        ],
        'sections' => [
            [
                'h2' => "Comment trouve-t-on une fuite sans casser ?",
                'html' => <<<'HTML'
<p>Nous combinons plusieurs méthodes, choisies selon le réseau et le bâtiment :</p>
<ul>
<li><strong>Caméra thermique</strong> : elle fait apparaître les écarts de température laissés par l'eau dans une cloison, un plancher chauffant ou un réseau d'eau chaude.</li>
<li><strong>Écoute acoustique</strong> : un micro amplifie le bruit de la fuite sur une canalisation sous pression, même encastrée.</li>
<li><strong>Caméra d'inspection</strong> : introduite dans une évacuation ou une gaine, elle montre l'intérieur de la canalisation et l'endroit exact du défaut.</li>
<li><strong>Contrôles complémentaires</strong> : mise en pression, test au compteur, colorant sur les évacuations, mesure d'humidité.</li>
</ul>
<p>Objectif : n'ouvrir qu'à l'endroit exact de la fuite, et seulement pour réparer.</p>
HTML,
            ],
            [
                'h2' => "Un rapport clair pour votre assurance",
                'html' => <<<'HTML'
<p>À l'issue de la recherche, vous recevez un <strong>rapport écrit avec photos</strong> : méthodes employées, localisation, origine probable (partie privative ou commune, réseau concerné), réparations à prévoir. C'est le document que demandent les assureurs pour instruire un dégât des eaux.</p>
<p>Nous établissons ensuite un <strong>devis de réparation gratuit</strong>. Et si des finitions sont à reprendre, nous assurons aussi les <a href="/travaux-apres-degat-des-eaux-montpellier">travaux après dégât des eaux</a> : un seul intervenant du diagnostic à la peinture.</p>
HTML,
            ],
            [
                'h2' => "Qui paie la recherche de fuite ?",
                'html' => <<<'HTML'
<p>Dans la plupart des dégâts des eaux en immeuble, les assureurs appliquent la convention IRSI, qui prévoit la prise en charge de la recherche de fuite par l'assurance. Les modalités dépendent de votre contrat et de la situation (occupant, propriétaire, copropriété). Notre guide <a href="/guides/degat-des-eaux-copropriete-qui-fait-quoi">dégât des eaux en copropriété : qui fait quoi ?</a> fait le point ; dans tous les cas, conservez la facture et le rapport.</p>
HTML,
            ],
        ],
        'pro' => [
            'h2' => "Copropriétés : des dossiers de fuite qui avancent",
            'html' => <<<'HTML'
<p>Fuite entre deux lots, infiltration en parking, colonne suspecte : nous coordonnons les accès avec les occupants, nous regroupons les rendez-vous d'un même immeuble et nous adressons le rapport au gestionnaire. Vous disposez d'un document daté et illustré pour l'assureur de l'immeuble et pour les copropriétaires concernés. Découvrez notre <a href="/professionnels/syndic-copropriete">accompagnement des syndics</a>.</p>
HTML,
        ],
        'prices' => ['fuite_simple', 'fuite', 'devis'],
        'faq' => [
            ['q' => "Combien coûte une recherche de fuite à Montpellier ?", 'a' => "La recherche simple (contrôle visuel, test au compteur, mise en pression) est à {{prix:fuite_simple}}. La recherche instrumentée, avec caméra thermique, écoute acoustique et rapport pour l'assurance, est à {{prix:fuite}}. Le devis de réparation qui suit est gratuit."],
            ['q' => "Faut-il casser pour trouver la fuite ?", 'a' => "Dans la grande majorité des cas, non. La caméra thermique, l'écoute acoustique et la caméra d'inspection permettent de localiser la fuite sans démolir. L'ouverture se limite ensuite à la zone à réparer."],
            ['q' => "Comment savoir si j'ai une fuite invisible ?", 'a' => "Fermez tous les robinets et appareils, relevez le compteur d'eau, puis relevez-le à nouveau deux heures plus tard sans avoir utilisé d'eau. Si les chiffres ont bougé, il y a une fuite sur votre installation."],
            ['q' => "Le rapport est-il accepté par les assurances ?", 'a' => "Le rapport décrit les méthodes, localise la fuite, en précise l'origine et contient des photos : ce sont les éléments dont un assureur a besoin pour instruire le dossier. La décision de prise en charge appartient toujours à l'assureur."],
        ],
        'related' => ['plomberie', 'travaux', 'debouchage'],
    ],

    // ------------------------------------------------------------------ DÉBOUCHAGE
    'debouchage' => [
        'slug'  => 'debouchage-canalisation-montpellier',
        'nav'   => 'Débouchage',
        'icon'  => 'pipe',
        'card'  => "WC, évier, douche, colonne d'immeuble : débouchage et inspection par caméra pour traiter la cause.",
        'title' => "Débouchage canalisation Montpellier 24h/24 | Multitech34",
        'description' => "Débouchage de canalisation à Montpellier et alentours : WC, évier, douche, colonnes d'immeuble. Inspection caméra, intervention 24h/24. Débouchage dès {{prix:debouchage}}.",
        'h1'    => "Débouchage de canalisation à Montpellier",
        'lead'  => "WC qui déborde, évier qui ne s'écoule plus, refoulement dans une douche ou dans un hall d'immeuble : nous débouchons, puis nous vérifions pourquoi cela s'est bouché, pour que cela ne recommence pas dans un mois.",
        'urgent' => [
            "WC bouché ou qui déborde",
            "Évier, lavabo ou douche qui ne s'évacue plus",
            "Mauvaises odeurs et glouglous dans les évacuations",
            "Refoulement en rez-de-chaussée ou en sous-sol",
            "Colonne d'eaux usées engorgée en immeuble",
            "Canalisation entartrée ou encombrée de graisses",
        ],
        'sections' => [
            [
                'h2' => "Les bonnes méthodes selon le bouchon",
                'html' => <<<'HTML'
<p>Un bouchon de papier dans un WC ne se traite pas comme une colonne chargée de graisses. Nous adaptons l'outil à la situation : pompe et furet manuel pour les bouchons proches, <strong>furet électrique</strong> pour les canalisations encombrées plus loin, <strong>nettoyage haute pression</strong> quand la conduite doit être décapée sur sa longueur.</p>
<p>Nous n'utilisons pas de produits chimiques agressifs : ils abîment les canalisations et compliquent l'intervention suivante.</p>
HTML,
            ],
            [
                'h2' => "L'inspection par caméra, pour traiter la cause",
                'html' => <<<'HTML'
<p>Quand un bouchon revient, c'est qu'il y a une raison : contre-pente, racines, tuyau écrasé, dépôt de tartre, raccord déboîté. Une <strong>caméra d'inspection</strong> passée dans la canalisation permet de le voir, de le localiser et de vous montrer les images. Vous savez alors s'il suffit d'un entretien régulier ou s'il faut reprendre un tronçon, devis à l'appui.</p>
HTML,
            ],
            [
                'h2' => "Quel est le prix d'un débouchage ?",
                'html' => <<<'HTML'
<p>Le prix dépend de la méthode nécessaire, et il vous est annoncé avant de commencer : <strong>{{prix:debouchage}}</strong> pour un débouchage manuel, <strong>{{prix:furet}}</strong> au furet électrique, <strong>{{prix:haute_pression}}</strong> pour un nettoyage haute pression. L'inspection par caméra est à {{prix:camera}}, et offerte avec un nettoyage haute pression. Déplacement en zone 1 inclus ; voir nos <a href="/tarifs">tarifs</a> pour les autres communes.</p>
HTML,
            ],
        ],
        'pro' => [
            'h2' => "Colonnes d'immeuble et réseaux communs",
            'html' => <<<'HTML'
<p>Un engorgement en pied de colonne touche plusieurs logements à la fois et ne peut pas attendre. Nous intervenons en urgence sur les réseaux communs, puis nous proposons au syndic un <strong>curage préventif programmé</strong> des colonnes et collecteurs, avec compte rendu photo et vidéo. C'est l'un des volets de notre <a href="/professionnels/contrat-astreinte-multitechnique">contrat d'astreinte et de maintenance</a>.</p>
HTML,
        ],
        'prices' => ['debouchage', 'furet', 'haute_pression'],
        'faq' => [
            ['q' => "Intervenez-vous en urgence pour un WC bouché ?", 'a' => "Oui, 24h/24 et 7j/7. En attendant, n'actionnez plus la chasse d'eau et ne versez pas de déboucheur chimique."],
            ['q' => "Qui paie le débouchage en location ?", 'a' => "L'entretien courant des évacuations du logement relève en principe du locataire. Si l'engorgement vient d'un défaut de la canalisation ou d'une partie commune, il revient au propriétaire ou à la copropriété. L'inspection caméra permet de trancher."],
            ['q' => "Pourquoi ma canalisation se rebouche-t-elle régulièrement ?", 'a' => "Les causes les plus fréquentes sont les dépôts de graisse et de tartre, une pente insuffisante ou un défaut de la conduite. Une inspection par caméra permet d'identifier la cause et de proposer une solution durable."],
        ],
        'related' => ['plomberie', 'fuite'],
    ],

    // ------------------------------------------------------------------- CHAUFFAGE
    'chauffage' => [
        'slug'  => 'depannage-chauffage-montpellier',
        'nav'   => 'Chauffage',
        'icon'  => 'flame',
        'card'  => "Chaudière, pompe à chaleur, radiateurs, eau chaude : dépannage, entretien annuel et désembouage.",
        'title' => "Dépannage chauffage Montpellier – chaudière, PAC | Multitech34",
        'description' => "Dépannage chauffage à Montpellier : chaudière gaz, pompe à chaleur, radiateurs, eau chaude. RGE QualiPAC. Entretien chaudière {{prix:entretien_chaudiere}} avec attestation.",
        'h1'    => "Dépannage chauffage à Montpellier : chaudière, pompe à chaleur, eau chaude",
        'lead'  => "Plus de chauffage ni d'eau chaude ? Nous dépannons chaudières gaz, pompes à chaleur et réseaux de radiateurs à Montpellier et alentours, et nous en assurons l'entretien obligatoire. Entreprise qualifiée RGE QualiPAC.",
        'urgent' => [
            "Chaudière en panne ou en sécurité",
            "Plus d'eau chaude",
            "Radiateurs froids ou qui chauffent mal",
            "Pompe à chaleur en défaut",
            "Fuite sur le circuit de chauffage",
            "Pression qui chute, bruits dans l'installation",
        ],
        'sections' => [
            [
                'h2' => "Diagnostic et remise en chauffe",
                'html' => <<<'HTML'
<p>Nous lisons le code défaut, nous contrôlons pression, circulation, combustion et organes de sécurité, puis nous réparons : circulateur, vase d'expansion, vanne trois voies, sonde, soupape, purgeur, thermostat. Si une pièce doit être commandée, nous cherchons une solution provisoire pour ne pas vous laisser sans chauffage.</p>
<p>Quand l'appareil est en fin de vie, nous chiffrons son remplacement : chaudière à condensation ou <strong>pompe à chaleur</strong>. Notre qualification <strong>RGE QualiPAC</strong> est celle exigée pour que l'installation d'une pompe à chaleur ouvre droit aux aides à la rénovation énergétique.</p>
HTML,
            ],
            [
                'h2' => "Entretien annuel : obligatoire, et utile",
                'html' => <<<'HTML'
<p>L'entretien d'une chaudière est obligatoire chaque année ; celui d'une pompe à chaleur ou d'une climatisation de 4 à 70 kW, tous les deux ans. Nous réalisons la visite, les contrôles et le nettoyage, et nous remettons l'<strong>attestation d'entretien</strong> à conserver pour l'assurance et le bailleur. Chaudière gaz : {{prix:entretien_chaudiere}} ; pompe à chaleur air-eau : {{prix:entretien_pac}}.</p>
<p>Notre guide détaille <a href="/guides/entretien-chaudiere-climatisation-obligations">les obligations d'entretien du bailleur et du locataire</a>.</p>
HTML,
            ],
            [
                'h2' => "Désembouage : quand les radiateurs chauffent mal",
                'html' => <<<'HTML'
<p>Des radiateurs chauds en haut et froids en bas, une chaudière bruyante, une facture qui grimpe : le circuit est probablement chargé de boues. Le <strong>désembouage hydrodynamique</strong> nettoie le réseau et les émetteurs, puis nous protégeons l'installation par un traitement adapté. Le confort revient et la chaudière ou la pompe à chaleur travaille moins.</p>
HTML,
            ],
        ],
        'pro' => [
            'h2' => "Bailleurs et gestionnaires : un parc d'appareils suivi",
            'html' => <<<'HTML'
<p>Nous planifions les entretiens annuels de vos logements, nous prenons les rendez-vous avec les locataires et nous vous transmettons les attestations, lot par lot. En cas de panne en cours d'année, vos locataires disposent d'un numéro direct. Voir notre offre <a href="/professionnels/bailleurs-gestion-locative">bailleurs et gestion locative</a>.</p>
HTML,
        ],
        'prices' => ['depannage', 'entretien_chaudiere', 'entretien_pac'],
        'faq' => [
            ['q' => "Dépannez-vous toutes les marques de chaudières ?", 'a' => "Nous intervenons sur les principales marques de chaudières gaz et de pompes à chaleur. Indiquez-nous la marque et le modèle au téléphone : nous vous dirons tout de suite si nous pouvons intervenir."],
            ['q' => "L'entretien de la chaudière est-il à la charge du locataire ?", 'a' => "Oui, sauf clause contraire du bail : l'entretien annuel fait partie des charges d'entretien courant du locataire. Le remplacement de l'appareil reste à la charge du propriétaire."],
            ['q' => "Qu'est-ce que la qualification RGE QualiPAC ?", 'a' => "C'est la qualification « Reconnu garant de l'environnement » des installateurs de pompes à chaleur. Faire appel à une entreprise RGE est une condition pour obtenir les aides publiques à la rénovation énergétique."],
            ['q' => "Intervenez-vous en urgence l'hiver ?", 'a' => "Oui, les pannes de chauffage et d'eau chaude sont traitées 24h/24 et 7j/7, avec une priorité pour les logements occupés par des personnes fragiles."],
        ],
        'related' => ['climatisation', 'plomberie', 'electricite'],
    ],

    // --------------------------------------------------------------- CLIMATISATION
    'climatisation' => [
        'slug'  => 'depannage-climatisation-montpellier',
        'nav'   => 'Climatisation',
        'icon'  => 'snow',
        'card'  => "Clim qui ne refroidit plus, qui fuit ou qui sent mauvais : dépannage, entretien et désinfection.",
        'title' => "Dépannage climatisation Montpellier | Multitech34",
        'description' => "Dépannage et entretien de climatisation à Montpellier et sur le littoral. Attestation de capacité fluides. Entretien {{prix:entretien_clim}}, avec désinfection {{prix:hygiene}}.",
        'h1'    => "Dépannage et entretien de climatisation à Montpellier",
        'lead'  => "Une climatisation qui ne refroidit plus en plein mois de juillet, qui goutte ou qui sent le renfermé : nous dépannons, entretenons et installons les climatisations réversibles à Montpellier et sur le littoral. Entreprise titulaire de l'attestation de capacité pour les fluides frigorigènes.",
        'urgent' => [
            "Climatisation qui ne refroidit ou ne chauffe plus",
            "Unité intérieure qui coule",
            "Mauvaises odeurs au démarrage",
            "Code erreur, clignotement, arrêt intempestif",
            "Unité extérieure bruyante ou givrée",
            "Remise en service avant l'été",
        ],
        'sections' => [
            [
                'h2' => "Les pannes de climatisation que nous traitons",
                'html' => <<<'HTML'
<p>Manque de fluide, évacuation des condensats bouchée, carte électronique, sonde, ventilateur, compresseur : nous posons un diagnostic complet avant toute recharge. Une clim qui manque de gaz a une fuite ; la recharger sans la trouver, c'est payer deux fois. La manipulation des fluides frigorigènes est réservée aux entreprises titulaires d'une <strong>attestation de capacité</strong> : c'est notre cas.</p>
HTML,
            ],
            [
                'h2' => "Entretien et désinfection",
                'html' => <<<'HTML'
<p>Un entretien régulier maintient les performances, limite la consommation et évite les pannes en pleine chaleur. Il est obligatoire tous les deux ans pour les appareils de 4 à 70 kW. Notre visite d'entretien est à <strong>{{prix:entretien_clim}}</strong> pour une unité intérieure, puis {{prix:clim_unite}} par unité supplémentaire.</p>
<p>Le <strong>forfait Hygiène+ à {{prix:hygiene}}</strong> réunit l'entretien, le nettoyage en profondeur et la désinfection de l'unité : filtres, batterie, bac à condensats. Recommandé en cas d'odeurs, d'allergies ou dans un logement remis en location.</p>
HTML,
            ],
            [
                'h2' => "Bord de mer : des unités protégées contre la corrosion",
                'html' => <<<'HTML'
<p>À Palavas-les-Flots, La Grande-Motte, Carnon ou au Grau-du-Roi, l'air salin attaque les ailettes des unités extérieures. Pour les installations neuves, nous privilégions des unités à échangeur traité anti-corrosion (type Blue Fin) et des emplacements abrités ; pour l'existant, un rinçage et un contrôle réguliers prolongent nettement la durée de vie.</p>
HTML,
            ],
        ],
        'pro' => [
            'h2' => "Résidences, bureaux et locations saisonnières",
            'html' => <<<'HTML'
<p>Nous assurons l'entretien programmé des climatisations d'un parc de logements ou de locaux, avec attestation par appareil, et la remise en service avant la saison pour les locations de vacances. Les demandes d'intervention de vos occupants sont traitées en direct. Voir nos offres pour les <a href="/professionnels/agences-immobilieres">agences immobilières</a> et notre <a href="/professionnels/contrat-astreinte-multitechnique">contrat de maintenance</a>.</p>
HTML,
        ],
        'prices' => ['entretien_clim', 'clim_unite', 'hygiene'],
        'faq' => [
            ['q' => "Ma climatisation coule à l'intérieur, est-ce grave ?", 'a' => "C'est le plus souvent une évacuation des condensats bouchée ou un bac encrassé. Arrêtez l'appareil pour éviter un dégât des eaux et appelez-nous : la réparation est généralement rapide."],
            ['q' => "L'entretien d'une climatisation est-il obligatoire ?", 'a' => "Oui pour les systèmes thermodynamiques de 4 à 70 kW, pompes à chaleur et climatisations réversibles comprises : un entretien par un professionnel est requis tous les deux ans. Pour les appareils plus petits, il reste vivement recommandé."],
            ['q' => "Pouvez-vous recharger ma clim en gaz ?", 'a' => "Oui, nous sommes habilités à manipuler les fluides frigorigènes. Nous recherchons d'abord la fuite : une recharge sans réparation ne tient pas."],
            ['q' => "Installez-vous des climatisations ?", 'a' => "Oui : monosplit, multisplit et gainable, avec étude de dimensionnement. Le devis d'installation est gratuit."],
        ],
        'related' => ['chauffage', 'electricite'],
    ],

    // ----------------------------------------------------------------- ÉLECTRICITÉ
    'electricite' => [
        'slug'  => 'depannage-electricite-montpellier',
        'nav'   => 'Électricité',
        'icon'  => 'bolt',
        'card'  => "Panne de courant, disjoncteur qui saute, tableau ou prise défectueuse : recherche de panne et mise en sécurité.",
        'title' => "Dépannage électricité Montpellier 24h/24 | Multitech34",
        'description' => "Dépannage électrique à Montpellier et alentours : panne de courant, disjoncteur qui saute, tableau, prises. 24h/24. Recherche de panne {{prix:depannage}}.",
        'h1'    => "Dépannage électricité à Montpellier",
        'lead'  => "Plus de courant dans une partie du logement, un disjoncteur qui saute sans raison, une prise qui chauffe : nous recherchons la panne, nous mettons l'installation en sécurité et nous réparons. Y compris quand l'origine est un dégât des eaux.",
        'urgent' => [
            "Panne de courant totale ou partielle",
            "Disjoncteur ou différentiel qui saute",
            "Prise ou interrupteur qui chauffe, odeur de brûlé",
            "Tableau électrique défaillant",
            "Chauffe-eau ou radiateur électrique hors service",
            "Installation touchée par une fuite d'eau",
        ],
        'sections' => [
            [
                'h2' => "Recherche de panne et mise en sécurité",
                'html' => <<<'HTML'
<p>Nous commençons par isoler le circuit en défaut, à l'aide de mesures d'isolement et de continuité, pour rétablir le courant sur le reste de l'installation. La cause identifiée — appareil défectueux, câble abîmé, connexion desserrée, humidité —, nous réparons ou nous remplaçons l'élément en cause : disjoncteur, interrupteur différentiel, prise, interrupteur, portion de circuit.</p>
<p><strong>Un doute sur la sécurité ?</strong> Odeur de brûlé, traces noires, picotements au toucher d'un appareil : coupez le disjoncteur général et appelez-nous.</p>
HTML,
            ],
            [
                'h2' => "L'atout du multitechnique : eau et électricité ensemble",
                'html' => <<<'HTML'
<p>Beaucoup de pannes électriques ont une origine qui n'est pas électrique : un chauffe-eau qui fuit sur son thermostat, une infiltration dans une gaine, une climatisation dont les condensats débordent. Parce que nous intervenons sur l'<a href="/depannage-plomberie-montpellier">eau</a>, le <a href="/depannage-chauffage-montpellier">chauffage</a> et l'électricité, nous traitons la cause et la conséquence dans la même visite, sans renvoyer vers un autre corps de métier.</p>
HTML,
            ],
            [
                'h2' => "Combien coûte un dépannage électrique ?",
                'html' => <<<'HTML'
<p>Le déplacement et la recherche de panne sont couverts par notre <strong>forfait à {{prix:depannage}}</strong>. La réparation est chiffrée sur place avant d'être réalisée : comptez à partir de {{prix:disjoncteur}} pour un disjoncteur remplacé, à partir de {{prix:differentiel}} pour un interrupteur différentiel, et les travaux plus importants (remplacement de tableau, reprise de circuits) font l'objet d'un devis gratuit. Voir nos <a href="/tarifs">tarifs</a>.</p>
HTML,
        ],
        ],
        'pro' => [
            'h2' => "Logements en gestion et parties communes",
            'html' => <<<'HTML'
<p>Éclairage de parties communes, minuterie, prise ou tableau défectueux signalés par un locataire, vérification avant une remise en location : nous intervenons sur demande ou dans le cadre d'un contrat, avec compte rendu photo à chaque passage. Voir notre offre <a href="/professionnels/agences-immobilieres">agences immobilières</a>.</p>
HTML,
        ],
        'prices' => ['depannage', 'disjoncteur', 'differentiel'],
        'faq' => [
            ['q' => "Mon disjoncteur saute sans arrêt, que faire ?", 'a' => "Débranchez tous les appareils, réenclenchez, puis rebranchez-les un par un pour repérer celui qui provoque la coupure. Si le disjoncteur saute encore à vide, le défaut vient de l'installation : n'insistez pas et faites intervenir un professionnel."],
            ['q' => "Intervenez-vous après un dégât des eaux ?", 'a' => "Oui. Nous vérifions les circuits touchés, nous isolons ceux qui présentent un défaut et nous remettons le reste sous tension en sécurité. Nous pouvons traiter la fuite dans la même intervention."],
            ['q' => "Faites-vous de la rénovation électrique complète ?", 'a' => "Notre cœur de métier est le dépannage, la mise en sécurité et les travaux courants. Pour une rénovation lourde, nous étudions la demande au cas par cas et nous vous le disons clairement si le chantier dépasse notre périmètre."],
        ],
        'related' => ['plomberie', 'chauffage', 'travaux'],
    ],

    // --------------------------------------------------- TRAVAUX APRÈS DÉGÂT DES EAUX
    'travaux' => [
        'slug'  => 'travaux-apres-degat-des-eaux-montpellier',
        'nav'   => 'Travaux après sinistre',
        'icon'  => 'hammer',
        'card'  => "Placo, peinture, carrelage : remise en état après dégât des eaux, par l'entreprise qui a réparé la fuite.",
        'title' => "Travaux après dégât des eaux Montpellier | Multitech34",
        'description' => "Remise en état après dégât des eaux à Montpellier : placo, peinture, carrelage, plomberie, électricité. Un seul interlocuteur, devis détaillé pour l'assurance.",
        'h1'    => "Travaux de remise en état après dégât des eaux à Montpellier",
        'lead'  => "La fuite est réparée, restent le plafond taché, la cloison gondolée et le sol abîmé. Nous prenons en charge la remise en état complète : un seul intervenant, de la recherche de fuite à la dernière couche de peinture.",
        'urgent' => [
            "Plafond ou cloison en plaque de plâtre à reprendre",
            "Peintures tachées ou cloquées",
            "Carrelage ou faïence à déposer et reposer",
            "Trappe de visite à créer ou à refermer",
            "Circuits électriques touchés par l'eau",
            "Logement à remettre en location après sinistre",
        ],
        'sections' => [
            [
                'h2' => "Un seul interlocuteur du diagnostic aux finitions",
                'html' => <<<'HTML'
<p>Après un dégât des eaux, on enchaîne habituellement plombier, plaquiste, peintre et électricien — et autant de rendez-vous à caler. Nous regroupons ces étapes : <a href="/recherche-de-fuite-montpellier">recherche de fuite</a>, réparation, contrôle de l'installation électrique, puis reprise des supports une fois le séchage constaté.</p>
<ul>
<li>Dépose et remplacement des plaques de plâtre et isolants détériorés.</li>
<li>Enduits, sous-couches et peintures.</li>
<li>Reprise de carrelage, faïence, joints et plinthes.</li>
<li>Remise en état des évacuations, alimentations et appareillages électriques.</li>
</ul>
HTML,
            ],
            [
                'h2' => "Un devis construit pour l'assurance",
                'html' => <<<'HTML'
<p>Notre <strong>devis gratuit</strong> distingue chaque poste (recherche de fuite, réparation de la cause, remise en état des embellissements) : c'est la présentation attendue par les assureurs et les experts. Nous y joignons les photos des dommages. Nous pouvons être présents lors du passage de l'expert si vous le souhaitez.</p>
<p>Un conseil : ne refaites pas les peintures trop tôt. Tant que le support n'est pas sec, les taches reviennent. Nous contrôlons l'humidité avant d'engager les finitions.</p>
HTML,
            ],
        ],
        'pro' => [
            'h2' => "Gestionnaires : un logement reloué plus vite",
            'html' => <<<'HTML'
<p>Chaque semaine de vacance après un sinistre est un loyer perdu. Nous chiffrons rapidement, nous coordonnons les accès avec l'occupant ou l'agence et nous livrons un logement prêt à relouer, compte rendu photo à l'appui. Voir aussi notre service de <a href="/professionnels/remise-en-etat-logement">remise en état entre deux locataires</a>.</p>
HTML,
        ],
        'prices' => ['fuite', 'devis'],
        'faq' => [
            ['q' => "Combien de temps faut-il attendre avant de repeindre après un dégât des eaux ?", 'a' => "Jusqu'à ce que le support soit sec en profondeur, ce qui peut prendre de quelques semaines à plusieurs mois selon l'ampleur du sinistre et le matériau. Nous mesurons l'humidité avant de lancer les finitions."],
            ['q' => "Le devis est-il gratuit ?", 'a' => "Oui, le devis de remise en état est gratuit et sans engagement. Il est détaillé poste par poste pour être transmis à votre assureur."],
            ['q' => "Travaillez-vous avec les assurances ?", 'a' => "Nous fournissons les documents que demandent les assureurs — rapport de recherche de fuite, photos, devis détaillé, facture — et nous pouvons échanger avec l'expert. L'indemnisation reste décidée par votre assureur."],
        ],
        'related' => ['fuite', 'plomberie', 'electricite'],
    ],
];
