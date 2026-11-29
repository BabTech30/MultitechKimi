<?php
/**
 * Tableau de bord /admin. Variables reçues d'index.php : $path, $method.
 */

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

function admin_render(string $view, array $data = []): void
{
    $data['content'] = view('admin/' . $view, $data);
    echo view('admin/layout', $data);
    exit;
}

/** Liste de ce qu'il reste à régler avant ou après la mise en ligne. */
function admin_checklist(): array
{
    $items = [];
    $add = static function (bool $done, string $label, string $help) use (&$items) {
        $items[] = ['done' => $done, 'label' => $label, 'help' => $help];
    };
    $add((bool) cfg('siret'), 'Numéro SIRET renseigné', "Obligatoire dans les mentions légales. Fichier app/config.php, ligne 'siret'.");
    $add((bool) cfg('insurer'), 'Assureur décennale renseigné', "Nom de l'assureur et numéro de police, obligatoires sur devis et factures. Fichier app/config.php, ligne 'insurer'.");
    $add((bool) cfg('site_url'), 'Adresse officielle du site fixée', "Une fois le domaine acheté : fichier app/config.local.php, ligne 'site_url'.");
    $add(str_starts_with(site_url(), 'https://'), 'Site servi en HTTPS', "Activez le certificat SSL gratuit dans hPanel (Hostinger) > Sécurité > SSL.");
    $add((bool) cfg('google_business_url'), 'Fiche Google Business créée et reliée', "Indispensable pour apparaître sur Google Maps. Créez-la sur business.google.com puis collez son adresse dans app/config.php.");
    $add(gsc_configured(), 'Google Search Console connectée', "Permet d'afficher vos positions Google ici. Voir l'onglet « Positions Google ».");
    return $items;
}

// --- Première installation : création du compte ------------------------------
if ($path === '/admin/installation') {
    if (admin_exists()) {
        redirect('/admin/connexion');
    }
    $error = '';
    if ($method === 'POST') {
        csrf_check();
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if (mb_strlen($username) < 3) {
            $error = "L'identifiant doit contenir au moins 3 caractères.";
        } elseif (strlen($password) < 12) {
            $error = 'Le mot de passe doit contenir au moins 12 caractères.';
        } elseif ($password !== (string) ($_POST['password2'] ?? '')) {
            $error = 'Les deux mots de passe ne sont pas identiques.';
        } else {
            admin_create($username, $password);
            admin_login($username, $password);
            redirect('/admin');
        }
    }
    admin_render('setup', ['title' => 'Installation', 'error' => $error, 'bare' => true]);
}

// --- Connexion / déconnexion --------------------------------------------------
if ($path === '/admin/connexion') {
    if (!admin_exists()) {
        redirect('/admin/installation');
    }
    if (admin_logged_in()) {
        redirect('/admin');
    }
    $error = '';
    if ($method === 'POST') {
        csrf_check();
        if (login_blocked()) {
            $error = 'Trop de tentatives. Réessayez dans un quart d\'heure.';
        } elseif (admin_login((string) ($_POST['username'] ?? ''), (string) ($_POST['password'] ?? ''))) {
            redirect('/admin');
        } else {
            $error = 'Identifiant ou mot de passe incorrect.';
        }
    }
    admin_render('login', ['title' => 'Connexion', 'error' => $error, 'bare' => true]);
}

if ($path === '/admin/deconnexion' && $method === 'POST') {
    csrf_check();
    admin_logout();
    redirect('/admin/connexion');
}

admin_require();

$days = (int) ($_GET['p'] ?? 30);
if (!in_array($days, [7, 30, 90], true)) {
    $days = 30;
}
[$from, $to] = stats_range($days);
[$prevFrom, $prevTo] = stats_range($days, 1);
$newLeads = stats_lead_counts()['nouveau'];

