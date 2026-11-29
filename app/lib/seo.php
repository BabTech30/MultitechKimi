<?php
/** Données structurées (schema.org) : ce que Google et les IA lisent pour comprendre l'entreprise. */

function schema_business(): array
{
    $a = cfg('address');
    $areas = [['@type' => 'City', 'name' => 'Montpellier']];
    foreach (content('cities') as $city) {
        $areas[] = ['@type' => 'City', 'name' => $city['name']];
    }
    $offers = [];
    foreach (cfg('prices') as $p) {
        if ((int) $p['price'] > 0 && empty($p['plus'])) {
            $offers[] = [
                '@type' => 'Offer',
                'name' => $p['label'],
                'price' => $p['price'],
                'priceCurrency' => 'EUR',
                'description' => (!empty($p['from']) ? 'À partir de. ' : '') . $p['note'],
            ];
        }
    }
    $schema = [
        '@type' => ['LocalBusiness', 'Plumber', 'HVACBusiness', 'Electrician'],
        '@id' => url('/') . '#entreprise',
        'name' => cfg('brand'),
        'description' => 'Dépannage et maintenance multitechnique à Montpellier et alentours : plomberie, chauffage, climatisation, électricité, débouchage, recherche de fuite. Pour les syndics, bailleurs, agences immobilières et particuliers.',
        'url' => url('/'),
        'telephone' => cfg('phone_e164'),
        'email' => cfg('email'),
        'image' => url('/assets/img/og.png'),
        'logo' => url('/assets/img/logo.svg'),
        'priceRange' => '€€',
        'currenciesAccepted' => 'EUR',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $a['street'],
            'postalCode' => $a['postcode'],
            'addressLocality' => $a['city'],
            'addressRegion' => $a['region'],
            'addressCountry' => $a['country'],
        ],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => cfg('geo.lat'), 'longitude' => cfg('geo.lng')],
        'areaServed' => $areas,
        'openingHoursSpecification' => [[
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'opens' => '00:00',
            'closes' => '23:59',
        ]],
        'founder' => ['@type' => 'Person', 'name' => cfg('owner')],
        'knowsAbout' => ['Plomberie', 'Recherche de fuite non destructive', 'Chauffage', 'Pompe à chaleur', 'Climatisation', 'Électricité', 'Débouchage de canalisation', 'Maintenance multitechnique', 'Dégât des eaux en copropriété'],
        'makesOffer' => $offers,
    ];
    if (cfg('siret')) {
        $schema['identifier'] = ['@type' => 'PropertyValue', 'propertyID' => 'SIRET', 'value' => cfg('siret')];
    }
    $same = array_values(array_filter(array_merge([cfg('google_business_url')], (array) cfg('social', []))));
    if ($same) {
        $schema['sameAs'] = $same;
    }
    return $schema;
}

function schema_breadcrumb(array $crumbs): array
{
    $items = [];
    $i = 1;
    foreach ($crumbs as $label => $path) {
        $items[] = ['@type' => 'ListItem', 'position' => $i++, 'name' => $label, 'item' => url($path)];
    }
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

function schema_faq(array $faq): array
{
    $entities = [];
    foreach ($faq as $item) {
        $entities[] = [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($item['a'])],
        ];
    }
    return ['@type' => 'FAQPage', 'mainEntity' => $entities];
}

function schema_service(string $name, string $description, string $path, ?string $audience = null): array
{
    $schema = [
        '@type' => 'Service',
        'name' => $name,
        'description' => $description,
        'url' => url($path),
        'provider' => ['@id' => url('/') . '#entreprise'],
        'areaServed' => ['@type' => 'City', 'name' => 'Montpellier'],
    ];
    if ($audience) {
        $schema['audience'] = ['@type' => 'BusinessAudience', 'audienceType' => $audience];
    }
    return $schema;
}

function schema_article(array $guide, string $path): array
{
    return [
        '@type' => 'Article',
        'headline' => $guide['h1'],
        'description' => $guide['description'],
        'datePublished' => $guide['date'],
        'dateModified' => $guide['updated'] ?? $guide['date'],
        'author' => ['@type' => 'Person', 'name' => cfg('owner'), 'url' => url('/a-propos')],
        'publisher' => ['@id' => url('/') . '#entreprise'],
        'mainEntityOfPage' => url($path),
        'image' => url('/assets/img/og.png'),
    ];
}

/** Assemble plusieurs blocs en un seul script JSON-LD. */
function schema_script(array $nodes): string
{
    $graph = ['@context' => 'https://schema.org', '@graph' => array_values($nodes)];
    return '<script type="application/ld+json">' . json_encode($graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>';
}
