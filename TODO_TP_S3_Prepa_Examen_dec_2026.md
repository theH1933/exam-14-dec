# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL ou PostgreSQL

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git du groupe, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification du groupe

| Champ | Valeur |
|---|---|
| Étudiant 1 : nom, prénom | ANDRIATAHINA , Fiderana Ny Avo Josephson Rajaonasivony  |
| Étudiant 1 : numéro étudiant | ETU005005 |
| Étudiant 1 : user Git | Ny-avo-020407 |
| Étudiant 2 : nom, prénom | RABEARISOA, Querido Alejandrino Hans |
| Étudiant 2 : numéro étudiant | ETU004995 |
| Étudiant 2 : user Git | theH1933 |
| SGBD choisi (MySQL ou PostgreSQL) | MySQL |
| Lien du dépôt Git | https://github.com/theH1933/exam-14-dec.git |
| Date de dernière mise à jour | 14-12-2026 |

## Avancement global

| Partie | Progression (cases cochées / total) |
|---|---|
| 0. Préparation | / 6 |
| 1. Conception de la base | / 8 |
| 2. Jeu de données de test | / 6 |
| 3. Saisie des tournées | / 5 |
| 4. Requêtes : bénéfices et rentabilité | / 6 |
| 5. Pannes et disponibilité | / 5 |
| 6. Salaire des livreurs | / 7 |
| 7. Application web (Flight MVC) | / 7 |
| 8. Finalisation | / 5 |

---

## 0. Préparation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [X] | Dépôt Git créé et partagé avec l'enseignant | hans| Fait | github.com/theH1933/exam-14-dec |
| [X] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée | ny avo| Fait | Flight v3.19 dans livraison-moto/vendor, accueil sur / |
| [X] | Structure MVC en place (`controllers`, `models`, `views`, `config`) | Hans | Fait | livraison-moto/app : Controllers, Models, views, config |
| [X] | Connexion à la base configurée et testée | hans | Fait | MySQL XAMPP, base livraison_moto, testée sur la page d'accueil |
| [X] | Répartition des tâches entre les deux membres du binôme | Hans | En cours | Qui renseigné pour les parties 0 à 3 |
| [X] | Lecture complète du sujet et liste des questions au besoin | Hans | Fait | |

## 1. Conception de la base de données

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [X] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) | Ny avo | En cours | Seulement en légende du MCD, à rédiger dans le README |
| [ ] | Modèle conceptuel de données (MCD) dessiné | Ny avo | Fait | conception/MCD.png |
| [X] | Modèle logique de données (MLD) rédigé | Ny avo | Fait | conception/MLD.md |
| [X] | Tables de référence : motos, livreurs, dépôts, zones de livraison | Ny avo | Fait | MOTO, LIVREUR, DEPOT, ZONE |
| [ ] | Distance en km définie par couple (dépôt de départ, zone de livraison) | Ny avo | Fait | Table TRAJET (DISTANCE_KM, unique par dépôt/zone) |
| [ ] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone | Ny avo | Fait | Table TOURNEE avec CHECK fin > début et montants ≥ 0 |
| [ ] | Table des pannes de moto (date de début, date de fin) | Ny avo | À faire | Table PANNE absente de create_tables.sql |
| [ ] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés) | Ny avo | À faire | Tables VERSEMENT_MIN et PARAM_SALAIRE absentes |

Livrables de cette partie : schéma (image ou PDF) et script `create_tables.sql` dans le dépôt.

## 2. Jeu de données de test

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Script `insert_data.sql` créé | Ny avo | Fait | livraison-moto/database/insert_data.sql |
| [x] | Au moins 4 motos et 4 livreurs | Ny avo | Fait | 4 motos, 4 livreurs |
| [x] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances | Ny avo | Fait | 2 dépôts, 4 zones, 8 trajets |
| [x] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour | Ny avo | Fait | 78 tournées, nov. et déc. 2026, au moins 6 par jour |
| [x] | Cas particuliers présents : un livreur sur deux motos à deux jours différents | Ny avo | Fait | Échanges de motos le 03/11 et le 08/12 |
| [x] | Pannes insérées, dont une qui chevauche deux mois | Ny avo | À faire | Attend la table PANNE ; moto 3 laissée libre du 28/11 au 03/12 |

## 3. Saisie des tournées

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Formulaire de saisie : date et heure de début | Hans | Fait | /tournees/add, champ datetime-local |
| [x] | Formulaire de saisie : date et heure de fin | Hans | Fait | /tournees/add, champ datetime-local |
| [x] | Formulaire de saisie : montant de la recette (frais de livraison encaissés) | Hans | Fait | /tournees/add |
| [x] | Formulaire de saisie : montant du carburant | Hans | Fait | /tournees/add |
| [x] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début | Hans | Fait | TourneeController : fin > début, une moto par livreur et par jour, pas de chevauchement |

## 4. Requêtes : bénéfices et rentabilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | 1. Liste par jour des motos et du livreur correspondant | | À faire | requetes.sql absent |
| [ ] | 1.a Colonne « kilomètres effectués » | | À faire | |
| [ ] | 1.b Colonne « montant recette » | | À faire | |
| [ ] | 1.c Colonne « montant carburant » | | À faire | |
| [ ] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant | | À faire | |
| [ ] | 3. Total du montant bénéfice par jour | | À faire | |
| [ ] | 4. Tournées les plus rentables par jour | | À faire | |

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Saisie d'une période de panne pour une moto | | À faire | Attend la table PANNE |
| [ ] | 1. Motos disponibles à une date donnée (non en panne à cette date) | | À faire | |
| [ ] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois) | | À faire | |
| [ ] | Cas testé : panne à cheval sur deux mois | | À faire | |
| [ ] | Résultats vérifiés à la main sur un exemple | | À faire | |

## 6. Salaire des livreurs

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Saisie du versement minimum par moto | | À faire | |
| [ ] | Versement du jour = total des recettes de la moto pour la journée | | À faire | |
| [ ] | Règle : 25 % du versement si versement ≥ minimum | | À faire | |
| [ ] | Règle : 8 % du versement si versement < minimum | | À faire | |
| [ ] | Pourcentages (25 % et 8 %) modifiables depuis l'application | | À faire | |
| [ ] | Affichage du salaire journalier de chaque livreur | | À faire | |
| [ ] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés | | À faire | |

Indice de conception : conserver l'historique des paramètres avec une date d'application, ou enregistrer le pourcentage utilisé au moment du calcul.

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Routes définies et documentées | | En cours | /, /tournees, /tournees/add ; pas encore documentées |
| [ ] | Page liste journalière motos / livreurs (requête 1) | | À faire | |
| [ ] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3) | | À faire | |
| [ ] | Page des tournées les plus rentables par jour (requête 4) | | À faire | |
| [ ] | Pages pannes : saisie, motos disponibles, taux de pannes | | À faire | |
| [ ] | Page salaire journalier et page de paramétrage des pourcentages | | À faire | |
| [ ] | Navigation entre les pages (menu) | | En cours | Menu dans layout.php (Accueil, Tournées, Saisie) |

## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Application testée de bout en bout avec le jeu de données | | À faire | |
| [ ] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` | | En cours | create_tables, insert_data, schéma présents ; manquent requetes.sql et README.md |
| [ ] | `README.md` : installation, identifiants de test, répartition du travail | | À faire | README.md supprimé du dépôt |
| [ ] | Dernier commit poussé avant l'heure limite | | À faire | |
| [ ] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes | | À faire | |

---

## Journal de bord 

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| | | | |
| | | | |
| | | | |