// --- Vue d'ensemble -----------------------------------------------------------
if ($path === '/admin') {
    admin_render('dashboard', [
        'title' => "Vue d'ensemble", 'nav' => 'dashboard', 'days' => $days, 'newLeads' => $newLeads,
        'kpis' => stats_kpis($from, $to), 'prev' => stats_kpis($prevFrom, $prevTo),
        'daily' => stats_daily($from, $to),
        'pages' => stats_pages($from, $to, 8),
        'sources' => stats_sources($from, $to),
        'latest' => db()->query('SELECT * FROM leads ORDER BY created_at DESC LIMIT 5')->fetchAll(),
        'checklist' => admin_checklist(),
    ]);
}

// --- Audience détaillée -------------------------------------------------------
if ($path === '/admin/audience') {
    admin_render('audience', [
        'title' => 'Audience', 'nav' => 'audience', 'days' => $days, 'newLeads' => $newLeads,
        'kpis' => stats_kpis($from, $to),
        'daily' => stats_daily($from, $to),
        'pages' => stats_pages($from, $to, 40),
        'sources' => stats_sources($from, $to),
        'devices' => stats_devices($from, $to),
    ]);
}

// --- Demandes : liste, export, fiche ------------------------------------------
if ($path === '/admin/demandes' || $path === '/admin/demandes.csv') {
    $where = [];
    $params = [];
    $status = (string) ($_GET['statut'] ?? '');
    $type = (string) ($_GET['profil'] ?? '');
    if (isset(LEAD_STATUSES[$status])) {
        $where[] = 'status = ?';
        $params[] = $status;
    }
    if ($type === 'pro') {
        $where[] = "client_type <> 'particulier'";
    } elseif (isset(CLIENT_TYPES[$type])) {
        $where[] = 'client_type = ?';
        $params[] = $type;
    }
    $sql = 'SELECT * FROM leads' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY created_at DESC';

    if ($path === '/admin/demandes.csv') {
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="demandes-multitech34-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        // Neutralise les formules qu'un tableur exécuterait (cellule commençant par = + - @).
        $safe = static fn($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : (string) $v;
        fputcsv($out, ['Date', 'Statut', 'Profil', 'Nom', 'Société', 'Téléphone', 'E-mail', 'Besoin', 'Urgence', 'Ville', 'Lots', 'Message', 'Page', 'Provenance', 'Montant', 'Notes'], ';', '"', '');
        foreach ($stmt as $l) {
            fputcsv($out, array_map($safe, [
                date('d/m/Y H:i', (int) $l['created_at']), LEAD_STATUSES[$l['status']] ?? $l['status'], CLIENT_TYPES[$l['client_type']] ?? $l['client_type'],
                $l['name'], $l['company'], $l['phone'], $l['email'], LEAD_SERVICES[$l['service']] ?? $l['service'], LEAD_URGENCIES[$l['urgency']] ?? $l['urgency'],
                $l['city'], $l['lots'], $l['message'], $l['page'], $l['source'], $l['amount'], $l['notes'],
            ]), ';', '"', '');
        }
        exit;
    }

    $stmt = db()->prepare($sql . ' LIMIT 300');
    $stmt->execute($params);
    admin_render('leads', [
        'title' => 'Demandes', 'nav' => 'leads', 'newLeads' => $newLeads,
        'leads' => $stmt->fetchAll(), 'counts' => stats_lead_counts(), 'status' => $status, 'type' => $type,
    ]);
}

if (preg_match('#^/admin/demandes/(\d+)$#', $path, $m)) {
    $id = (int) $m[1];
    $stmt = db()->prepare('SELECT * FROM leads WHERE id = ?');
    $stmt->execute([$id]);
    $lead = $stmt->fetch();
    if (!$lead) {
        http_response_code(404);
        admin_render('message', ['title' => 'Demande introuvable', 'nav' => 'leads', 'newLeads' => $newLeads, 'message' => "Cette demande n'existe pas ou a été supprimée."]);
    }
    if ($method === 'POST') {
        csrf_check();
        if (($_POST['action'] ?? '') === 'delete') {
            db()->prepare('DELETE FROM leads WHERE id = ?')->execute([$id]);
            redirect('/admin/demandes');
        }
        $status = isset(LEAD_STATUSES[$_POST['status'] ?? '']) ? $_POST['status'] : $lead['status'];
        $amount = max(0, min(10000000, (int) ($_POST['amount'] ?? 0)));
        $notes = mb_substr(trim((string) ($_POST['notes'] ?? '')), 0, 5000);
        db()->prepare('UPDATE leads SET status = ?, amount = ?, notes = ?, updated_at = ? WHERE id = ?')->execute([$status, $amount, $notes, time(), $id]);
        redirect('/admin/demandes/' . $id . '?ok=1');
    }
    admin_render('lead', ['title' => 'Demande n° ' . $id, 'nav' => 'leads', 'newLeads' => $newLeads, 'lead' => $lead, 'saved' => isset($_GET['ok'])]);
}

// --- Positions Google ---------------------------------------------------------
if ($path === '/admin/google') {
    $notice = '';
    $error = '';
    if ($method === 'POST') {
        csrf_check();
        $action = (string) ($_POST['action'] ?? '');
        if ($action === 'save') {
            $site = trim((string) ($_POST['site'] ?? ''));
            $json = trim((string) ($_POST['credentials'] ?? ''));
            $decoded = json_decode($json, true);
            if ($site === '' || !preg_match('#^(sc-domain:[a-z0-9.\-]+|https?://[^\s]+/)$#i', $site)) {
                $error = "La propriété doit être de la forme « sc-domain:mondomaine.fr » ou « https://www.mondomaine.fr/ » (avec la barre finale).";
            } elseif ($json !== '' && (!is_array($decoded) || empty($decoded['client_email']) || empty($decoded['private_key']))) {
                $error = "Le contenu collé n'est pas un fichier de clé JSON de compte de service valide.";
            } else {
                setting_set('gsc_site', $site);
                if ($json !== '') {
                    setting_set('gsc_credentials', json_encode(['client_email' => $decoded['client_email'], 'private_key' => $decoded['private_key']]));
                }
                $notice = 'Réglages enregistrés.';
            }
        } elseif ($action === 'disconnect') {
            setting_set('gsc_credentials', '');
            db()->exec("DELETE FROM gsc_cache");
            $notice = 'Connexion à Google supprimée.';
        }
    }
    $report = gsc_report($method === 'POST' && ($_POST['action'] ?? '') === 'refresh' || $notice !== '');
    admin_render('google', [
        'title' => 'Positions Google', 'nav' => 'google', 'newLeads' => $newLeads,
        'report' => $report, 'settings' => gsc_settings(), 'notice' => $notice, 'error' => $error,
        'targets' => !empty($report['queries']) ? gsc_targets($report['queries']) : array_fill_keys((array) cfg('target_keywords', []), null),
    ]);
}

// --- Réglages -----------------------------------------------------------------
if ($path === '/admin/reglages') {
    $notice = '';
    $error = '';
    if ($method === 'POST') {
        csrf_check();
        $new = (string) ($_POST['password'] ?? '');
        $stmt = db()->prepare('SELECT pass_hash FROM admins WHERE id = ?');
        $stmt->execute([$_SESSION['admin_id']]);
        if (!password_verify((string) ($_POST['current'] ?? ''), (string) $stmt->fetchColumn())) {
            $error = 'Le mot de passe actuel est incorrect.';
        } elseif (strlen($new) < 12) {
            $error = 'Le nouveau mot de passe doit contenir au moins 12 caractères.';
        } elseif ($new !== (string) ($_POST['password2'] ?? '')) {
            $error = 'Les deux mots de passe ne sont pas identiques.';
        } else {
            db()->prepare('UPDATE admins SET pass_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
            $notice = 'Mot de passe modifié.';
        }
    }
    admin_render('settings', ['title' => 'Réglages', 'nav' => 'settings', 'newLeads' => $newLeads, 'checklist' => admin_checklist(), 'notice' => $notice, 'error' => $error]);
}

http_response_code(404);
admin_render('message', ['title' => 'Page introuvable', 'nav' => '', 'newLeads' => $newLeads, 'message' => "Cette page du tableau de bord n'existe pas."]);
