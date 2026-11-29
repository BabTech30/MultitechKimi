# Multitech34 — site et tableau de bord

Site de **Multitech34** (Bastien Ferrer, Lattes) : dépannage et maintenance multitechnique
à Montpellier et alentours — plomberie, chauffage, climatisation, électricité — pour les
syndics, bailleurs, agences immobilières et particuliers.

## Ce que contient le projet

| Partie | Rôle |
|---|---|
| **Site public** (31 pages) | 7 pages dépannage par métier, espace professionnels (6 pages), 8 pages villes, tarifs, 4 guides, contact, à propos, mentions légales |
| **Formulaire de demande** | Enregistré en base, envoyé par e-mail, protégé contre le spam |
| **Mesure d'audience** | Maison, sans cookie, sans service tiers (donc sans bandeau de consentement) |
| **Tableau de bord** `/admin` | Visites, sources, clics d'appel, suivi des demandes, export CSV, positions Google |
| **Référencement technique** | Balises, données structurées, `sitemap.xml`, `robots.txt`, `llms.txt` générés automatiquement |

Technologie : PHP 8 sans dépendance, base SQLite (ou MySQL), CSS et JavaScript écrits à la main.
Rien à compiler, rien à installer : compatible avec un hébergement mutualisé Hostinger.

## Où modifier quoi

| Je veux changer… | Fichier |
|---|---|
| Téléphone, adresse, SIRET, tarifs, certifications, mots-clés suivis | `app/config.php` |
| Le texte d'une page dépannage | `app/content/services.php` |
| Le texte d'une page professionnels | `app/content/pros.php` |
| Une page ville (ou en ajouter une) | `app/content/cities.php` |
| Un guide (ou en ajouter un) | `app/content/guides.php` |
| Les couleurs, la mise en forme | `assets/css/site.css` |
| Le domaine, la base MySQL (réglages serveur) | `app/config.local.php` (à créer d'après `config.local.example.php`) |

Ajouter une entrée dans un fichier de `app/content/` crée la page, son lien dans le menu
et sa ligne dans le sitemap.

## Organisation des dossiers

```
index.php              point d'entrée unique (toutes les adresses passent ici)
.htaccess              réécriture d'adresses, HTTPS, cache, sécurité
app/                   code et contenus — inaccessible depuis le web
  config.php           informations de l'entreprise
  content/             textes des pages
  lib/                 base de données, audience, demandes, connexion, Google
  views/               gabarits des pages et du tableau de bord
assets/                CSS, JavaScript, images
storage/               base de données — inaccessible depuis le web, jamais envoyée sur GitHub
docs/                  guides de mise en ligne et plan de référencement
```

## Tester sur son ordinateur

```
php -S localhost:8000 index.php
```

Puis ouvrir `http://localhost:8000`. Le tableau de bord est sur `/admin`
(la première visite propose de créer l'identifiant et le mot de passe).

## Documentation

- `docs/DEPLOIEMENT-HOSTINGER.md` — mise en ligne pas à pas
- `docs/PLAN-REFERENCEMENT.md` — plan d'action pour le référencement, hors du site compris
