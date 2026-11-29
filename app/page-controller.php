<?php
/**
 * Prépare chaque page publique : balises, fil d'Ariane, données structurées, puis affichage.
 * Variables reçues d'index.php : $path, $type, $key.
 */

$brand = cfg('brand');
$services = content('services');
$pros = content('pros');
$cities = content('cities');
$guides = content('guides');

$homeFaq = [
    ['q' => "Qu'est-ce qu'une entreprise multitechnique ?", 'a' => "C'est une entreprise qui réunit plusieurs métiers du bâtiment sous une seule responsabilité. Chez Multitech34 : plomberie, chauffage, climatisation, électricité, débouchage, recherche de fuite et travaux de remise en état. Vous n'avez qu'un seul appel à passer, quelle que soit la panne."],
    ['q' => "Intervenez-vous vraiment 24h/24 et 7j/7 ?", 'a' => "Oui, pour les urgences : fuite active, panne de chauffage ou d'eau chaude, engorgement, panne électrique. Nous intervenons en règle générale dans les " . cfg('urgent_delay') . " qui suivent l'appel, en priorité pour nos clients professionnels en compte. Les travaux programmés sont réalisés en journée, sur rendez-vous."],
    ['q' => "Combien coûte un dépannage ?", 'a' => "Le forfait dépannage est de " . (int) cfg('prices.depannage.price') . " € TTC : déplacement en zone 1 et diagnostic inclus. La réparation est ensuite facturée " . (int) cfg('rates.quarter') . " € par quart d'heure, pièces en sus, et chiffrée avant d'être réalisée. Tous les prix sont sur la page <a href=\"/tarifs\">tarifs</a>."],
    ['q' => "Travaillez-vous avec les syndics et les agences immobilières ?", 'a' => "C'est notre priorité : astreinte 24h/24, compte rendu photo après chaque intervention, tarifs et facturation dédiés, entretien programmé. Consultez notre <a href=\"/professionnels\">espace professionnels</a>."],
    ['q' => "Dans quelles communes intervenez-vous ?", 'a' => "À Montpellier et dans les communes voisines : Lattes, Pérols, Castelnau-le-Lez, Mauguio-Carnon, Saint-Jean-de-Védas, Palavas-les-Flots, La Grande-Motte et Le Grau-du-Roi."],
];

