# Mise en ligne sur Hostinger

Les noms de menus de hPanel évoluent ; si un intitulé diffère, cherchez le terme le plus proche.

## 1. Acheter et relier le nom de domaine

1. hPanel > **Domaines** : achetez le domaine choisi (voir `PLAN-REFERENCEMENT.md`, étape 1).
2. Rattachez-le à votre hébergement.
3. hPanel > **Sécurité > SSL** : activez le certificat gratuit et attendez qu'il soit « Actif ».

## 2. Régler PHP

hPanel > **Avancé > Configuration PHP** : choisissez **PHP 8.2 ou plus récent**.
Les extensions nécessaires (`pdo_sqlite`, `curl`, `openssl`, `mbstring`) sont activées par défaut.

## 3. Publier le site depuis GitHub

1. hPanel > **Avancé > Git**.
2. Dépôt : `https://github.com/BabTech30/MultitechKimi.git` — branche : celle que vous avez validée
   (`main` une fois les modifications fusionnées).
3. Répertoire d'installation : laissez vide pour publier dans `public_html`. Ce dossier doit être vide.
4. Cliquez sur **Créer**, puis **Déployer**.
5. Activez le **déploiement automatique** : hPanel donne une adresse de « webhook » à coller dans
   GitHub > Settings > Webhooks. Chaque modification envoyée sur GitHub est alors publiée toute seule.

Si le dépôt GitHub est privé, hPanel fournit une clé SSH à ajouter dans
GitHub > Settings > Deploy keys.

Sans Git : téléchargez le dépôt en ZIP et déposez son contenu dans `public_html` avec le
gestionnaire de fichiers. **N'oubliez pas le fichier `.htaccess`** (les fichiers commençant par un
point sont parfois masqués).

## 4. Fixer l'adresse officielle

Dans le gestionnaire de fichiers, dossier `app/` : copiez `config.local.example.php` en
`config.local.php` et renseignez :

```php
return [
    'site_url' => 'https://www.votre-domaine.fr',
];
```

Ce fichier reste sur le serveur ; il n'est jamais écrasé par un déploiement.

## 5. Créer l'accès au tableau de bord — à faire tout de suite

Ouvrez `https://www.votre-domaine.fr/admin`. La première visite demande de choisir un
identifiant et un mot de passe (12 caractères minimum). **Faites-le dès la mise en ligne** :
tant que ce compte n'existe pas, la première personne à ouvrir cette page peut le créer.

## 6. Vérifier que tout fonctionne

- [ ] La page d'accueil s'affiche en `https://`.
- [ ] `https://www.votre-domaine.fr/app/config.php` répond « accès interdit » (403).
- [ ] `https://www.votre-domaine.fr/storage/multitech34.sqlite` répond 403 ou 404.
- [ ] Envoyez une demande depuis le formulaire : elle apparaît dans `/admin/demandes`.
- [ ] Vous recevez l'e-mail de notification (vérifiez aussi les courriers indésirables).

**Si l'e-mail n'arrive pas** : créez dans hPanel > E-mails la boîte `no-reply@votre-domaine.fr`
(c'est l'expéditeur utilisé par le site). L'envoi d'e-mails n'a pas pu être testé en conditions
réelles avant la mise en ligne ; les demandes restent de toute façon enregistrées dans le tableau de bord.

**Si les dossiers `app/` ou `storage/` sont accessibles** : le fichier `.htaccess` n'a pas été
copié ou n'est pas pris en compte — ne laissez pas le site en ligne dans cet état.

## 7. Compléter les informations légales

Dans `app/config.php` : `siret`, `legal_form`, `insurer` (assureur décennale et numéro de police).
Dans `app/views/pages/legal.php` : coordonnées du médiateur de la consommation.
Vérifiez aussi la raison sociale de l'hébergeur indiquée ligne `host_name` (elle figure sur vos
factures Hostinger).

## 8. Connecter Google Search Console (positions Google)

1. **Search Console** (search.google.com/search-console) : ajoutez une propriété de type
   « Domaine », validez-la avec l'enregistrement DNS proposé (hPanel > Domaines > DNS).
   Soumettez ensuite le sitemap : `https://www.votre-domaine.fr/sitemap.xml`.
2. **Google Cloud** (console.cloud.google.com) : créez un projet ; menu « API et services >
   Bibliothèque », activez **Google Search Console API**.
3. « API et services > Identifiants > Créer des identifiants > **Compte de service** ».
   Une fois créé : onglet **Clés > Ajouter une clé > JSON**. Un fichier `.json` est téléchargé.
4. Retour dans Search Console > **Paramètres > Utilisateurs et autorisations > Ajouter** :
   collez l'adresse e-mail du compte de service (`…@….iam.gserviceaccount.com`), accès « Restreint ».
5. Dans `/admin/google` : propriété = `sc-domain:votre-domaine.fr`, puis collez tout le contenu du
   fichier JSON. Enregistrez.

Les premières données apparaissent quelques jours après la mise en ligne. Cette connexion a été
vérifiée jusqu'à l'échange avec Google, mais pas avec un vrai compte : si un message d'erreur
s'affiche, il indique la cause renvoyée par Google.

## Utiliser MySQL plutôt que SQLite (facultatif)

SQLite suffit largement pour ce site. Pour passer à MySQL : créez une base dans hPanel >
Bases de données, puis renseignez le bloc `db` de `app/config.local.php` (modèle dans
`config.local.example.php`). Les tables se créent seules à la première visite.

## Sauvegarde

Toutes les données (demandes, audience, compte) tiennent dans un fichier :
`storage/multitech34.sqlite`. Téléchargez-le de temps en temps, ou activez les sauvegardes
automatiques de Hostinger.
