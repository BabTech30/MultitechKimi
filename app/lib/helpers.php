<?php
/** Fonctions utilitaires partagées par tout le site. */

function cfg(string $key, $default = null)
{
    global $CONFIG;
    $value = $CONFIG;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Échappement HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Adresse de base du site, sans barre finale (détectée si non configurée). */
function site_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $configured = rtrim((string) cfg('site_url', ''), '/');
    if ($configured !== '') {
        return $base = $configured;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = preg_replace('/[^a-z0-9.\-:]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    return $base = ($https ? 'https' : 'http') . '://' . $host;
}

/** URL absolue d'une page interne. */
function url(string $path = '/'): string
{
    return site_url() . '/' . ltrim($path, '/');
}

/** URL d'un fichier statique, versionnée pour pouvoir le mettre en cache un an. */
function asset(string $path): string
{
    $file = ROOT . '/assets/' . ltrim($path, '/');
    $version = is_file($file) ? substr(md5((string) filemtime($file)), 0, 8) : '0';
    return '/assets/' . ltrim($path, '/') . '?v=' . $version;
}

function tel_href(): string
{
    return 'tel:' . cfg('phone_e164');
}

function wa_enabled(): bool
{
    return (string) cfg('whatsapp_e164', '') !== '';
}

/** Lien WhatsApp vers l'entreprise, avec un message déjà commencé. */
function wa_href(string $about = ''): string
{
    $text = 'Bonjour, je vous contacte depuis le site ' . cfg('brand') . ($about !== '' ? ' au sujet de : ' . $about : '') . '. ';
    return 'https://wa.me/' . preg_replace('/\D/', '', (string) cfg('whatsapp_e164')) . '?text=' . rawurlencode($text);
}

/** Convertit un numéro saisi par un client (06…, +33…, 0033…) au format attendu par WhatsApp. */
function wa_number(string $phone): string
{
    $digits = preg_replace('/\D/', '', $phone);
    if (str_starts_with($digits, '00')) {
        return substr($digits, 2);
    }
    if (strlen($digits) === 10 && $digits[0] === '0') {
        return '33' . substr($digits, 1);
    }
    return $digits;
}

function price(string $key): string
{
    $p = cfg('prices.' . $key);
    if (!$p) {
        return '';
    }
    if ((int) $p['price'] === 0) {
        return 'Gratuit';
    }
    return (!empty($p['from']) ? 'dès ' : '') . (!empty($p['plus']) ? '+ ' : '') . $p['price'] . ' € TTC';
}

/** Rend une vue et renvoie le HTML produit. */
function view(string $name, array $data = []): string
{
    extract($data, EXTR_SKIP);
    ob_start();
    require ROOT . '/app/views/' . $name . '.php';
    return (string) ob_get_clean();
}

/** Rend une page complète dans la mise en page publique. */
function render_page(string $view, array $data = [], int $status = 200): void
{
    http_response_code($status);
    $data['content'] = view($view, $data);
    echo view('layout', $data);
}

function redirect(string $path, int $status = 302): void
{
    header('Location: ' . $path, true, $status);
    exit;
}

function json_out(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

/** Pictogrammes SVG intégrés : aucune police d'icônes à télécharger. */
function icon(string $name, string $class = 'ico'): string
{
    static $paths = [
        'chat'     => '<path d="M21 12a8 8 0 0 1-11.800 7L4 20l1.200-4.600A8 8 0 1 1 21 12z"/><path d="M9 11h6M9 14h4"/>',
        'star'     => '<path d="m12 3 2.700 5.600 6.100.900-4.400 4.300 1 6.100L12 17l-5.400 2.900 1-6.100L3.200 9.500l6.100-.900z"/>',
        'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
        'drop'     => '<path d="M12 3s6 6.2 6 11a6 6 0 0 1-12 0c0-4.800 6-11 6-11z"/>',
        'flame'    => '<path d="M12 3c1 3 4 4.500 4 9a4 4 0 0 1-8 0c0-1.500.500-2.500 1-3.500C9.500 10 11 9 12 3z"/><path d="M12 21a7 7 0 0 0 7-7"/><path d="M5 14a7 7 0 0 0 7 7"/>',
        'snow'     => '<path d="M12 2v20M4 6l16 12M20 6 4 18"/><path d="m9 4 3 3 3-3M9 20l3-3 3 3"/>',
        'bolt'     => '<path d="M13 2 4 14h7l-1 8 9-12h-7l1-8z"/>',
        'pipe'     => '<path d="M3 7h6v4h6V7h6v10h-6v-2H9v2H3z"/>',
        'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.500-3.500"/>',
        'hammer'   => '<path d="m14 6 4 4-9 9a2.800 2.800 0 0 1-4-4z"/><path d="m13 5 3-3 6 6-3 3z"/>',
        'building' => '<rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 21v-4h6v4M8 7h2M14 7h2M8 11h2M14 11h2"/>',
        'key'      => '<circle cx="8" cy="15" r="4"/><path d="m11 12 9-9M17 6l3 3M14 9l2 2"/>',
        'home'     => '<path d="m3 11 9-8 9 8"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
        'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'shield'   => '<path d="M12 3 4 6v6c0 5 3.500 8 8 9 4.500-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
        'check'    => '<path d="m5 12 5 5 9-10"/>',
        'file'     => '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4M9 12h6M9 16h6"/>',
        'euro'     => '<path d="M18 6a7 7 0 1 0 0 12M4 10h9M4 14h9"/>',
        'pin'      => '<path d="M12 21s7-6.500 7-12a7 7 0 0 0-14 0c0 5.500 7 12 7 12z"/><circle cx="12" cy="9" r="2.500"/>',
        'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'camera'   => '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.500"/>',
        'calendar' => '<rect x="4" y="5" width="16" height="16" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/>',
        'users'    => '<circle cx="9" cy="8" r="3.500"/><path d="M2.500 20a6.500 6.500 0 0 1 13 0"/><path d="M16 5a3.500 3.500 0 0 1 0 7M18 14.500a6.500 6.500 0 0 1 3.500 5.500"/>',
        'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'chart'    => '<path d="M4 20V4M4 20h16M8 16v-5M12 16V8M16 16v-3"/>',
        'wrench'   => '<path d="M15 4a5 5 0 0 0-5 6.500L3.500 17a2.100 2.100 0 0 0 3 3l6.500-6.500A5 5 0 0 0 20 9l-3 3-3-1-1-3 3-3z"/>',
    ];
    $d = $paths[$name] ?? $paths['check'];
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.800" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}

/** Détecte les robots connus pour ne pas les compter dans l'audience. */
function is_bot(string $ua): bool
{
    return $ua === '' || (bool) preg_match('/bot|crawl|spider|slurp|preview|monitor|headless|lighthouse|pingdom|curl|wget|python|scrapy|facebookexternalhit|gptbot|claudebot|perplexity|bytespider|ahrefs|semrush/i', $ua);
}

/** Adresse IP du visiteur (jamais enregistrée, sert uniquement au hachage). */
function client_ip(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function fr_date(int $ts, bool $withTime = true): string
{
    $months = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
    $out = date('j', $ts) . ' ' . $months[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
    return $withTime ? $out . ' à ' . date('H\hi', $ts) : $out;
}

function fr_number($n, int $decimals = 0): string
{
    return number_format((float) $n, $decimals, ',', "\u{202F}");
}
