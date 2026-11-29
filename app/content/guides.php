<?php
/**
 * Guides pratiques — URL publique : /guides/{slug}
 *
 * Contenu informatif : il répond aux questions que se posent les syndics,
 * les bailleurs et les particuliers avant d'appeler un dépanneur.
 * Les seuls prix cités sont ceux de app/config.php.
 */
return [

    // -------------------------------------------------------------------------
    'degat-des-eaux-copropriete-qui-fait-quoi' => [
        'title'       => 'Dégât des eaux en copropriété : qui fait quoi, qui paie ?',
        'description' => 'Dégât des eaux en copropriété : qui déclare, qui fait rechercher la fuite et qui paie selon la convention IRSI. Le guide pour syndics et gestionnaires.',
        'h1'          => 'Dégât des eaux en copropriété : qui déclare, qui cherche la fuite, qui paie ?',
        'date'        => '2026-11-29',
        'audience'    => 'pros',
        'read'        => '6 min',
        'lead'        => 'Chaque occupant touché déclare le sinistre à son propre assureur, et le syndic déclare à l\'assureur de l\'immeuble dès que les parties communes sont concernées. Jusqu\'à 5 000 € HT de dommages par local, la convention IRSI désigne un assureur gestionnaire qui pilote le dossier. La priorité reste la même pour tous : arrêter la fuite et en établir l\'origine par écrit.',
        'summary'     => [
            'Chacun déclare à son assureur dans les 5 jours ouvrés : occupant, copropriétaire non occupant, et syndic pour les parties communes.',
            'La convention IRSI s\'applique aux dégâts des eaux jusqu\'à 5 000 € HT de dommages matériels par local sinistré.',
            'Un assureur gestionnaire, en général celui de l\'occupant du local sinistré, pilote le dossier.',
            'Le syndic peut faire exécuter sans attendre les mesures urgentes nécessaires à la sauvegarde de l\'immeuble.',
            'Un rapport de recherche de fuite précis, avec photos, accélère la décision des assureurs.',
        ],
        'sections'    => [
            [
                'h2'   => 'Qui doit déclarer un dégât des eaux en copropriété ?',
                'html' => <<<'HTML'
<p>Toute personne qui subit ou cause des dommages prévient <strong>son propre assureur</strong>. Le Code des assurances laisse en principe cinq jours ouvrés à partir du moment où l'on a connaissance du sinistre.</p>
<ul>
<li><strong>L'occupant</strong> (propriétaire ou locataire) déclare à son assurance habitation.</li>
<li><strong>Le copropriétaire bailleur</strong> déclare à son assurance propriétaire non occupant.</li>
<li><strong>Le syndic</strong> déclare à l'assureur de l'immeuble dès que des parties communes sont touchées, ou susceptibles d'être à l'origine de la fuite.</li>
</ul>
<p>Le <strong>constat amiable dégât des eaux</strong> n'est pas obligatoire, mais il fait gagner du temps. Il réunit sur un même document les coordonnées, les assureurs et la description des faits. Chaque partie en garde un exemplaire signé.</p>
HTML,
            ],
            [
                'h2'   => 'Qu\'est-ce que la convention IRSI et quand s\'applique-t-elle ?',
                'html' => <<<'HTML'
<p>La convention IRSI (Indemnisation et Recours des Sinistres Immeuble) est un accord entre assureurs. Elle s'applique aux dégâts des eaux et aux incendies dont les dommages matériels ne dépassent pas <strong>5 000 € HT par local sinistré</strong>. Elle désigne un <strong>assureur gestionnaire</strong> : en général celui de l'occupant du local touché. Si le logement est vacant ou loué meublé, c'est le plus souvent l'assureur du copropriétaire.</p>
<table>
<thead><tr><th>Dommages par local</th><th>Qui gère le dossier ?</th><th>Recours entre assureurs</th></tr></thead>
<tbody>
<tr><td>Tranche 1 : jusqu'à 1 600 € HT</td><td>L'assureur gestionnaire évalue et indemnise</td><td>Pas de recours, sauf exceptions prévues par la convention</td></tr>
<tr><td>Tranche 2 : de 1 600 à 5 000 € HT</td><td>L'assureur gestionnaire organise une expertise unique pour toutes les parties</td><td>Recours possible selon les règles de la convention</td></tr>
<tr><td>Au-delà de 5 000 € HT</td><td>Hors IRSI : d'autres règles s'appliquent</td><td>Selon les responsabilités</td></tr>
</tbody>
</table>
<p>Ces informations sont générales : vérifiez votre contrat d'assurance et le règlement de copropriété, ou interrogez l'assureur de l'immeuble.</p>
HTML,
            ],
            [
                'h2'   => 'Qui fait rechercher la fuite et qui paie cette recherche ?',
                'html' => <<<'HTML'
<p>Tout dépend de l'endroit où la fuite prend naissance. Le règlement de copropriété fixe la frontière entre parties communes et parties privatives. En pratique :</p>
<ul>
<li><strong>Parties communes</strong> (colonne montante, descente d'eaux usées, toiture) : le syndic mandate la recherche, pour le compte du syndicat des copropriétaires.</li>
<li><strong>Parties privatives</strong> (alimentation d'un logement, joints, appareil sanitaire) : l'occupant ou le copropriétaire fait intervenir, en lien avec son assureur.</li>
<li><strong>Origine inconnue</strong> : c'est le cas le plus fréquent. Il faut alors accéder à plusieurs lots, et la coordination du syndic fait gagner des jours.</li>
</ul>
<p>La convention IRSI encadre aussi la prise en charge des frais de recherche de fuite. Les modalités varient selon la personne qui commande la recherche et selon les garanties souscrites. Demandez l'accord de l'assureur concerné avant d'engager des frais importants, sauf urgence.</p>
<p>Notre <a href="/recherche-de-fuite-montpellier">recherche de fuite non destructive</a> est facturée {{prix:fuite}} avec caméra thermique, écoute acoustique et rapport pour l'assurance ; une recherche simple est à {{prix:fuite_simple}}.</p>
HTML,
            ],
            [
                'h2'   => 'Que peut faire le syndic en urgence, sans attendre l\'assemblée générale ?',
                'html' => <<<'HTML'
<p>La loi du 10 juillet 1965 charge le syndic de pourvoir à la conservation de l'immeuble. En cas d'urgence, il peut faire exécuter de sa propre initiative les travaux nécessaires à sa sauvegarde, puis en informer les copropriétaires.</p>
<p>Concrètement, face à une fuite active :</p>
<ol>
<li>faire couper l'eau sur la colonne ou le lot concerné ;</li>
<li>faire sécuriser l'électricité si l'eau atteint des parties communes ;</li>
<li>mandater un dépannage et une recherche de fuite ;</li>
<li>conserver les photos et le compte rendu pour les assureurs.</li>
</ol>
<p>Nous intervenons 24h/24 et 7j/7 pour les <a href="/professionnels/syndic-copropriete">syndics de copropriété</a> de Montpellier, Lattes et des communes voisines, avec un interlocuteur unique.</p>
HTML,
            ],
            [
                'h2'   => 'Que doit contenir un bon rapport de recherche de fuite ?',
                'html' => <<<'HTML'
<p>Un rapport flou retarde l'indemnisation. Un rapport utile contient au minimum :</p>
<ul>
<li>la date, l'adresse, les lots visités et les personnes présentes ;</li>
<li>les méthodes employées : caméra thermique, écoute acoustique, mise en pression, colorant, inspection caméra ;</li>
<li><strong>la localisation précise de la fuite</strong> et sa cause probable ;</li>
<li>la nature de l'élément en cause, commun ou privatif, sous réserve du règlement de copropriété ;</li>
<li>des photos datées, avant et après ;</li>
<li>les mesures conservatoires prises et les réparations à prévoir.</li>
</ul>
<p>Une fois la fuite réparée et les supports secs, nous pouvons aussi assurer les <a href="/travaux-apres-degat-des-eaux-montpellier">travaux de remise en état après dégât des eaux</a>.</p>
HTML,
            ],
        ],
        'faq'         => [
            [
                'q' => 'Le syndic doit-il déclarer le sinistre si la fuite vient d\'un appartement ?',
                'a' => 'Si des parties communes sont endommagées, oui : le syndic déclare à l\'assureur de l\'immeuble, même lorsque la fuite vient d\'un lot privatif. Si seuls des lots privatifs sont touchés, chaque occupant déclare à son propre assureur.',
            ],
            [
                'q' => 'Le constat amiable dégât des eaux est-il obligatoire ?',
                'a' => 'Non. Il reste vivement conseillé, car il rassemble sur un seul document les coordonnées, les assureurs et les circonstances. Chaque partie transmet ensuite son exemplaire à son assureur.',
            ],
            [
                'q' => 'Que se passe-t-il si les dommages dépassent 5 000 € HT ?',
                'a' => 'La convention IRSI ne s\'applique plus au local concerné. Le dossier est alors traité selon d\'autres règles, généralement avec une expertise et une recherche des responsabilités. Votre assureur vous indique la marche à suivre.',
            ],
            [
                'q' => 'Faut-il attendre l\'expert avant de réparer la fuite ?',
                'a' => 'Non pour l\'arrêt de la fuite : les mesures conservatoires limitent les dégâts et sont attendues de chacun. Prenez des photos avant intervention et conservez les pièces remplacées. Pour les travaux de remise en état, attendez en revanche l\'accord de l\'assureur.',
            ],
        ],
        'related'     => ['fuite', 'travaux', 'pro:syndic'],
    ],

    // -------------------------------------------------------------------------
    'entretien-chaudiere-climatisation-obligations' => [
        'title'       => 'Entretien chaudière et climatisation : obligations, qui paie ?',
        'description' => 'Chaudière chaque année, climatisation et pompe à chaleur tous les 2 ans : ce que disent les textes sur l\'entretien et qui paie, bailleur ou locataire.',
        'h1'          => 'Entretien de la chaudière et de la climatisation : obligations du bailleur et du locataire',
        'date'        => '2026-11-29',
        'audience'    => 'pros',
        'read'        => '6 min',
        'lead'        => 'La chaudière doit être entretenue chaque année. La climatisation et la pompe à chaleur doivent l\'être tous les deux ans dès que leur puissance atteint 4 kW. Dans un logement loué, l\'entretien courant revient au locataire, sauf clause contraire du bail, et le remplacement de l\'appareil revient au bailleur.',
        'summary'     => [
            'Chaudière de 4 à 400 kW : entretien obligatoire chaque année (décret n° 2009-649).',
            'Climatisation et pompe à chaleur de 4 à 70 kW : entretien obligatoire tous les deux ans (décret n° 2020-912).',
            'L\'attestation d\'entretien est remise dans les 15 jours qui suivent la visite.',
            'L\'entretien courant est à la charge du locataire, sauf clause contraire du bail.',
            'Le remplacement d\'un appareil vétuste est à la charge du bailleur.',
        ],
        'sections'    => [
            [
                'h2'   => 'L\'entretien de la chaudière est-il obligatoire chaque année ?',
                'html' => <<<'HTML'
<p>Oui. Le décret n° 2009-649 du 9 juin 2009 impose un <strong>entretien annuel</strong> pour toutes les chaudières dont la puissance est comprise entre 4 et 400 kW, quel que soit le combustible : gaz, fioul, bois.</p>
<p>La visite est réalisée par un professionnel qualifié. Elle comprend la vérification de l'appareil, son nettoyage et son réglage si nécessaire, ainsi que la mesure du monoxyde de carbone dans l'air ambiant pour les chaudières concernées. Le professionnel donne aussi des conseils de bon usage.</p>
<p>Il remet une <strong>attestation d'entretien</strong> dans les 15 jours qui suivent la visite. Conservez-la au moins deux ans : l'assureur ou le bailleur peut la demander.</p>
HTML,
            ],
            [
                'h2'   => 'Faut-il faire entretenir une climatisation ou une pompe à chaleur ?',
                'html' => <<<'HTML'
<p>Oui, depuis le décret n° 2020-912 du 28 juillet 2020. Les systèmes thermodynamiques dont la puissance nominale est comprise entre <strong>4 et 70 kW</strong> doivent être entretenus <strong>tous les deux ans</strong>. Cela vise les pompes à chaleur et les climatisations, réversibles ou non.</p>
<p>La visite comprend la vérification du système, un contrôle d'étanchéité du circuit de fluide frigorigène lorsqu'il est requis, les réglages et des conseils d'utilisation. Une attestation est remise, comme pour la chaudière.</p>
<p>En dessous de 4 kW, il n'y a pas d'obligation réglementaire. Un nettoyage régulier des filtres et des unités reste recommandé pour l'hygiène et la consommation. Pour une panne ou une visite, voyez notre page <a href="/depannage-climatisation-montpellier">dépannage climatisation à Montpellier</a>.</p>
HTML,
            ],
            [
                'h2'   => 'Qui paie l\'entretien : le bailleur ou le locataire ?',
                'html' => <<<'HTML'
<p>Le décret n° 87-712 du 26 août 1987 range l'entretien courant des équipements parmi les réparations locatives. Pour une chaudière individuelle, l'entretien annuel est réalisé à l'initiative de l'occupant, <strong>sauf si le bail prévoit autre chose</strong>.</p>
<table>
<thead><tr><th>Situation</th><th>En règle générale, à la charge de</th></tr></thead>
<tbody>
<tr><td>Entretien annuel d'une chaudière individuelle</td><td>Locataire (sauf clause contraire du bail)</td></tr>
<tr><td>Entretien d'une climatisation ou d'une pompe à chaleur individuelle</td><td>Locataire (sauf clause contraire du bail)</td></tr>
<tr><td>Menues réparations et petites pièces listées par le décret</td><td>Locataire</td></tr>
<tr><td>Remplacement de l'appareil vétuste ou grosse réparation</td><td>Bailleur</td></tr>
<tr><td>Chaudière collective de l'immeuble</td><td>Propriétaire ou syndicat des copropriétaires ; coût récupérable dans les charges selon les règles applicables</td></tr>
</tbody>
</table>
<p>Certains bailleurs souscrivent eux-mêmes un contrat d'entretien pour être sûrs que la visite est faite. La répartition du coût doit alors respecter le bail et la réglementation sur les charges récupérables.</p>
<p>Ces informations sont générales : vérifiez votre bail et votre contrat d'assurance.</p>
HTML,
            ],
            [
                'h2'   => 'Que risque-t-on si l\'entretien n\'est pas fait ?',
                'html' => <<<'HTML'
<p>Au-delà de l'obligation elle-même, les conséquences sont très concrètes :</p>
<ul>
<li><strong>Sécurité</strong> : une chaudière mal réglée peut produire du monoxyde de carbone, un gaz inodore et mortel.</li>
<li><strong>Assurance</strong> : après un sinistre, l'assureur peut demander l'attestation. Selon le contrat, son absence peut compliquer l'indemnisation.</li>
<li><strong>Location</strong> : le bailleur peut réclamer l'attestation au locataire. Un défaut d'entretien peut justifier une retenue sur le dépôt de garantie si l'appareil est dégradé.</li>
<li><strong>Pannes</strong> : un appareil encrassé consomme plus et tombe plus souvent en panne, en général au premier froid.</li>
</ul>
<p>En cas d'arrêt de l'appareil, notre <a href="/depannage-chauffage-montpellier">dépannage chauffage</a> est disponible 24h/24 et 7j/7.</p>
HTML,
            ],
            [
                'h2'   => 'Quand faut-il un contrôle d\'étanchéité des fluides frigorigènes ?',
                'html' => <<<'HTML'
<p>La réglementation européenne sur les gaz fluorés impose un contrôle périodique d'étanchéité aux équipements dont la charge en fluide atteint <strong>5 tonnes équivalent CO2</strong>. La fréquence augmente avec la charge. Certains équipements hermétiquement scellés bénéficient d'un seuil plus élevé.</p>
<p>Ce contrôle, comme toute intervention sur le circuit frigorifique, est réservé aux entreprises titulaires d'une <strong>attestation de capacité</strong>. Multitech34 en est titulaire.</p>
<p>La charge et le type de fluide figurent sur la plaque signalétique de l'unité extérieure. En cas de doute, nous vérifions lors de la visite.</p>
HTML,
            ],
            [
                'h2'   => 'Comment gérer l\'entretien d\'un parc de logements loués ?',
                'html' => <<<'HTML'
<p>Pour un bailleur ou une agence, la difficulté n'est pas technique. Elle est administrative : relancer les locataires, récupérer les attestations, suivre les dates.</p>
<p>Un contrat d'entretien groupé règle ce point. Nous planifions les visites, prenons rendez-vous avec les occupants et transmettons les attestations au gestionnaire. L'entretien d'une chaudière gaz est à {{prix:entretien_chaudiere}}, celui d'une climatisation à {{prix:entretien_clim}} pour une unité.</p>
<p>Voyez notre offre pour les <a href="/professionnels/bailleurs-gestion-locative">bailleurs et la gestion locative</a>, ou <a href="/contact">demandez un devis</a> pour votre parc.</p>
HTML,
            ],
        ],
        'faq'         => [
            [
                'q' => 'Le locataire doit-il fournir l\'attestation d\'entretien au bailleur ?',
                'a' => 'Le bailleur peut la demander, et beaucoup de baux le prévoient chaque année. Le locataire a tout intérêt à la conserver : elle prouve que l\'entretien courant a bien été fait, notamment lors de l\'état des lieux de sortie.',
            ],
            [
                'q' => 'Une climatisation réversible est-elle concernée par l\'entretien tous les deux ans ?',
                'a' => 'Oui si sa puissance nominale est comprise entre 4 et 70 kW : une climatisation réversible est une pompe à chaleur air-air, visée par le décret n° 2020-912. La puissance figure sur la plaque signalétique et la notice de l\'appareil.',
            ],
            [
                'q' => 'Qui paie le remplacement d\'une chaudière en panne dans un logement loué ?',
                'a' => 'En règle générale le bailleur, lorsque la panne vient de la vétusté ou d\'un vice de l\'appareil. Si la panne résulte d\'un défaut d\'entretien ou d\'une mauvaise utilisation par le locataire, sa responsabilité peut être recherchée.',
            ],
            [
                'q' => 'Combien coûte l\'entretien d\'une chaudière ou d\'une climatisation ?',
                'a' => 'Chez Multitech34, l\'entretien d\'une chaudière gaz est à {{prix:entretien_chaudiere}} et celui d\'une climatisation à {{prix:entretien_clim}} pour une unité, attestation d\'entretien comprise. Le tarif exact dépend du type et du nombre d\'appareils.',
            ],
        ],
        'related'     => ['chauffage', 'climatisation', 'pro:bailleur'],
    ],

    // -------------------------------------------------------------------------
    'fuite-d-eau-que-faire-en-attendant-le-plombier' => [
        'title'       => 'Fuite d\'eau : que faire en attendant le plombier ?',
        'description' => 'Fuite d\'eau chez vous ? Coupez l\'eau, sécurisez l\'électricité, prenez des photos, prévenez voisins et assureur. Les bons gestes en attendant le plombier.',
        'h1'          => 'Fuite d\'eau : que faire en attendant le plombier ?',
        'date'        => '2026-11-29',
        'audience'    => 'particuliers',
        'read'        => '5 min',
        'lead'        => 'Coupez l\'eau au robinet d\'arrêt général, coupez l\'électricité si l\'eau approche des prises, puis prenez des photos. Prévenez ensuite vos voisins, votre propriétaire ou le syndic, et déclarez le sinistre à votre assureur dans les cinq jours ouvrés. Ces gestes prennent dix minutes et limitent fortement les dégâts.',
        'summary'     => [
            'Fermez le robinet d\'arrêt général, situé près du compteur d\'eau.',
            'Coupez le courant au tableau si l\'eau touche des prises, des luminaires ou des appareils.',
            'Photographiez la fuite et les dégâts avant de nettoyer.',
            'Prévenez le voisin du dessous, le propriétaire ou le syndic.',
            'Déclarez le dégât des eaux à votre assureur dans les 5 jours ouvrés.',
        ],
        'sections'    => [
            [
                'h2'   => 'Comment couper l\'eau en cas de fuite ?',
                'html' => <<<'HTML'
<p>Cherchez le <strong>robinet d'arrêt général</strong>. Il se trouve près du compteur d'eau : sous l'évier, dans les toilettes, dans un placard technique ou sur le palier en appartement ; dans le garage, la cave ou un regard extérieur en maison.</p>
<ol>
<li>Tournez la vanne dans le sens des aiguilles d'une montre, ou placez la manette perpendiculaire au tuyau.</li>
<li>Ouvrez un robinet pour vider la pression restante.</li>
<li>Si la fuite vient d'un seul appareil (WC, lave-linge, chauffe-eau), fermez son robinet d'arrêt : vous garderez l'eau ailleurs.</li>
</ol>
<p>La vanne est bloquée ou introuvable ? En immeuble, prévenez le gardien ou le syndic, qui peut faire couper la colonne. Repérez votre robinet d'arrêt dès aujourd'hui : en pleine nuit, vous gagnerez de précieuses minutes.</p>
HTML,
            ],
            [
                'h2'   => 'Faut-il couper l\'électricité quand il y a une fuite d\'eau ?',
                'html' => <<<'HTML'
<p>Oui, dès que l'eau atteint ou menace des prises, un luminaire, un tableau ou des appareils branchés. Coupez le <strong>disjoncteur général</strong> au tableau, ou au minimum le circuit de la pièce concernée.</p>
<ul>
<li>Ne touchez aucun appareil électrique les pieds dans l'eau ou les mains mouillées.</li>
<li>Si le tableau lui-même est mouillé, n'y touchez pas et sortez de la pièce.</li>
<li>Si l'eau coule par un plafonnier, laissez le circuit coupé tant que le plafond n'est pas sec.</li>
</ul>
<p>Avant de remettre le courant après un dégât des eaux, faites vérifier l'installation. Nous assurons aussi le <a href="/depannage-electricite-montpellier">dépannage électrique</a>, ce qui vous évite d'appeler deux entreprises.</p>
HTML,
            ],
            [
                'h2'   => 'Comment limiter les dégâts en attendant le dépannage ?',
                'html' => <<<'HTML'
<ul>
<li><strong>Prenez des photos et des vidéos</strong> de la fuite et des dégâts, avant de nettoyer. Elles serviront à l'assureur.</li>
<li>Placez un seau ou une bassine, épongez, et surélevez meubles et appareils.</li>
<li>Sur un petit suintement, serrez un chiffon ou une bande autour du tuyau : c'est provisoire, pas une réparation.</li>
<li>Si un plafond gonfle sous le poids de l'eau, éloignez-vous et laissez la pièce fermée.</li>
<li>Aérez pour commencer le séchage.</li>
<li>Gardez les pièces remplacées et les factures.</li>
</ul>
HTML,
            ],
            [
                'h2'   => 'Qui prévenir après une fuite d\'eau ?',
                'html' => <<<'HTML'
<ul>
<li><strong>Le voisin du dessous</strong>, s'il risque d'être touché. Remplissez ensemble un constat amiable dégât des eaux si des dommages apparaissent chez lui.</li>
<li><strong>Le propriétaire ou l'agence</strong>, si vous êtes locataire.</li>
<li><strong>Le syndic ou le gardien</strong>, si la fuite semble venir des parties communes ou d'un autre logement.</li>
<li><strong>Votre assureur habitation</strong> : la déclaration se fait en principe dans les cinq jours ouvrés après la découverte du sinistre, par téléphone, en ligne ou par courrier.</li>
</ul>
<p>Ces informations sont générales : vérifiez votre contrat d'assurance et votre bail, qui précisent les démarches et les garanties.</p>
HTML,
            ],
            [
                'h2'   => 'Comment savoir si j\'ai une fuite d\'eau invisible ?',
                'html' => <<<'HTML'
<p>Une facture qui grimpe, une tache d'humidité, un bruit d'eau alors que tout est fermé : faites le <strong>test du compteur</strong>.</p>
<ol>
<li>Fermez tous les robinets et arrêtez lave-linge et lave-vaisselle.</li>
<li>Relevez tous les chiffres du compteur, y compris les litres.</li>
<li>N'utilisez pas d'eau pendant deux heures, ou toute une nuit.</li>
<li>Relevez à nouveau. Si les chiffres ont bougé, il y a une fuite.</li>
</ol>
<p>Vérifiez d'abord la chasse d'eau et le groupe de sécurité du chauffe-eau, coupables fréquents. Si rien n'est visible, la fuite est encastrée ou enterrée. Notre <a href="/recherche-de-fuite-montpellier">recherche de fuite non destructive</a> la localise sans casser : {{prix:fuite_simple}} pour une recherche simple, {{prix:fuite}} avec les instruments et le rapport destiné à votre assurance.</p>
HTML,
            ],
            [
                'h2'   => 'Quand appeler un plombier en urgence ?',
                'html' => <<<'HTML'
<p>Appelez sans attendre si :</p>
<ul>
<li>la fuite continue après la fermeture du robinet d'arrêt ;</li>
<li>vous ne trouvez pas la vanne, ou elle est bloquée ;</li>
<li>l'eau traverse un plafond ou coule chez un voisin ;</li>
<li>l'eau a atteint l'installation électrique ;</li>
<li>le chauffe-eau ou la chaudière fuit.</li>
</ul>
<p>Si la fuite est stoppée et l'eau coupée sur un seul appareil, un rendez-vous en journée suffit.</p>
<p>Notre <a href="/depannage-plomberie-montpellier">dépannage plomberie</a> intervient 24h/24 et 7j/7 à Montpellier, Lattes et alentours. Le forfait dépannage est à {{prix:depannage}}, déplacement en zone 1 et diagnostic inclus. Au téléphone, indiquez l'adresse, l'étage, l'origine supposée de la fuite et si l'eau est coupée.</p>
HTML,
            ],
        ],
        'faq'         => [
            [
                'q' => 'Où se trouve le robinet d\'arrêt d\'eau dans un appartement ?',
                'a' => 'Le plus souvent près du compteur : sous l\'évier, dans les toilettes, dans un placard technique ou dans une gaine sur le palier. Si vous ne le trouvez pas, demandez au gardien, au syndic ou à votre propriétaire.',
            ],
            [
                'q' => 'Combien de temps ai-je pour déclarer un dégât des eaux ?',
                'a' => 'En principe cinq jours ouvrés à partir du moment où vous découvrez le sinistre. Prévenez votre assureur le plus tôt possible et envoyez-lui vos photos.',
            ],
            [
                'q' => 'Je suis locataire : qui paie le plombier ?',
                'a' => 'Cela dépend de l\'origine de la fuite. Les menues réparations d\'entretien, comme un joint ou un flexible, sont en général à la charge du locataire. Une canalisation vétuste ou encastrée relève en général du propriétaire. Prévenez votre bailleur avant toute réparation importante, sauf urgence.',
            ],
            [
                'q' => 'Peut-on réparer une fuite soi-même ?',
                'a' => 'Un joint de robinet ou un flexible se remplace facilement, eau coupée. Sur un tuyau percé, une canalisation encastrée, un chauffe-eau ou une chaudière, mieux vaut ne pas improviser : une réparation de fortune qui lâche provoque un second sinistre.',
            ],
        ],
        'related'     => ['plomberie', 'fuite', 'electricite'],
    ],

    // -------------------------------------------------------------------------
    'contrat-maintenance-multitechnique-copropriete' => [
        'title'       => 'Contrat de maintenance multitechnique en copropriété',
        'description' => 'Contrat d\'astreinte et de maintenance multitechnique en copropriété : ce qu\'il couvre, les critères pour comparer et les questions à poser avant de signer.',
        'h1'          => 'Contrat de maintenance multitechnique en copropriété : comment bien le choisir ?',
        'date'        => '2026-11-29',
        'audience'    => 'pros',
        'read'        => '6 min',
        'lead'        => 'Un contrat de maintenance multitechnique confie à une seule entreprise le dépannage et l\'entretien de plusieurs lots techniques : plomberie, chauffage, climatisation, électricité. Pour le comparer, regardez six points : les délais, le périmètre, le compte rendu, la facturation, les assurances et l\'interlocuteur. Le prix seul ne dit rien de ce qui se passera un dimanche à 23 heures.',
        'summary'     => [
            'Un seul prestataire et un seul numéro pour plusieurs métiers techniques.',
            'Le contrat combine en général une astreinte pour les urgences et des visites d\'entretien planifiées.',
            'Exigez un périmètre écrit : ce qui est inclus, ce qui passe par un devis.',
            'Le compte rendu avec photos après chaque intervention est le premier critère de qualité.',
            'Vérifiez les attestations d\'assurance et les qualifications avant de signer.',
        ],
        'sections'    => [
            [
                'h2'   => 'Qu\'est-ce qu\'un contrat de maintenance multitechnique ?',
                'html' => <<<'HTML'
<p>C'est un contrat par lequel un syndic, un bailleur ou une agence confie à <strong>une seule entreprise</strong> plusieurs lots techniques d'un immeuble ou d'un parc de logements. Au lieu d'un plombier, d'un chauffagiste, d'un frigoriste et d'un électricien, le gestionnaire a un seul numéro à appeler.</p>
<p>Il comporte généralement deux volets :</p>
<ul>
<li><strong>le curatif</strong> : le dépannage, avec une astreinte en dehors des heures ouvrées ;</li>
<li><strong>le préventif</strong> : les visites d'entretien planifiées, qui évitent une partie des pannes.</li>
</ul>
<p>L'intérêt est simple : moins d'appels, un historique unique par immeuble, et personne pour renvoyer la faute sur un autre corps de métier.</p>
HTML,
            ],
            [
                'h2'   => 'Que couvre un contrat d\'astreinte pour une copropriété ?',
                'html' => <<<'HTML'
<p>L'astreinte garantit qu'un technicien répond et se déplace en dehors des horaires de bureau : nuits, week-ends, jours fériés. Les urgences typiques en copropriété :</p>
<ul>
<li>fuite sur une colonne montante ou dans un local technique ;</li>
<li>engorgement d'une descente d'eaux usées ;</li>
<li>panne de chauffage ou d'eau chaude collective ;</li>
<li>coupure électrique des parties communes ;</li>
<li>dégât des eaux actif entre deux logements.</li>
</ul>
<p>Le contrat précise qui a le droit de déclencher l'intervention : le gestionnaire seul, le gardien, le conseil syndical, voire les occupants. Il fixe aussi un plafond au-delà duquel l'entreprise demande un accord avant de poursuivre.</p>
<p>Voyez le détail de notre <a href="/professionnels/contrat-astreinte-multitechnique">contrat d'astreinte multitechnique</a>.</p>
HTML,
            ],
            [
                'h2'   => 'Quels critères pour comparer deux contrats de maintenance ?',
                'html' => <<<'HTML'
<table>
<thead><tr><th>Critère</th><th>Ce qu'il faut vérifier</th></tr></thead>
<tbody>
<tr><td>Délais</td><td>Délai de prise d'appel et délai d'arrivée sur place, en journée et en astreinte. Sont-ils écrits ?</td></tr>
<tr><td>Périmètre</td><td>Liste des équipements et des prestations incluses. Ce qui est hors forfait passe-t-il par un devis ?</td></tr>
<tr><td>Compte rendu</td><td>Rapport écrit avec photos avant et après, envoyé au gestionnaire après chaque intervention.</td></tr>
<tr><td>Facturation</td><td>Tarifs connus à l'avance, facture par immeuble ou par lot, relevé mensuel possible.</td></tr>
<tr><td>Assurances</td><td>Attestations de responsabilité civile professionnelle et de garantie décennale en cours de validité.</td></tr>
<tr><td>Interlocuteur</td><td>Un contact direct qui connaît vos immeubles, plutôt qu'une plateforme d'appels.</td></tr>
</tbody>
</table>
<p>Ajoutez les qualifications utiles selon vos équipements : attestation de capacité pour les fluides frigorigènes, qualification RGE pour les pompes à chaleur.</p>
HTML,
            ],
            [
                'h2'   => 'Quelles questions poser avant de signer ?',
                'html' => <<<'HTML'
<ol>
<li>Qui décroche le téléphone à 3 heures du matin, et qui se déplace ?</li>
<li>Quels métiers réalisez-vous en propre, et lesquels sont sous-traités ?</li>
<li>Sous quel délai et sous quelle forme reçoit-on le compte rendu ?</li>
<li>Jusqu'à quel montant intervenez-vous sans devis préalable ?</li>
<li>Comment sont facturés les déplacements de nuit, le week-end et les jours fériés ?</li>
<li>Quelle est la durée du contrat, et comment le résilier ?</li>
<li>Pouvez-vous fournir vos attestations d'assurance à jour ?</li>
</ol>
<p>Une entreprise sérieuse répond par écrit à ces sept questions. Nos conditions et nos prix publics figurent sur la page <a href="/tarifs">tarifs</a>.</p>
HTML,
            ],
            [
                'h2'   => 'Quelles erreurs éviter avec un contrat de maintenance ?',
                'html' => <<<'HTML'
<ul>
<li><strong>Choisir sur le seul prix du forfait.</strong> Un forfait bas avec beaucoup d'exclusions coûte plus cher en fin d'année.</li>
<li><strong>Accepter un périmètre flou.</strong> « Entretien des installations » ne veut rien dire sans la liste des équipements.</li>
<li><strong>Négliger le compte rendu.</strong> Sans photos ni rapport, impossible de répondre à un assureur ou à un copropriétaire.</li>
<li><strong>Oublier les accès.</strong> Clés, codes, badges et contacts des gardiens doivent être transmis dès la signature.</li>
<li><strong>Ne pas prévoir de bilan.</strong> Un point annuel permet d'ajuster le contrat aux pannes réellement constatées.</li>
</ul>
<p>Pour le vote du contrat et sa durée, référez-vous au règlement de copropriété et aux règles de mise en concurrence applicables à votre immeuble.</p>
HTML,
            ],
            [
                'h2'   => 'Comment mettre en place un contrat avec Multitech34 ?',
                'html' => <<<'HTML'
<p>Nous commençons par une visite des immeubles ou un inventaire des logements. Nous listons les équipements, les accès et les points sensibles. Nous remettons ensuite une proposition écrite : périmètre, délais indicatifs, tarifs et modalités de facturation.</p>
<p>Nous intervenons 24h/24 et 7j/7 à Montpellier, Lattes et dans les communes voisines, avec un interlocuteur unique et un compte rendu photo après chaque passage.</p>
<p>Découvrez nos offres pour les <a href="/professionnels/syndic-copropriete">syndics de copropriété</a> ou <a href="/contact">demandez une proposition</a> pour vos immeubles.</p>
HTML,
            ],
        ],
        'faq'         => [
            [
                'q' => 'Quelle différence entre un contrat d\'astreinte et un contrat d\'entretien ?',
                'a' => 'L\'astreinte couvre les urgences : elle garantit qu\'un technicien répond et se déplace à toute heure. Le contrat d\'entretien couvre les visites planifiées, comme l\'entretien annuel d\'une chaudière. Un contrat multitechnique réunit souvent les deux.',
            ],
            [
                'q' => 'Un contrat de maintenance est-il obligatoire en copropriété ?',
                'a' => 'Certains équipements sont soumis à des obligations d\'entretien, par exemple les chaudières et les pompes à chaleur selon leur puissance. Le contrat multitechnique lui-même n\'est pas obligatoire : c\'est un choix d\'organisation qui simplifie la gestion.',
            ],
            [
                'q' => 'Un bailleur avec quelques logements peut-il souscrire un contrat ?',
                'a' => 'Oui. Le contrat s\'adapte à la taille du parc : il peut se limiter à l\'entretien annuel des chaudières et des climatisations, avec un numéro prioritaire pour les dépannages des locataires.',
            ],
            [
                'q' => 'Les occupants peuvent-ils appeler directement l\'entreprise ?',
                'a' => 'C\'est au gestionnaire de le décider. Le contrat précise qui peut déclencher une intervention et dans quelles limites, afin d\'éviter les déplacements non validés.',
            ],
        ],
        'related'     => ['pro:contrat', 'pro:syndic', 'pro:bailleur'],
    ],
];
