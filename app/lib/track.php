<?php
/**
 * Mesure d'audience maison, sans cookie et sans service tiers.
 *
 * Le visiteur est identifié par une empreinte qui change chaque jour
 * (clé secrète + date + adresse IP + navigateur, hachés). L'adresse IP n'est
 * jamais enregistrée et il est impossible de suivre quelqu'un d'un jour à l'autre.
 */

function visitor_hash(): string
{
    $raw = app_secret() . '|' . date('Y-m-d') . '|' . client_ip() . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? '');
    return substr(hash('sha256', $raw), 0, 16);
}

function clean_path(string $path): string
{
    $path = (string) parse_url($path, PHP_URL_PATH);
    $path = '/' . ltrim($path, '/');
    $path = preg_replace('/[^a-zA-Z0-9\/\-_.]/', '', $path);
    return substr($path, 0, 190);
}

/**
 * Classe une visite : d'où vient-elle ?
 * Renvoie [source lisible, canal].
 */
function classify_source(string $referrer, string $utmSource = '', string $utmMedium = ''): array
{
    $utmSource = strtolower(trim($utmSource));
    $utmMedium = strtolower(trim($utmMedium));
    if ($utmSource !== '') {
        $label = substr(preg_replace('/[^a-z0-9\-_. ]/', '', $utmSource), 0, 40);
        if ($utmMedium === 'fiche' || str_contains($utmSource, 'gbp') || str_contains($utmSource, 'fiche')) {
            return ['Fiche Google', 'fiche'];
        }
        return [$label !== '' ? $label : 'campagne', 'campagne'];
    }

    $host = strtolower((string) parse_url($referrer, PHP_URL_HOST));
    $host = preg_replace('/^www\./', '', $host);
    $own = preg_replace('/^www\./', '', strtolower((string) parse_url(site_url(), PHP_URL_HOST)));
    if ($host === '' || $host === $own) {
        return ['Accès direct', 'direct'];
    }

    $ai = [
        'chatgpt.com' => 'ChatGPT', 'chat.openai.com' => 'ChatGPT', 'perplexity.ai' => 'Perplexity',
        'claude.ai' => 'Claude', 'gemini.google.com' => 'Gemini', 'copilot.microsoft.com' => 'Copilot',
        'chat.mistral.ai' => 'Le Chat (Mistral)', 'you.com' => 'You.com',
    ];
    foreach ($ai as $needle => $label) {
        if ($host === $needle || str_ends_with($host, '.' . $needle)) {
            return [$label, 'ia'];
        }
    }
    $search = [
        'google.' => 'Google', 'bing.com' => 'Bing', 'duckduckgo.com' => 'DuckDuckGo', 'qwant.com' => 'Qwant',
        'ecosia.org' => 'Ecosia', 'yahoo.' => 'Yahoo', 'search.brave.com' => 'Brave', 'startpage.com' => 'Startpage',
    ];
    foreach ($search as $needle => $label) {
        if (str_contains($host, $needle)) {
            return [$label, 'recherche'];
        }
    }
    $social = [
        'facebook.com' => 'Facebook', 'instagram.com' => 'Instagram', 'linkedin.com' => 'LinkedIn', 'lnkd.in' => 'LinkedIn',
        't.co' => 'X (Twitter)', 'x.com' => 'X (Twitter)', 'tiktok.com' => 'TikTok', 'youtube.com' => 'YouTube',
        'nextdoor.' => 'Nextdoor', 'whatsapp.com' => 'WhatsApp',
    ];
    foreach ($social as $needle => $label) {
        if ($host === $needle || str_ends_with($host, '.' . $needle) || str_contains($host, $needle)) {
            return [$label, 'social'];
        }
    }
    return [substr($host, 0, 40), 'site'];
}

function device_type(int $width, string $ua): string
{
    if ($width > 0) {
        return $width < 768 ? 'mobile' : ($width < 1100 ? 'tablette' : 'ordinateur');
    }
    return preg_match('/mobile|android|iphone/i', $ua) ? 'mobile' : 'ordinateur';
}

/** Enregistre une page vue (appelé par le script du site). */
function track_pageview(array $in): void
{
    $ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
    if (is_bot($ua)) {
        return;
    }
    $path = clean_path((string) ($in['p'] ?? '/'));
    if (str_starts_with($path, '/admin') || str_starts_with($path, '/api') || $path === '/merci') {
        return;
    }
    $visitor = visitor_hash();
    $day = date('Y-m-d');

    $count = db()->prepare('SELECT COUNT(*) FROM pageviews WHERE visitor = ? AND day = ?');
    $count->execute([$visitor, $day]);
    if ((int) $count->fetchColumn() > 300) {
        return; // garde-fou anti-abus
    }

    // Un visiteur garde, pour toute la journée, la provenance de sa première page :
    // sinon chaque clic interne le ferait compter une seconde fois en « accès direct ».
    $first = db()->prepare('SELECT source, channel FROM pageviews WHERE visitor = ? AND day = ? ORDER BY id ASC LIMIT 1');
    $first->execute([$visitor, $day]);
    $origin = $first->fetch();
    if ($origin) {
        [$source, $channel] = [$origin['source'], $origin['channel']];
    } else {
        [$source, $channel] = classify_source((string) ($in['r'] ?? ''), (string) ($in['us'] ?? ''), (string) ($in['um'] ?? ''));
    }
    $campaign = substr(preg_replace('/[^a-zA-Z0-9\-_. ]/', '', (string) ($in['uc'] ?? '')), 0, 80);

    db()->prepare('INSERT INTO pageviews (ts, day, path, source, channel, device, visitor, campaign) VALUES (?,?,?,?,?,?,?,?)')
        ->execute([time(), $day, $path, $source, $channel, device_type((int) ($in['w'] ?? 0), $ua), $visitor, $campaign]);
}

/** Enregistre une action : clic sur le téléphone, sur l'e-mail, envoi de formulaire. */
function track_event(string $type, string $path): void
{
    if (!in_array($type, ['tel', 'whatsapp', 'email', 'form'], true) || is_bot((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''))) {
        return;
    }
    db()->prepare('INSERT INTO events (ts, day, type, path, visitor) VALUES (?,?,?,?,?)')
        ->execute([time(), date('Y-m-d'), $type, clean_path($path), visitor_hash()]);
}

/** Retrouve d'où venait le visiteur du jour (première page vue), pour attribuer une demande. */
function visitor_origin(): array
{
    $stmt = db()->prepare('SELECT source, channel FROM pageviews WHERE visitor = ? AND day = ? ORDER BY id ASC LIMIT 1');
    $stmt->execute([visitor_hash(), date('Y-m-d')]);
    $row = $stmt->fetch();
    return $row ?: ['source' => 'Inconnue', 'channel' => 'direct'];
}
