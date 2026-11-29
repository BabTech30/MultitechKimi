<?php
/** Demandes de devis et d'intervention : validation, enregistrement, notification. */

const CLIENT_TYPES = [
    'particulier' => 'Particulier',
    'syndic'      => 'Syndic de copropriété',
    'bailleur'    => 'Bailleur / gestion locative',
    'agence'      => 'Agence immobilière',
    'autre-pro'   => 'Autre professionnel',
];

const LEAD_SERVICES = [
    'plomberie'     => 'Plomberie / fuite d\'eau',
    'fuite'         => 'Recherche de fuite',
    'debouchage'    => 'Débouchage de canalisation',
    'chauffage'     => 'Chauffage / eau chaude',
    'climatisation' => 'Climatisation / pompe à chaleur',
    'electricite'   => 'Électricité',
    'travaux'       => 'Travaux après dégât des eaux',
    'contrat'       => 'Contrat d\'astreinte ou d\'entretien',
    'autre'         => 'Autre demande',
];

const LEAD_URGENCIES = [
    'urgent'   => 'Urgent — intervention dès que possible',
    '48h'      => 'Sous 48 heures',
    'planifie' => 'À planifier / devis',
];

const LEAD_STATUSES = [
    'nouveau'  => 'Nouveau',
    'contacte' => 'Contacté',
    'devis'    => 'Devis envoyé',
    'gagne'    => 'Gagné',
    'perdu'    => 'Perdu',
];

/** Jeton horodaté glissé dans le formulaire : un robot qui poste en 1 seconde est écarté. */
function form_token(): string
{
    $ts = (string) time();
    return $ts . '.' . substr(hash_hmac('sha256', $ts, app_secret()), 0, 20);
}

function form_token_age(string $token): ?int
{
    $parts = explode('.', $token, 2);
    if (count($parts) !== 2 || !ctype_digit($parts[0])) {
        return null;
    }
    if (!hash_equals(substr(hash_hmac('sha256', $parts[0], app_secret()), 0, 20), $parts[1])) {
        return null;
    }
    return time() - (int) $parts[0];
}

/** Renvoie [données nettoyées, erreurs par champ]. */
function lead_validate(array $in): array
{
    $clean = static fn($v, $max) => mb_substr(trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', (string) $v)), 0, $max);

    $d = [
        'name'        => $clean($in['name'] ?? '', 120),
        'company'     => $clean($in['company'] ?? '', 160),
        'phone'       => $clean($in['phone'] ?? '', 30),
        'email'       => $clean($in['email'] ?? '', 160),
        'client_type' => $clean($in['client_type'] ?? '', 20),
        'service'     => $clean($in['service'] ?? '', 40),
        'urgency'     => $clean($in['urgency'] ?? '', 20),
        'city'        => $clean($in['city'] ?? '', 80),
        'lots'        => $clean($in['lots'] ?? '', 20),
        'message'     => $clean($in['message'] ?? '', 3000),
        'page'        => clean_path((string) ($in['page'] ?? '/')),
    ];
    $errors = [];

    if (mb_strlen($d['name']) < 2) {
        $errors['name'] = 'Indiquez votre nom.';
    }
    $digits = preg_replace('/\D/', '', $d['phone']);
    if (strlen($digits) < 9 || strlen($digits) > 15) {
        $errors['phone'] = 'Indiquez un numéro de téléphone valide.';
    }
    if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Cette adresse e-mail ne semble pas valide.';
    }
    if (!isset(CLIENT_TYPES[$d['client_type']])) {
        $errors['client_type'] = 'Précisez si vous êtes un particulier ou un professionnel.';
    }
    if (!isset(LEAD_SERVICES[$d['service']])) {
        $d['service'] = 'autre';
    }
    if (!isset(LEAD_URGENCIES[$d['urgency']])) {
        $d['urgency'] = 'planifie';
    }
    if (empty($in['consent'])) {
        $errors['consent'] = 'Merci de cocher la case pour que nous puissions vous recontacter.';
    }
    return [$d, $errors];
}

function lead_create(array $d): int
{
    $origin = visitor_origin();
    $now = time();
    $pdo = db();
    $pdo->prepare('INSERT INTO leads (created_at, updated_at, name, company, phone, email, client_type, service, urgency, city, lots, message, page, source, channel, status, amount, notes)
                   VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
        ->execute([$now, $now, $d['name'], $d['company'], $d['phone'], $d['email'], $d['client_type'], $d['service'],
                   $d['urgency'], $d['city'], $d['lots'], $d['message'], $d['page'], $origin['source'], $origin['channel'], 'nouveau', 0, '']);
    $id = (int) $pdo->lastInsertId();
    track_event('form', $d['page']);
    lead_notify($id, $d, $origin);
    return $id;
}

/** Limite : 5 demandes par heure et par visiteur. */
function lead_rate_limited(): bool
{
    $stmt = db()->prepare("SELECT COUNT(*) FROM events WHERE type = 'form' AND visitor = ? AND ts > ?");
    $stmt->execute([visitor_hash(), time() - 3600]);
    return (int) $stmt->fetchColumn() >= 5;
}

/** Prévient par e-mail qu'une demande vient d'arriver. */
function lead_notify(int $id, array $d, array $origin): bool
{
    $to = cfg('notify_email') ?: cfg('email');
    if (!$to) {
        return false;
    }
    $host = preg_replace('/^www\./', '', (string) parse_url(site_url(), PHP_URL_HOST));
    $host = preg_replace('/:\d+$/', '', $host);
    $urgent = $d['urgency'] === 'urgent' ? '[URGENT] ' : '';
    $subject = $urgent . 'Nouvelle demande — ' . CLIENT_TYPES[$d['client_type']] . ' — ' . LEAD_SERVICES[$d['service']];

    $lines = [
        'Nouvelle demande reçue sur le site ' . cfg('brand') . '.',
        '',
        'Nom : ' . $d['name'],
        $d['company'] !== '' ? 'Société : ' . $d['company'] : null,
        'Téléphone : ' . $d['phone'],
        $d['email'] !== '' ? 'E-mail : ' . $d['email'] : null,
        'Profil : ' . CLIENT_TYPES[$d['client_type']],
        $d['lots'] !== '' ? 'Lots gérés : ' . $d['lots'] : null,
        'Besoin : ' . LEAD_SERVICES[$d['service']],
        'Urgence : ' . LEAD_URGENCIES[$d['urgency']],
        $d['city'] !== '' ? 'Ville : ' . $d['city'] : null,
        '',
        'Message :',
        $d['message'] !== '' ? $d['message'] : '(aucun message)',
        '',
        'Page d\'envoi : ' . $d['page'],
        'Provenance : ' . $origin['source'],
        '',
        'Suivre cette demande : ' . url('/admin/demandes/' . $id),
    ];
    $body = implode("\r\n", array_filter($lines, static fn($l) => $l !== null));

    $headers = [
        'From: ' . mb_encode_mimeheader(cfg('brand')) . ' <no-reply@' . $host . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];
    if ($d['email'] !== '') {
        $headers[] = 'Reply-To: ' . $d['email'];
    }
    return @mail($to, mb_encode_mimeheader($subject, 'UTF-8', 'B'), $body, implode("\r\n", $headers));
}
