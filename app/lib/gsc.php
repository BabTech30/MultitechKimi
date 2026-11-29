<?php
/**
 * Positions Google : lecture de Google Search Console par un « compte de service ».
 * Aucune bibliothèque externe ; les résultats sont gardés 12 h pour ne pas ralentir le tableau de bord.
 */

function gsc_settings(): array
{
    $credentials = json_decode((string) setting_get('gsc_credentials', ''), true);
    return [
        'site' => (string) setting_get('gsc_site', ''),
        'credentials' => is_array($credentials) ? $credentials : null,
    ];
}

function gsc_configured(): bool
{
    $s = gsc_settings();
    return $s['site'] !== '' && !empty($s['credentials']['client_email']) && !empty($s['credentials']['private_key']);
}

function gsc_b64(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function gsc_http(string $url, array $headers, string $body): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
    ]);
    $raw = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    if ($raw === false) {
        throw new RuntimeException('Connexion à Google impossible : ' . $error);
    }
    $json = json_decode((string) $raw, true);
    if ($status >= 400) {
        $message = $json['error']['message'] ?? $json['error_description'] ?? ('réponse ' . $status);
        throw new RuntimeException('Google a refusé la demande : ' . (is_string($message) ? $message : 'réponse ' . $status));
    }
    return is_array($json) ? $json : [];
}

/** Échange la clé du compte de service contre un jeton d'accès valable une heure. */
function gsc_access_token(array $credentials): string
{
    $now = time();
    $header = gsc_b64(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
    $claims = gsc_b64(json_encode([
        'iss' => $credentials['client_email'],
        'scope' => 'https://www.googleapis.com/auth/webmasters.readonly',
        'aud' => 'https://oauth2.googleapis.com/token',
        'iat' => $now,
        'exp' => $now + 3600,
    ]));
    if (!openssl_sign($header . '.' . $claims, $signature, $credentials['private_key'], OPENSSL_ALGO_SHA256)) {
        throw new RuntimeException('La clé privée du compte de service est illisible.');
    }
    $jwt = $header . '.' . $claims . '.' . gsc_b64($signature);
    $res = gsc_http('https://oauth2.googleapis.com/token', ['Content-Type: application/x-www-form-urlencoded'],
        http_build_query(['grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $jwt]));
    if (empty($res['access_token'])) {
        throw new RuntimeException('Google n\'a pas renvoyé de jeton d\'accès.');
    }
    return $res['access_token'];
}

function gsc_search_analytics(string $token, string $site, array $body): array
{
    $url = 'https://www.googleapis.com/webmasters/v3/sites/' . rawurlencode($site) . '/searchAnalytics/query';
    $res = gsc_http($url, ['Content-Type: application/json', 'Authorization: Bearer ' . $token], json_encode($body));
    return $res['rows'] ?? [];
}

/**
 * Rapport des 28 derniers jours : requêtes, pages, totaux.
 * Renvoie ['error' => …] en cas d'échec, sans jamais interrompre la page.
 */
function gsc_report(bool $force = false): array
{
    if (!gsc_configured()) {
        return ['configured' => false];
    }
    $stmt = db()->prepare("SELECT fetched_at, payload FROM gsc_cache WHERE k = 'report'");
    $stmt->execute();
    $cached = $stmt->fetch();
    if (!$force && $cached && (time() - (int) $cached['fetched_at']) < 43200) {
        $data = json_decode((string) $cached['payload'], true);
        if (is_array($data)) {
            return $data + ['configured' => true, 'fetched_at' => (int) $cached['fetched_at']];
        }
    }
    $s = gsc_settings();
    try {
        $token = gsc_access_token($s['credentials']);
        // Les données Search Console ont environ deux jours de retard.
        $end = date('Y-m-d', strtotime('-2 days'));
        $start = date('Y-m-d', strtotime('-29 days'));
        $base = ['startDate' => $start, 'endDate' => $end];
        $map = static fn(array $rows) => array_map(static fn($r) => [
            'key' => (string) ($r['keys'][0] ?? ''),
            'clicks' => (int) ($r['clicks'] ?? 0),
            'impressions' => (int) ($r['impressions'] ?? 0),
            'ctr' => 100 * (float) ($r['ctr'] ?? 0),
            'position' => (float) ($r['position'] ?? 0),
        ], $rows);
        $totals = gsc_search_analytics($token, $s['site'], $base);
        $data = [
            'start' => $start,
            'end' => $end,
            'totals' => $map($totals)[0] ?? ['clicks' => 0, 'impressions' => 0, 'ctr' => 0, 'position' => 0],
            'queries' => $map(gsc_search_analytics($token, $s['site'], $base + ['dimensions' => ['query'], 'rowLimit' => 250])),
            'pages' => $map(gsc_search_analytics($token, $s['site'], $base + ['dimensions' => ['page'], 'rowLimit' => 50])),
        ];
        db()->prepare("DELETE FROM gsc_cache WHERE k = 'report'")->execute();
        db()->prepare("INSERT INTO gsc_cache (k, fetched_at, payload) VALUES ('report', ?, ?)")->execute([time(), json_encode($data, JSON_UNESCAPED_UNICODE)]);
        return $data + ['configured' => true, 'fetched_at' => time()];
    } catch (Throwable $e) {
        return ['configured' => true, 'error' => $e->getMessage()];
    }
}

/** Retrouve, pour chaque mot-clé prioritaire, sa ligne dans le rapport (ou null s'il n'apparaît pas encore). */
function gsc_targets(array $queries): array
{
    $norm = static fn(string $s) => trim(preg_replace('/\s+/', ' ', mb_strtolower(strtr($s, ['é' => 'e', 'è' => 'e', 'ê' => 'e', 'à' => 'a', 'â' => 'a', 'î' => 'i', 'ô' => 'o', 'û' => 'u', 'ç' => 'c', '-' => ' ']))));
    $index = [];
    foreach ($queries as $q) {
        $index[$norm($q['key'])] = $q;
    }
    $out = [];
    foreach ((array) cfg('target_keywords', []) as $kw) {
        $out[$kw] = $index[$norm($kw)] ?? null;
    }
    return $out;
}
