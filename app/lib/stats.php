<?php
/** Calculs du tableau de bord : audience, conversions, demandes. */

const CHANNEL_LABELS = [
    'recherche' => 'Moteurs de recherche',
    'fiche'     => 'Fiche Google',
    'ia'        => 'Assistants IA',
    'direct'    => 'Accès direct',
    'social'    => 'Réseaux sociaux',
    'site'      => 'Autres sites',
    'campagne'  => 'Campagnes',
];

/** Renvoie [jour de début, jour de fin] pour une période de N jours finissant aujourd'hui (décalée de $offset périodes). */
function stats_range(int $days, int $offset = 0): array
{
    $end = strtotime('today') - $offset * $days * 86400;
    return [date('Y-m-d', $end - ($days - 1) * 86400), date('Y-m-d', $end)];
}

function stats_scalar(string $sql, array $params): int
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

function stats_rows(string $sql, array $params): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function stats_kpis(string $from, string $to): array
{
    $tsFrom = strtotime($from . ' 00:00:00');
    $tsTo = strtotime($to . ' 23:59:59');
    $k = [
        'visitors' => stats_scalar('SELECT COUNT(DISTINCT visitor) FROM pageviews WHERE day BETWEEN ? AND ?', [$from, $to]),
        'views'    => stats_scalar('SELECT COUNT(*) FROM pageviews WHERE day BETWEEN ? AND ?', [$from, $to]),
        'tel'      => stats_scalar("SELECT COUNT(*) FROM events WHERE type = 'tel' AND day BETWEEN ? AND ?", [$from, $to]),
        'whatsapp' => stats_scalar("SELECT COUNT(*) FROM events WHERE type = 'whatsapp' AND day BETWEEN ? AND ?", [$from, $to]),
        'email'    => stats_scalar("SELECT COUNT(*) FROM events WHERE type = 'email' AND day BETWEEN ? AND ?", [$from, $to]),
        'leads'    => stats_scalar('SELECT COUNT(*) FROM leads WHERE created_at BETWEEN ? AND ?', [$tsFrom, $tsTo]),
        'leads_pro' => stats_scalar("SELECT COUNT(*) FROM leads WHERE client_type <> 'particulier' AND created_at BETWEEN ? AND ?", [$tsFrom, $tsTo]),
        'won'      => stats_scalar("SELECT COALESCE(SUM(amount), 0) FROM leads WHERE status = 'gagne' AND created_at BETWEEN ? AND ?", [$tsFrom, $tsTo]),
    ];
    $k['calls'] = $k['tel'] + $k['whatsapp'];
    $k['contacts'] = $k['calls'] + $k['leads'];
    $k['rate'] = $k['visitors'] > 0 ? 100 * $k['contacts'] / $k['visitors'] : 0.0;
    return $k;
}

/** Série quotidienne complète (les jours sans donnée valent 0). */
function stats_daily(string $from, string $to): array
{
    $days = [];
    for ($t = strtotime($from); $t <= strtotime($to); $t += 86400) {
        $days[date('Y-m-d', $t)] = ['visitors' => 0, 'contacts' => 0];
    }
    foreach (stats_rows('SELECT day, COUNT(DISTINCT visitor) AS n FROM pageviews WHERE day BETWEEN ? AND ? GROUP BY day', [$from, $to]) as $r) {
        if (isset($days[$r['day']])) {
            $days[$r['day']]['visitors'] = (int) $r['n'];
        }
    }
    foreach (stats_rows("SELECT day, COUNT(*) AS n FROM events WHERE type IN ('tel', 'whatsapp', 'form') AND day BETWEEN ? AND ? GROUP BY day", [$from, $to]) as $r) {
        if (isset($days[$r['day']])) {
            $days[$r['day']]['contacts'] = (int) $r['n'];
        }
    }
    return $days;
}

/** Pages classées par visiteurs, avec les appels (téléphone + WhatsApp) et demandes qu'elles ont générés. */
function stats_pages(string $from, string $to, int $limit = 12): array
{
    $pages = [];
    foreach (stats_rows('SELECT path, COUNT(*) AS views, COUNT(DISTINCT visitor) AS visitors FROM pageviews WHERE day BETWEEN ? AND ? GROUP BY path ORDER BY visitors DESC', [$from, $to]) as $r) {
        $pages[$r['path']] = ['path' => $r['path'], 'views' => (int) $r['views'], 'visitors' => (int) $r['visitors'], 'tel' => 0, 'form' => 0];
    }
    foreach (stats_rows("SELECT path, type, COUNT(*) AS n FROM events WHERE type IN ('tel', 'whatsapp', 'form') AND day BETWEEN ? AND ? GROUP BY path, type", [$from, $to]) as $r) {
        if (!isset($pages[$r['path']])) {
            $pages[$r['path']] = ['path' => $r['path'], 'views' => 0, 'visitors' => 0, 'tel' => 0, 'form' => 0];
        }
        // Appels et WhatsApp sont regroupés : ce sont deux façons de vous joindre tout de suite.
        $column = $r['type'] === 'form' ? 'form' : 'tel';
        $pages[$r['path']][$column] += (int) $r['n'];
    }
    return array_slice(array_values($pages), 0, $limit);
}

