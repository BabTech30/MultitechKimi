# Proposition de grille tarifaire 2026-2027

**Statut : grille validée par Bastien le 29 novembre 2026 et publiée sur le site**
(pages `/tarifs` et `/professionnels/tarifs-professionnels`), à une exception près : la ligne
« gaz traceur » n'a pas été publiée, l'entreprise n'étant pas équipée.

Ce document garde la trace du raisonnement et des repères de marché. Les prix en vigueur se
modifient à un seul endroit : `app/config.php` (rubriques `prices`, `rates`, `zones`, `pro`).

**Régime de TVA retenu : franchise en base** (« TVA non applicable, art. 293 B du CGI »).
Les prix particuliers sont affichés TTC, les prix professionnels HT, sans TVA ajoutée.
Voir la section 7 pour ce qui change le jour où l'entreprise devient redevable de la TVA.

## 1. Ce que montre le marché local

Relevé du 29 novembre 2026 sur une soixantaine de pages de prix (artisans de Montpellier et de
l'Hérault, réseaux nationaux, plateformes). Limites : beaucoup de ces prix sont des prix d'appel ;
presque rien n'est publié pour les professionnels (contrats, astreinte, remise en état).

| Votre prix actuel | Marché local observé | Position |
|---|---|---|
| Forfait dépannage **89 € TTC**, déplacement inclus | 60–75 € pour ½ h (2 artisans) ; 95–100 € pour le gros du marché ; 153–169 € pour 1 h chez les réseaux nationaux ; facture médiane d'un dépannage dans l'Hérault : **177 € TTC** | Bas |
| Recherche de fuite **149 € TTC** avec caméra thermique, acoustique, rapport | 149–209 € pour une recherche **visuelle** ; **220–480 €** dès qu'il y a des instruments ; jusqu'à 540–649 € avec gaz traceur | **Très bas** |
| Entretien chaudière dès **119 € TTC** | Cœur de marché 130–150 € la visite ; contrats annuels 122–306 € | Bas |
| Entretien climatisation dès **119 € TTC** | Monosplit 109–142 € ; +40 à +90 € par unité supplémentaire | Dans la moyenne |
| Désinfection clim **139 € TTC** | Peu de prix publiés : incluse à 110 €, vapeur 140 €, « microbiologique » 180 € | Dans la moyenne |
| Remplacement chauffe-eau **350 € TTC** de main-d'œuvre | 250–350 € (vertical), 300–450 € (horizontal) | Moyenne haute |

**Lecture.** Vous dites que votre compétence et vos engagements justifient vos tarifs ; or vos
prix affichés sont aujourd'hui parmi les plus bas du marché, surtout la recherche de fuite, qui
est votre prestation la plus technique. Il y a de la marge à reprendre sans sortir du marché.

Autres repères utiles :
- **Taux horaire** local : 60 à 75 € HT (jusqu'à 84 € TTC chez un réseau national).
- **Déplacement** facturé seul : 25 à 65 € HT.
- **Majorations** soir, nuit, week-end : de « aucune » à +50 % ; le plus souvent +20 à +33 %.
- **Professionnels** : les deux artisans qui publient un tarif sont à 50–60 € HT de l'heure plus
  le déplacement ; 75–80 € HT de l'heure pour la recherche de fuite, le chauffage et la clim.

## 2. Principe proposé : trois zones autour de Lattes

Vous partez de Lattes. Le temps de trajet est votre premier coût caché : autant l'afficher
franchement plutôt que de le noyer dans un forfait unique.

| Zone | Communes | Distance approximative depuis Lattes | Déplacement |
|---|---|---|---|
| **1** | Lattes, Montpellier, Pérols, Palavas-les-Flots, Saint-Jean-de-Védas | jusqu'à 8 km environ | Inclus dans le forfait |
| **2** | Castelnau-le-Lez, Mauguio, Carnon | 9 à 12 km environ | + 10 € TTC |
| **3** | La Grande-Motte, Le Grau-du-Roi | 17 à 25 km environ | + 25 € TTC |

Les distances sont des ordres de grandeur à vérifier ; ajustez le découpage à vos trajets réels.

## 3. Proposition — particuliers (prix TTC, TVA 10 %)

### Dépannage

| Prestation | Actuel | Proposé | Pourquoi |
|---|---|---|---|
| Forfait dépannage : déplacement zone 1 + diagnostic (jusqu'à 30 min sur place) | 89 € | **89 €** | C'est votre prix d'appel, déjà connu : on le garde, mais on dit ce qu'il contient |
| Main-d'œuvre au-delà du diagnostic, par quart d'heure entamé | non affiché | **19 € le quart d'heure** (76 € l'heure) | Milieu-haut du marché local ; un dépannage d'une heure revient à 165 €, sous la facture médiane de l'Hérault (177 €) |
| Majoration soir (18 h – 22 h) et samedi | non affichée | **+ 30 %** | Dans la norme locale |
| Majoration nuit (22 h – 7 h), dimanche et jours fériés | non affichée | **+ 50 %** | Norme locale haute ; les réseaux nationaux sont à +46 % dès 18 h |
| Devis de travaux | Gratuit | **Gratuit** | — |

### Recherche de fuite

| Prestation | Actuel | Proposé | Pourquoi |
|---|---|---|---|
| Recherche simple : contrôle visuel, test au compteur, mise en pression | — | **149 €** | Prix d'appel aligné sur le marché |
| Recherche instrumentée : caméra thermique, écoute acoustique, rapport pour l'assurance | 149 € | **290 €** | Marché 220–480 € ; c'est votre savoir-faire le plus rare |
| Avec gaz traceur | — | **390 €** | Marché 280–540 € |

### Débouchage (selon votre équipement)

| Prestation | Proposé | Marché local |
|---|---|---|
| Débouchage manuel WC, évier, douche | **109 €** | 99–140 € |
| Furet électrique | **159 €** | 140–165 € |
| Nettoyage haute pression | **249 €** | 199–390 € |
| Inspection par caméra, vidéo remise | **149 €**, ou offerte avec la haute pression | 100–215 € |

### Eau chaude, chauffage, climatisation

| Prestation | Actuel | Proposé | Marché local |
|---|---|---|---|
| Remplacement de chauffe-eau jusqu'à 200 L vertical, main-d'œuvre, dépose comprise | 350 € | **350 €** | 250–350 € |
| Chauffe-eau horizontal ou 300 L | — | **430 €** | 300–450 € |
| Groupe de sécurité fourni et posé | — | **149 €** | 140–222 € |
| Entretien chaudière gaz, attestation remise | dès 119 € | **139 €** | 130–150 € |
| Entretien pompe à chaleur air-eau | — | **189 €** | 150–270 € |
| Entretien climatisation, 1 unité intérieure | dès 119 € | **129 €** | 109–142 € |
| Unité intérieure supplémentaire | — | **+ 55 €** | +40 à +90 € |
| Hygiène+ : entretien **et** désinfection complète, 1 unité | 139 € | **169 €** | 140–180 € |
| Désembouage | — | **Sur devis, à partir de 490 €** | 390–750 € |

### Électricité

| Prestation | Proposé | Marché local |
|---|---|---|
| Recherche de panne | **Forfait dépannage, 89 €** | 50–146 € |
| Remplacement d'un disjoncteur, fourni et posé | **à partir de 119 €** | 80–150 € |
| Remplacement d'un interrupteur différentiel 30 mA | **à partir de 189 €** | 150–250 € |

## 4. Proposition — professionnels de l'immobilier (prix HT)

Ici, **aucun concurrent local ne publie de grille complète** : c'est l'occasion de vous
distinguer. En contrepartie, il n'existe pas de repère fiable pour les abonnements ; les
montants ci-dessous sont donc plus incertains que ceux des particuliers.

### Trois niveaux de relation

| | **À la demande** | **Compte pro** (gratuit) | **Contrat d'astreinte** |
|---|---|---|---|
| Pour qui | Premier contact, test | Agences, bailleurs, syndics réguliers | Immeubles et parcs suivis |
| Taux horaire plomberie, électricité | 69 € HT | **65 € HT** | **60 € HT** |
| Taux horaire recherche de fuite, chauffage, clim | 82 € HT | **78 € HT** | **72 € HT** |
| Déplacement zone 1 / 2 / 3 | 45 / 55 / 70 € HT | **40 / 50 / 65 € HT** | **Inclus zone 1** ; 15 / 30 € HT zones 2 et 3 |
| Majoration soir et samedi | +30 % | +30 % | **+15 %** |
| Majoration nuit, dimanche, férié | +50 % | +50 % | **+25 %** |
| Priorité sur les urgences | Selon disponibilité | Avant les demandes sans compte | **Avant toute autre demande** |
| Compte rendu photo | Oui | Oui | Oui, plus synthèse périodique |
| Facturation | À l'intervention | Mensuelle regroupée | Mensuelle regroupée |
| Abonnement | — | — | Voir ci-dessous |

### Abonnement du contrat d'astreinte (à valider avec votre temps réel)

| Patrimoine | Proposé |
|---|---|
| Copropriété | **2,50 € HT par lot et par mois, minimum 45 € HT par immeuble** (un immeuble de 40 lots : 100 € HT par mois) |
| Parc locatif diffus | **4 € HT par logement et par mois, minimum 60 € HT** |

Ce que couvre l'abonnement : le numéro prioritaire 24h/24, la priorité absolue, les taux et
majorations réduits, le déplacement en zone 1, la synthèse périodique. Les interventions
restent facturées au temps passé. Repère national, fragile : 50 à 80 € par lot et par an pour
un contrat d'entretien de plomberie en copropriété.

### Forfaits professionnels

| Prestation | Proposé HT | Remarque |
|---|---|---|
| Recherche de fuite en copropriété, rapport inclus | **260 € pour le premier lot, + 60 € par lot supplémentaire visité** | Aucun prix local publié par type de bien |
| Contrôle technique avant relocation (eau chaude, évacuations, joints, VMC, prises, radiateurs), compte rendu photo | **Studio / T2 : 129 € · T3 / T4 : 169 €** | Les réparations se facturent ensuite au tarif du compte |
| Entretien chaudière ou climatisation, par appareil, à partir de 5 logements groupés | **109 €** (soit 119,90 € TTC) | Unité de clim supplémentaire : 45 € |
| Curage préventif de colonnes | **Sur devis** | Marché local : 575 € HT la demi-journée chez un spécialiste équipé |

## 5. Ce que la réglementation impose d'afficher

D'après la circulaire de la CAPEB et la fiche de l'Institut national de la consommation sur
l'arrêté du 24 janvier 2017 (le texte officiel n'a pas pu être consulté directement) :

- Avant toute intervention chez un particulier, et **sur votre site internet**, doivent figurer :
  le taux horaire TTC, la façon de décompter le temps, les prix TTC des forfaits, les frais de
  déplacement, le caractère gratuit ou payant du devis, et les majorations.
- La CAPEB recommande d'afficher les prix TTC aux trois taux de TVA (5,5 %, 10 %, 20 %).
- Un **devis écrit est obligatoire avant toute prestation**, sans montant minimum, y compris en urgence.
- TVA : 10 % pour l'entretien et les réparations dans un logement de plus de deux ans ;
  20 % pour les locaux professionnels, les logements récents et, depuis mars 2025, la fourniture
  et la pose de chaudières à énergie fossile (leur entretien reste à 10 %).
- Les bailleurs et gestionnaires peuvent vous remettre une attestation annuelle couvrant toutes
  leurs adresses, ce qui évite une mention par facture.

**Conséquence** : votre page tarifs actuelle est incomplète tant que le taux horaire, le
déplacement et les majorations n'y figurent pas. Faites valider ces points par votre
expert-comptable ou la CAPEB de l'Hérault ; je ne suis pas juriste.

## 6. Questions posées avant publication (réponses reçues)

Réponses de Bastien : pas de TVA actuellement, passage en SARL envisagé ; équipé d'un furet
électrique, d'une caméra d'inspection et d'un nettoyeur haute pression, pas de gaz traceur ;
grille adoptée ; intervention d'urgence sous 2 à 4 heures selon l'organisation ; objectif de
500 à 800 € par jour avec 2 à 3 dépannages chez des professionnels.

Questions d'origine :

1. **Votre régime de TVA** : êtes-vous assujetti (vous facturez la TVA) ou en franchise
   (micro-entreprise, « TVA non applicable ») ? Toute la présentation HT / TTC en dépend.
2. **Votre équipement** : avez-vous le gaz traceur, un furet électrique, un nettoyeur haute
   pression pour canalisations, une caméra d'inspection ? Je n'afficherai que ce que vous faites
   réellement vous-même.
3. **Votre positionnement** : garder les prix d'appel actuels, ou adopter la grille « valeur »
   ci-dessus (recommandée, vu votre cible professionnelle) ?
4. **Votre engagement de délai** pour les clients sous contrat : par exemple « sur place en moins
   de 2 heures pour une fuite active, zone 1 ». Un chiffre que vous tenez à coup sûr vaut mieux
   qu'un chiffre flatteur.
5. **Votre coût réel** : combien d'interventions faites-vous par jour en moyenne, et quel
   chiffre d'affaires journalier visez-vous ? C'est ce qui permet de vérifier que le taux horaire
   proposé est rentable pour vous, et pas seulement « dans le marché ».

## 7. Deux points de vigilance

**L'objectif de 500 à 800 € par jour.** Avec un compte pro, une intervention type de deux heures
en zone 1 rapporte 40 € de déplacement + 130 € de main-d'œuvre, soit 170 € HT hors pièces.
Trois interventions de ce type font environ 510 € : le bas de votre objectif est atteignable.
Pour approcher 800 €, il faut des interventions à plus forte valeur — recherche de fuite en
copropriété (260 € HT et plus), remise en état après sinistre, entretiens groupés — et le revenu
récurrent des abonnements d'astreinte (dix immeubles de 40 lots : 1 000 € HT par mois). Suivez
dans le tableau de bord le montant des demandes gagnées pour vérifier ce point au bout de
deux ou trois mois, et relevez les taux horaires si la demande suit.

**La TVA.** La franchise en base ne s'applique que sous un plafond de chiffre d'affaires annuel
(de l'ordre de 37 500 € pour les prestations de services ; chiffre à confirmer avec votre
comptable). À 500 € par jour, ce plafond est dépassé en quelques mois, et le régime de la
micro-entreprise l'est aussi dans l'année. Le jour où vous facturez la TVA :
- les prix professionnels, affichés HT, ne changent pas, mais vos clients paient la TVA en plus
  (une copropriété ne la récupère pas) ;
- les prix particuliers, affichés TTC, vous rapportent environ 9 % de moins à prix égal, sauf
  à les relever ;
- passez `vat_exempt` à `false` dans `app/config.php` : les mentions du site s'adaptent.
Anticipez ce passage avec votre comptable en même temps que la création de la SARL.
