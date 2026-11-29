<?php
/**
 * Réglages propres au serveur. Copiez ce fichier en « config.local.php »
 * (même dossier) et adaptez. config.local.php n'est jamais envoyé sur GitHub.
 *
 * Tout est facultatif : sans ce fichier, le site fonctionne avec SQLite.
 */
return [
    // Fixer l'adresse officielle du site une fois le domaine acheté :
    // 'site_url' => 'https://www.multitech34.fr',

    // Utiliser MySQL (hPanel Hostinger > Bases de données) au lieu de SQLite :
    // 'db' => [
    //     'driver'   => 'mysql',
    //     'host'     => 'localhost',
    //     'name'     => 'u123456789_multitech',
    //     'user'     => 'u123456789_admin',
    //     'password' => 'mot-de-passe-de-la-base',
    // ],

    // Recevoir les demandes de devis sur une autre adresse :
    // 'notify_email' => 'contact@multitech34.fr',
];