/** Visiteurs et demandes par canal, puis par source détaillée. */
function stats_sources(string $from, string $to): array
{
    $tsFrom = strtotime($from . ' 00:00:00');
    $tsTo = strtotime($to . ' 23:59:59');
    $channels = [];
    foreach (CHANNEL_LABELS as $key => $label) {
        $channels[$key] = ['label' => $label, 'visitors' => 0, 'leads' => 0];
    }
    foreach (stats_rows('SELECT channel, COUNT(DISTINCT visitor) AS n FROM pageviews WHERE day BETWEEN ? AND ? GROUP BY channel', [$from, $to]) as $r) {
        $channels[$r['channel']] ??= ['label' => $r['channel'], 'visitors' => 0, 'leads' => 0];
        $channels[$r['channel']]['visitors'] = (int) $r['n'];
    }
    foreach (stats_rows('SELECT channel, COUNT(*) AS n FROM leads WHERE created_at BETWEEN ? AND ? GROUP BY channel', [$tsFrom, $tsTo]) as $r) {
        $channels[$r['channel']] ??= ['label' => $r['channel'], 'visitors' => 0, 'leads' => 0];
        $channels[$r['channel']]['leads'] = (int) $r['n'];
    }
    uasort($channels, static fn($a, $b) => $b['visitors'] <=> $a['visitors']);
    $detail = stats_rows('SELECT source, channel, COUNT(DISTINCT visitor) AS visitors FROM pageviews WHERE day BETWEEN ? AND ? GROUP BY source, channel ORDER BY visitors DESC LIMIT 15', [$from, $to]);
    return ['channels' => $channels, 'detail' => $detail];
}

function stats_devices(string $from, string $to): array
{
    return stats_rows('SELECT device, COUNT(DISTINCT visitor) AS visitors FROM pageviews WHERE day BETWEEN ? AND ? GROUP BY device ORDER BY visitors DESC', [$from, $to]);
}

function stats_lead_counts(): array
{
    $out = array_fill_keys(array_keys(LEAD_STATUSES), 0);
    foreach (db()->query('SELECT status, COUNT(*) AS n FROM leads GROUP BY status')->fetchAll() as $r) {
        $out[$r['status']] = (int) $r['n'];
    }
    return $out;
}

/** Variation en % entre deux valeurs (null si la période précédente est vide). */
function stats_delta($now, $before): ?float
{
    return $before > 0 ? 100 * ($now - $before) / $before : null;
}

/** Arrondit le haut d'un axe à un nombre « rond ». */
function nice_max(float $v): int
{
    if ($v <= 4) {
        return 4;
    }
    $pow = 10 ** floor(log10($v));
    foreach ([1, 2, 4, 5, 8, 10] as $m) {
        if ($v <= $m * $pow) {
            return (int) ($m * $pow);
        }
    }
    return (int) (10 * $pow);
}

/**
 * Histogramme quotidien en SVG (une seule série : le titre du bloc dit ce qui est tracé).
 * $series : ['2026-11-01' => 12, …]
 */
function svg_daily_bars(array $series, string $color, string $unit): string
{
    $w = 720; $h = 210; $padL = 34; $padR = 8; $padT = 16; $padB = 26;
    $plotW = $w - $padL - $padR; $plotH = $h - $padT - $padB;
    $n = max(1, count($series));
    $max = nice_max((float) max(array_merge([0], array_values($series))));
    $slot = $plotW / $n;
    $bar = min(24, max(2, $slot - 2));
    $peakDay = array_search(max($series), $series, true);

    $out = '<svg class="chart" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" aria-label="' . e($unit) . ' par jour">';
    foreach ([0, .5, 1] as $f) {
        $y = $padT + $plotH * (1 - $f);
        $out .= '<line class="chart__grid" x1="' . $padL . '" x2="' . ($w - $padR) . '" y1="' . $y . '" y2="' . $y . '"/>';
        $out .= '<text class="chart__tick" x="' . ($padL - 6) . '" y="' . ($y + 4) . '" text-anchor="end">' . fr_number($max * $f) . '</text>';
    }
    $i = 0;
    $labelEvery = (int) ceil($n / 7);
    foreach ($series as $day => $value) {
        $x = $padL + $i * $slot + ($slot - $bar) / 2;
        $bh = $max > 0 ? $plotH * $value / $max : 0;
        $y = $padT + $plotH - $bh;
        $ts = strtotime($day);
        $tip = fr_date($ts, false) . ' : ' . fr_number($value) . ' ' . $unit;
        if ($value > 0) {
            $r = min(4, $bar / 2, $bh);
            $out .= '<path fill="' . $color . '" d="M' . round($x, 2) . ' ' . ($padT + $plotH) . 'V' . round($y + $r, 2) . 'q0 -' . $r . ' ' . $r . ' -' . $r . 'h' . round($bar - 2 * $r, 2) . 'q' . $r . ' 0 ' . $r . ' ' . $r . 'V' . ($padT + $plotH) . 'z"/>';
            if ($day === $peakDay) {
                $out .= '<text class="chart__label" x="' . round($x + $bar / 2, 2) . '" y="' . round($y - 5, 2) . '" text-anchor="middle">' . fr_number($value) . '</text>';
            }
        }
        if ($i % $labelEvery === 0) {
            $out .= '<text class="chart__tick" x="' . round($padL + $i * $slot + $slot / 2, 2) . '" y="' . ($h - 8) . '" text-anchor="middle">' . date('d/m', $ts) . '</text>';
        }
        $out .= '<rect class="chart__hit" x="' . round($padL + $i * $slot, 2) . '" y="' . $padT . '" width="' . round($slot, 2) . '" height="' . $plotH . '" data-tip="' . e($tip) . '"><title>' . e($tip) . '</title></rect>';
        $i++;
    }
    return $out . '</svg>';
}
