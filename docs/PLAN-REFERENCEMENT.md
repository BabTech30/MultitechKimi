# Plan de référencement Multitech34

Objectif : devenir visible à Montpellier sur le dépannage et le multitechnique, en priorité
auprès des syndics, bailleurs et agences immobilières.

**Ce qu'il faut savoir d'abord.** Personne ne peut garantir une position sur Google. Le site
refait couvre la partie technique et éditoriale ; mais sur les recherches d'urgence, l'essentiel
des clics part vers la **carte Google (fiches d'établissement)**, puis vers les annuaires. Le site
seul ne suffit donc pas : les étapes 1 à 4 ci-dessous comptent autant que lui, et elles dépendent
de vous.

## Ce que montre l'étude des concurrents (novembre 2026)

Méthode : recherches web génériques et lecture de 18 sites locaux. Ce ne sont pas des positions
Google mesurées, et la carte Google n'a pas pu être observée.

- **Les annuaires occupent beaucoup de place** : Obat, PagesJaunes, Mappy, MesDépanneurs,
  118 000, AlloVoisins. Y être inscrit est indispensable.
- **Les artisans qui ressortent** ont une page par métier avec la ville dans l'adresse et le
  titre, des tarifs affichés, une FAQ. C'est la structure adoptée ici.
- **Presque personne ne s'adresse vraiment aux syndics et aux bailleurs.** Sur 18 sites lus,
  la moitié n'a aucune page pour eux ; aucun ne réunit sur une même page les quatre métiers,
  l'astreinte, le compte rendu photo et une offre par type de client. Les recherches
  « plombier syndic copropriété Montpellier » ou « contrat maintenance copropriété Montpellier »
  renvoient surtout des annuaires. **C'est votre meilleure ouverture.**
- **« Multitechnique Montpellier » est peu disputé** par des pages commerciales locales, mais
  une partie des recherches concerne des offres d'emploi.
- **Défauts fréquents chez les concurrents** : promesses contradictoires (« 24h/24 » avec des
  horaires de bureau), avis Google non affichés, SIRET absent, textes de gabarit oubliés.
  Être simplement exact et cohérent est déjà un avantage.

## Étape 1 — Nom de domaine (cette semaine)

Recommandation : **`multitech34.fr`** s'il est disponible. Il est court, c'est votre marque, il
se dicte au téléphone et tient sur un véhicule. Avoir les mots-clés dans le domaine
(`multi-technique-montpellier.fr`) n'apporte plus d'avantage notable ; si vous le voulez aussi,
achetez-le et redirigez-le vers le premier.

Ensuite : mise en ligne (voir `DEPLOIEMENT-HOSTINGER.md`).

## Étape 2 — Fiche Google Business (priorité absolue)

Vous n'en avez pas encore : c'est le premier frein à votre visibilité locale.

1. Créez la fiche sur business.google.com au nom exact **Multitech34**.
2. Catégorie principale : **Plombier**. Catégories secondaires : Chauffagiste, Service de
   réparation de climatisation, Électricien, Service de débouchage.
3. Renseignez la zone desservie (les communes du site), les horaires 24h/24, les services et
   leurs prix (reprenez ceux de la page tarifs).
4. Lien du site : `https://www.votre-domaine.fr/?utm_source=google&utm_medium=fiche`
   — le tableau de bord comptera ainsi à part les visites venues de la carte.
5. Ajoutez de vraies photos : vous, le véhicule, des chantiers avant/après, le matériel.
6. Collez l'adresse de la fiche dans `app/config.php` (`google_business_url`).

## Étape 3 — Avis clients (en continu)

Le site n'affiche aujourd'hui **aucun avis et aucune note**, parce que vous n'en avez pas encore
de réels. Les faux avis de l'ancienne version ont été retirés : ils sont interdits
(pratique commerciale trompeuse) et pénalisés par Google.

- Après chaque intervention réussie, envoyez par SMS le lien d'avis de votre fiche.
- Demandez-en aussi à vos clients professionnels : un avis de gestionnaire de copropriété pèse
  lourd auprès des autres gestionnaires.
- Répondez à chaque avis, y compris aux mauvais.
- Dès 10 avis environ, nous pourrons afficher la note et quelques avis sur le site.

## Étape 4 — Annuaires (une demi-journée)

Inscrivez l'entreprise avec **exactement** le même nom, la même adresse et le même téléphone
que sur le site :

- Indispensables : PagesJaunes, Mappy, Bing Places, Apple Business Connect, 118 000, 118 712.
- Métier : Obat (annuaire travaux, très présent sur vos requêtes), Houzz, AlloVoisins ;
  l'annuaire officiel des professionnels RGE (France Rénov') si vous n'y figurez pas déjà.
- Plateformes de mise en relation (MesDépanneurs, etc.) : ce sont des apporteurs d'affaires
  payants, à évaluer comme un canal commercial, pas comme du référencement.

## Étape 5 — Search Console

