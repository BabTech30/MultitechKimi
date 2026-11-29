<?php
/**
 * Point d'entrée unique du site Multitech34.
 * Toutes les adresses passent ici (voir .htaccess), puis sont aiguillées.
 */

$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

// Serveur de développement (php -S) : laisser passer les fichiers statiques
// et reproduire les interdictions du .htaccess.
if (PHP_SAPI === 'cli-server') {
    if (preg_match('#^/(app|storage|docs)(/|$)|(^|/)\.|\.(sqlite|md|log|sh)$#', $path)) {
        http_response_code(403);
        exit('Accès interdit');
    }
    if ($path !== '/' && is_file(__DIR__ . $path)) {
        return false;
    }
}

require __DIR__ . '/app/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Adresse canonique : pas de barre finale
if ($path !== '/' && str_ends_with($path, '/')) {
    redirect(rtrim($path, '/'), 301);
}

// Anciennes adresses du site statique
$legacy = [
    '/index.html' => '/', '/index.php' => '/', '/montpellier.html' => '/',
    '/plomberie.html' => '/depannage-plomberie-montpellier',
    '/chauffage.html' => '/depannage-chauffage-montpellier',
    '/climatisation.html' => '/depannage-climatisation-montpellier',
    '/lattes.html' => '/depannage-lattes',
    '/contact.html' => '/contact',
    '/depannage.html' => '/professionnels',
];
if (isset($legacy[$path])) {
    redirect($legacy[$path], 301);
}

try {
    // --- Fichiers générés ---------------------------------------------------
    if ($path === '/robots.txt') {
        header('Content-Type: text/plain; charset=utf-8');
        echo view('robots');
        exit;
    }
    if ($path === '/sitemap.xml') {
        header('Content-Type: application/xml; charset=utf-8');
        echo view('sitemap');
        exit;
    }
    if ($path === '/llms.txt') {
        header('Content-Type: text/plain; charset=utf-8');
        echo view('llms');
        exit;
    }

    // --- API ----------------------------------------------------------------
    if ($path === '/api/t' && $method === 'POST') {
        $in = json_decode((string) file_get_contents('php://input'), true) ?: [];
        if (($in['e'] ?? '') !== '') {
            track_event((string) $in['e'], (string) ($in['p'] ?? '/'));
        } else {
            track_pageview($in);
        }
        http_response_code(204);
        exit;
    }
    if ($path === '/api/demande' && $method === 'POST') {
        require ROOT . '/app/lead-controller.php';
        exit;
    }

    // --- Tableau de bord ----------------------------------------------------
    if ($path === '/admin' || str_starts_with($path, '/admin/')) {
        require ROOT . '/app/lib/auth.php';
        require ROOT . '/app/lib/stats.php';
        require ROOT . '/app/lib/gsc.php';
        require ROOT . '/app/admin-controller.php';
        exit;
    }

    // --- Pages publiques ----------------------------------------------------
    if ($path === '/merci') {
        render_page('pages/thanks', ['meta' => ['title' => 'Demande envoyée | ' . cfg('brand'), 'description' => '', 'path' => '/merci', 'noindex' => true]]);
        exit;
    }
    $pages = page_registry();
    if (isset($pages[$path]) && in_array($method, ['GET', 'HEAD'], true)) {
        [$type, $key] = $pages[$path];
        require ROOT . '/app/page-controller.php';
        exit;
    }

    render_page('pages/404', ['meta' => ['title' => 'Page introuvable | ' . cfg('brand'), 'description' => '', 'path' => $path, 'noindex' => true]], 404);
} catch (Throwable $e) {
    error_log('[multitech34] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
    }
    if (PHP_SAPI === 'cli-server') {
        echo '<pre>' . e($e) . '</pre>';
    } else {
        echo '<!doctype html><meta charset="utf-8"><title>Erreur</title><p style="font-family:sans-serif;padding:2rem">Une erreur est survenue. Vous pouvez nous joindre au ' . e(cfg('phone_display')) . '.</p>';
    }
}