switch ($type) {
    case 'home':
        render_page('pages/home', [
            'meta' => [
                'title' => "Dépannage multitechnique à Montpellier 24h/24 | $brand",
                'description' => "Plomberie, chauffage, climatisation, électricité : dépannage 24h/24 à Montpellier et alentours. Syndics, bailleurs, agences, particuliers. Forfait 89 € TTC.",
                'path' => '/',
            ],
            'schema' => [schema_faq($homeFaq), [
                '@type' => 'WebSite', '@id' => url('/') . '#site', 'url' => url('/'), 'name' => $brand, 'inLanguage' => 'fr-FR',
                'publisher' => ['@id' => url('/') . '#entreprise'],
            ]],
            'faq' => $homeFaq,
            'active' => 'home',
        ]);
        break;

    case 'service':
        $s = $services[$key];
        $crumbs = ['Accueil' => '/', 'Dépannage' => '/#services', $s['nav'] => $path];
        render_page('pages/service', [
            'meta' => ['title' => $s['title'], 'description' => $s['description'], 'path' => $path],
            'crumbs' => $crumbs,
            'schema' => [schema_service($s['h1'], $s['description'], $path), schema_faq($s['faq'])],
            's' => $s, 'key' => $key, 'active' => 'services',
        ]);
        break;

    case 'pros':
        render_page('pages/pros', [
            'meta' => [
                'title' => "Maintenance multitechnique Montpellier : syndics, bailleurs",
                'description' => "Syndics, bailleurs, agences immobilières à Montpellier : astreinte 24h/24, compte rendu photo, tarifs et facturation pros, entretien et remise en état de logements.",
                'path' => $path,
            ],
            'crumbs' => ['Accueil' => '/', 'Professionnels' => $path],
            'schema' => [schema_service("Dépannage et maintenance multitechnique pour les professionnels de l'immobilier", "Astreinte 24h/24, compte rendu photo, facturation dédiée, entretien programmé.", $path, 'Syndics de copropriété, bailleurs, agences immobilières')],
            'active' => 'pros',
        ]);
        break;

    case 'pro':
        $p = $pros[$key];
        render_page('pages/pro', [
            'meta' => ['title' => $p['title'], 'description' => $p['description'], 'path' => $path],
            'crumbs' => ['Accueil' => '/', 'Professionnels' => '/professionnels', $p['nav'] => $path],
            'schema' => [schema_service($p['h1'], $p['description'], $path, $p['audience']), schema_faq($p['faq'])],
            'p' => $p, 'key' => $key, 'active' => 'pros',
        ]);
        break;

    case 'protarifs':
        render_page('pages/pro-tarifs', [
            'meta' => [
                'title' => "Tarifs professionnels : syndics, bailleurs, agences | $brand",
                'description' => "Taux horaires HT, déplacement, majorations, abonnement d'astreinte et forfaits pour syndics, bailleurs et agences immobilières à Montpellier. Grille publique.",
                'path' => $path,
            ],
            'crumbs' => ['Accueil' => '/', 'Professionnels' => '/professionnels', 'Tarifs professionnels' => $path],
            'schema' => [schema_service("Dépannage et maintenance multitechnique : tarifs professionnels", "Grille tarifaire HT pour syndics de copropriété, bailleurs et agences immobilières.", $path, 'Syndics de copropriété, bailleurs, agences immobilières')],
            'active' => 'pros',
        ]);
        break;

    case 'zones':
        render_page('pages/zones', [
            'meta' => [
                'title' => "Zones d'intervention autour de Montpellier | $brand",
                'description' => "Multitech34 intervient à Montpellier, Lattes, Pérols, Castelnau-le-Lez, Mauguio, Saint-Jean-de-Védas, Palavas, La Grande-Motte et Le Grau-du-Roi, 24h/24 et 7j/7.",
                'path' => $path,
            ],
            'crumbs' => ['Accueil' => '/', "Zones d'intervention" => $path],
            'active' => 'zones',
        ]);
        break;

    case 'city':
        $c = $cities[$key];
        render_page('pages/city', [
            'meta' => ['title' => $c['title'], 'description' => $c['description'], 'path' => $path],
            'crumbs' => ['Accueil' => '/', "Zones d'intervention" => '/zones-intervention', $c['name'] => $path],
            'schema' => [schema_faq($c['faq']), array_merge(
                schema_service("Dépannage multitechnique à " . $c['name'], $c['description'], $path),
                ['areaServed' => ['@type' => 'City', 'name' => $c['name'], 'postalCode' => $c['cp']]]
            )],
            'c' => $c, 'slug' => $key, 'active' => 'zones',
        ]);
        break;

    case 'tarifs':
        $faq = [
            ['q' => "Le déplacement est-il compris dans le forfait dépannage ?", 'a' => "Oui. Il est inclus en zone 1 (Montpellier, Lattes, Pérols, Palavas-les-Flots, Saint-Jean-de-Védas). Un supplément de 10 € s'applique en zone 2 et de 25 € en zone 3, parce que le trajet est plus long."],
            ['q' => "Le prix est-il le même la nuit et le week-end ?", 'a' => "Non, et nous préférons l'afficher : +" . (int) cfg('rates.evening_pct') . " % le soir et le samedi, +" . (int) cfg('rates.night_pct') . " % la nuit, le dimanche et les jours fériés. Le tarif applicable vous est confirmé au téléphone avant tout déplacement."],
            ['q' => "Y a-t-il un devis avant l'intervention ?", 'a' => "Oui, toujours. Après le diagnostic, vous recevez un devis écrit ; si vous ne donnez pas suite, vous ne réglez que le forfait dépannage."],
            ['q' => "Pourquoi n'y a-t-il pas de TVA sur vos factures ?", 'a' => "Multitech34 relève de la franchise en base de TVA (article 293 B du Code général des impôts). Le prix affiché est le prix payé."],
            ['q' => "Les professionnels ont-ils une grille tarifaire différente ?", 'a' => "Oui. Syndics, bailleurs et agences disposent de taux horaires dédiés et d'une facturation mensuelle regroupée : voir les <a href=\"/professionnels/tarifs-professionnels\">tarifs professionnels</a>."],
        ];
        render_page('pages/tarifs', [
            'meta' => [
                'title' => "Tarifs dépannage plomberie, chauffage, clim à Montpellier",
                'description' => "Tous nos prix affichés : forfait dépannage 89 € TTC, main-d'œuvre, majorations, zones de déplacement, recherche de fuite, débouchage, entretien. Devis gratuit.",
                'path' => $path,
            ],
            'crumbs' => ['Accueil' => '/', 'Tarifs' => $path],
            'schema' => [schema_faq($faq)],
            'faq' => $faq, 'active' => 'tarifs',
        ]);
        break;

    case 'guides':
        render_page('pages/guides', [
            'meta' => [
                'title' => "Guides pratiques : fuites, entretien, copropriété | $brand",
                'description' => "Dégât des eaux en copropriété, obligations d'entretien, gestes d'urgence, contrat de maintenance : nos guides pour gestionnaires et particuliers.",
                'path' => $path,
            ],
            'crumbs' => ['Accueil' => '/', 'Guides' => $path],
            'active' => 'guides',
        ]);
        break;

    case 'guide':
        $g = $guides[$key];
        render_page('pages/guide', [
            'meta' => ['title' => mb_strlen($g['title']) > 48 ? $g['title'] : $g['title'] . " | $brand", 'description' => $g['description'], 'path' => $path, 'og_type' => 'article'],
            'crumbs' => ['Accueil' => '/', 'Guides' => '/guides', $g['h1'] => $path],
            'schema' => [schema_article($g, $path), schema_faq($g['faq'])],
            'g' => $g, 'slug' => $key, 'active' => 'guides',
        ]);
        break;

    case 'cases':
        render_page('pages/cases', [
            'meta' => [
                'title' => "Réalisations : chantiers à Montpellier et alentours | $brand",
                'description' => "Fuites, débouchages, pannes de chauffage, remises en état : des chantiers réels de $brand à Montpellier, Lattes et sur le littoral, avec photos avant/après.",
                'path' => $path,
            ],
            'crumbs' => ['Accueil' => '/', 'Réalisations' => $path],
        ]);
        break;

    case 'about':
        render_page('pages/about', [
            'meta' => [
                'title' => "À propos de $brand, artisan multitechnique à Lattes",
                'description' => "Multitech34, c'est " . cfg('owner') . ", artisan basé à Lattes : plomberie, chauffage, climatisation, électricité. RGE QualiPAC, attestation fluides, assurance décennale.",
                'path' => $path,
            ],
            'crumbs' => ['Accueil' => '/', 'À propos' => $path],
            'schema' => [[
                '@type' => 'AboutPage', 'url' => url($path), 'name' => "À propos de $brand",
                'about' => ['@id' => url('/') . '#entreprise'],
            ]],
            'active' => 'about',
        ]);
        break;

    case 'contact':
        render_page('pages/contact', [
            'meta' => [
                'title' => "Contact et demande d'intervention à Montpellier | $brand",
                'description' => "Demandez une intervention ou un devis gratuit : plomberie, chauffage, climatisation, électricité à Montpellier et alentours. Urgences 24h/24 au " . cfg('phone_display') . ".",
                'path' => $path,
            ],
            'crumbs' => ['Accueil' => '/', 'Contact' => $path],
            'schema' => [['@type' => 'ContactPage', 'url' => url($path), 'name' => "Contacter $brand"]],
            'active' => 'contact',
        ]);
        break;

    case 'legal':
        render_page('pages/legal', [
            'meta' => ['title' => "Mentions légales | $brand", 'description' => "Mentions légales du site $brand.", 'path' => $path, 'noindex' => true],
            'crumbs' => ['Accueil' => '/', 'Mentions légales' => $path],
        ]);
        break;

    case 'privacy':
        render_page('pages/privacy', [
            'meta' => ['title' => "Politique de confidentialité | $brand", 'description' => "Données personnelles et mesure d'audience sur le site $brand.", 'path' => $path, 'noindex' => true],
            'crumbs' => ['Accueil' => '/', 'Politique de confidentialité' => $path],
        ]);
        break;
}