Voir `DEPLOIEMENT-HOSTINGER.md`, étape 8. Soumettez le sitemap, puis suivez vos mots-clés dans
`/admin/google`.

## Étape 6 — Prospection des professionnels

Le site convainc ; il ne remplace pas la prise de contact.

- Listez les syndics et agences de gestion de Montpellier, Lattes et du littoral.
- Envoyez-leur un message court renvoyant vers la page qui les concerne
  (`/professionnels/syndic-copropriete`, `/professionnels/agences-immobilieres`…)
  et proposez une intervention test.
- Profil LinkedIn à votre nom, avec le lien du site.
- Chaque demande reçue arrive dans `/admin/demandes` avec le profil (syndic, bailleur, agence)
  et la page d'origine : vous verrez ce qui fonctionne.

## Décisions à prendre pour renforcer les pages professionnels

Ces points n'ont pas été inventés ; ils attendent votre réponse :

1. **Délais garantis.** Quels délais pouvez-vous vraiment tenir par niveau d'urgence
   (fuite active, panne de chauffage, demande courante) ? Aucun concurrent n'en affiche de
   cohérents : c'est un argument fort, à condition de les respecter.
2. **Grille tarifaire professionnelle** en HT : taux horaire, déplacement, majorations
   soir et week-end.
3. **Majoration de nuit et de week-end pour les particuliers** : si elle existe, il faut
   l'afficher sur la page tarifs.
4. **WhatsApp** : souhaitez-vous recevoir des photos de panne sur ce numéro ? Plusieurs
   concurrents le proposent.
5. **Références** : des syndics ou agences clients acceptent-ils d'être cités ?
6. **Ancienneté** : l'ancien site annonçait « 10+ années d'expérience ». Cette mention a été
   retirée faute de confirmation ; donnez l'année de création pour la réintégrer.

## Contenus à ajouter ensuite

Par ordre d'intérêt :

1. **Études de cas** (6 à 10) : un sinistre réel, daté, localisé, avec photos avant/après.
   C'est ce qui manque le plus au site aujourd'hui, et ce que personne ne peut copier.
2. **Photos réelles** partout où c'est pertinent (le site n'utilise volontairement aucune
   image de banque d'images).
3. **Pages par symptôme** : « chauffe-eau qui disjoncte », « plus d'eau chaude »,
   « fuite sous carrelage », « WC bouché ».
4. **Guides** : qui paie la recherche de fuite ; prix d'un débouchage à Montpellier ;
   eau calcaire à Montpellier ; ce que le syndic peut engager sans vote en assemblée.
5. **Pages par quartier de Montpellier** (Port Marianne, Antigone, Écusson…), uniquement là
   où vous avez des interventions réelles à raconter. Aucun concurrent lu n'en a.

Un guide ou une étude de cas par mois est un bon rythme.

## Points à relire dans les textes actuels

- **Pages villes** : les noms de secteurs ont été cités de mémoire. Vérifiez notamment Palavas
  (Le Prévost, Les Quatre Canaux), La Grande-Motte (Point Zéro, Le Golf), Castelnau
  (Mas de Rochet, Sablassou, Eurêka), Saint-Jean-de-Védas (Saint-Jean-le-Sec, Le Rieucoulon),
  Pérols (Le Fenouillet, Port de Pérols).
- **Mauguio-Carnon et Saint-Jean-de-Védas** ont été ajoutées à votre zone : retirez-les de
  `app/content/cities.php` si vous n'y intervenez pas.
- **Engagements écrits pour vous** à confirmer : récupération de clés auprès d'une agence ou
  d'un gardien, remise en service avant saison sur le littoral, présence possible lors du
  passage de l'expert d'assurance, pose d'adoucisseurs, nettoyage haute pression des
  canalisations, inspection par caméra.
- **Guides juridiques** (dégât des eaux, obligations d'entretien) : rédigés avec prudence et
  renvoyant aux textes, mais à faire relire par votre assureur ou un juriste avant de vous en
  prévaloir auprès de clients.

## Ce qu'il faut regarder chaque mois dans le tableau de bord

| Question | Où regarder |
|---|---|
| Le site apporte-t-il des contacts ? | Vue d'ensemble : clics téléphone + demandes, taux de contact |
| Les professionnels viennent-ils ? | Vue d'ensemble : « Dont professionnels » ; Demandes > filtre Professionnels |
| Quelles pages rapportent ? | « Les pages qui rapportent » : appels et demandes par page |
| D'où viennent les visiteurs ? | Canaux : moteurs de recherche, fiche Google, assistants IA |
| Est-ce que je monte sur Google ? | Positions Google : mots-clés prioritaires |
| Qu'est-ce que ça m'a rapporté ? | Renseignez le montant des demandes gagnées : « Chiffre gagné » |

À noter : la mesure d'audience ne donne pas la ville des visiteurs (il faudrait une base de
géolocalisation externe). Les recherches par commune se lisent dans « Positions Google ».
