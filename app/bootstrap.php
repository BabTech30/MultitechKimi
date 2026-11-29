<?php
/** Démarrage : configuration, bibliothèques, accès au contenu. */

define('ROOT', dirname(__DIR__));
date_default_timezone_set('Europe/Paris');
mb_internal_encoding('UTF-8');

$CONFIG = require __DIR__ . '/config.php';
if (is_file(__DIR__ . '/config.local.php')) {
    $CONFIG = array_replace_recursive($CONFIG, require __DIR__ . '/config.local.php');
}

require __DIR__ . '/lib/helpers.php';
require __DIR__ . '/lib/db.php';
require __DIR__ . '/lib/track.php';
require __DIR__ . '/lib/leads.php';
require __DIR__ . '/lib/seo.php';

/** Charge un fichier de contenu (services, pros, cities, guides). */
function content(string $name): array
{
    static $cache = [];
    if (!isset($cache[$name])) {
        $data = require ROOT . '/app/content/' . $name . '.php';
        $tokens = price_tokens();
        array_walk_recursive($data, static function (&$value) use ($tokens) {
            if (is_string($value) && str_contains($value, '{{')) {
                $value = strtr($value, $tokens);
            }
        });
        $cache[$name] = $data;
    }
    return $cache[$name];
}

/**
 * Jetons utilisables dans les textes : {{prix:depannage}} → « 89 € TTC », {{delai}} → « 2 à 4 heures ».
 * Les prix ne s'écrivent donc qu'une fois, dans app/config.php.
 */
function price_tokens(): array
{
    static $tokens = null;
    if ($tokens === null) {
        $tokens = ['{{delai}}' => (string) cfg('urgent_delay')];
        foreach (cfg('prices') as $key => $p) {
            $tokens['{{prix:' . $key . '}}'] = (int) $p['price'] . ' € TTC';
        }
        foreach (cfg('zones') as $n => $zone) {
            $tokens['{{prix:depannage_z' . $n . '}}'] = ((int) cfg('prices.depannage.price') + (int) $zone['fee']) . ' € TTC';
        }
    }
    return $tokens;
}

function service_path(string $key): string
{
    return '/' . content('services')[$key]['slug'];
}

function pro_path(string $key): string
{
    return '/professionnels/' . content('pros')[$key]['slug'];
}

function city_path(string $slug): string
{
    return '/depannage-' . $slug;
}

/**
 * Toutes les pages publiques : chemin => [type, clé, priorité sitemap].
 * C'est la table de routage ET la source du sitemap.
 */
function page_registry(): array
{
    static $pages = null;
    if ($pages !== null) {
        return $pages;
    }
    $pages = ['/' => ['home', null, 1.0]];
    foreach (content('services') as $key => $s) {
        $pages['/' . $s['slug']] = ['service', $key, 0.9];
    }
    $pages['/professionnels'] = ['pros', null, 0.9];
    foreach (content('pros') as $key => $p) {
        $pages['/professionnels/' . $p['slug']] = ['pro', $key, 0.9];
    }
    $pages['/professionnels/tarifs-professionnels'] = ['protarifs', null, 0.8];
    $pages['/zones-intervention'] = ['zones', null, 0.6];
    foreach (content('cities') as $slug => $c) {
        $pages[city_path($slug)] = ['city', $slug, 0.7];
    }
    $pages['/tarifs'] = ['tarifs', null, 0.8];
    $pages['/guides'] = ['guides', null, 0.6];
    foreach (content('guides') as $slug => $g) {
        $pages['/guides/' . $slug] = ['guide', $slug, 0.6];
    }
    if (content('cases')) {
        $pages['/realisations'] = ['cases', null, 0.7];
    }
    $pages['/a-propos'] = ['about', null, 0.5];
    $pages['/contact'] = ['contact', null, 0.8];
    $pages['/mentions-legales'] = ['legal', null, 0.1];
    $pages['/politique-de-confidentialite'] = ['privacy', null, 0.1];
    return $pages;
}
