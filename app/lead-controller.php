<?php
/** Réception du formulaire de demande d'intervention / de devis. */

// Le formulaire doit venir de notre propre site.
$origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
if ($origin !== '' && parse_url($origin, PHP_URL_HOST) !== parse_url(site_url(), PHP_URL_HOST)) {
    http_response_code(403);
    exit('Requête refusée.');
}

[$data, $errors] = lead_validate($_POST);

// Pot de miel : champ invisible que seuls les robots remplissent → on fait semblant d'accepter.
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    redirect('/merci', 303);
}

$age = form_token_age((string) ($_POST['_t'] ?? ''));
if ($age === null || $age < 3 || $age > 172800) {
    $errors['form'] = 'Le formulaire a expiré ou a été envoyé trop vite. Merci de le valider à nouveau.';
}
if (!$errors && lead_rate_limited()) {
    $errors['form'] = 'Vous avez déjà envoyé plusieurs demandes. Pour aller plus vite, appelez-nous au ' . cfg('phone_display') . '.';
}

if ($errors) {
    render_page('pages/contact', [
        'meta' => ['title' => 'Vérifiez votre demande | ' . cfg('brand'), 'description' => '', 'path' => '/contact', 'noindex' => true],
        'crumbs' => ['Accueil' => '/', 'Contact' => '/contact'],
        'errors' => $errors,
        'old' => $data,
        'active' => 'contact',
    ], 422);
    exit;
}

lead_create($data);
redirect('/merci', 303);
