# Notes du binôme

**Binôme :** RALAMBOHARISON Voa-Hary Andriantsoa (A) et RAHARINOSY Rindra Fitahiana (B)
**Groupe / classe : P18 S5**

## Répartition du travail

| Niveau | Personne A (Andriantsoa) | Personne B (Rindra)                           |
| ------ | ------------------------ | --------------------------------------------- |
| 1      | Validation (R1, R3, R4)  | Disponibilité (R2)                           |
| 2      | Tarif (R5 à R7)         | Remises, taxe, acompte (R8 à R12)            |
| 3      | Annulation (R13, R14)    | Réservation sûre (R15), `concurrence.php` |
| Bonus  | Déclencheur SQL (B)     | Prochaine arrivée libre z(A)                  |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Base` : ouvre la base SQLite (fourni).
- `Dates` : outils sur les dates (fourni).
- `Validation` : verifie la demande (dates, passe, duree, adulte, capacite, bungalow).
- `Disponibilite` : verifie qu'aucune reservation ou fermeture ne bloque le sejour.
- `Tarif` : donne la saison, le prix d'une nuit et le sejour minimal.
- `Clients` : compte les sejours termines d'un client.
- `Remises` : calcule la remise, la taxe et l'acompte.
- `Devis` : enchaine les controles et le calcul du devis pour la page.
- `Reservations` : enregistre une reservation dans une transaction protegee.
- `Annulation` : calcule la penalite et annule une reservation.

Les routes de `public/index.php` restent courtes : elles appellent seulement ces classes.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Arrivée le 30 février 2027(impossible a ecire) | Message: Refus « date invalide » | Vanille 2027-02-30 → 2027-03-04 dans http://localhost:8000/devis en post |
| 2 | R1 | Arrive a temps le jour farany | Accepte mais refus si arrivee < jour | curl : le 17 refus, le 18 accepté |
| 3 | R1 | Départ le jour de l'arrivée (0 nuit) | Refus refus si depart <= arrivee | curl : 10 → 10 refus, 10 → 11 accepté |
| 4 | R1 | Date invalide avec d'autres erreurs | Seul le refus de date s'affiche | curl : 30 fevrier avec 0 adulte |
| 5 | R3 | Nombre d'enfants impair | Un enfant seul compte pour une place entiere | curl : Ylang 2/1 refuse et Vanille 2/5 refuse |
| 6 | R4 | Sejour de 30 nuits pile | Accepte, le refus commence a 31 nuits | curl : Baobab 30 nuits accepte, 31 nuits refuse |
| 7 | R4 | Seulement des enfants, sans adulte | Refus meme si la capacite suffit | curl : Vanille 0/1 refuse |
| 8 | 2.4 | Numero de bungalow inexistant (99) | Refus, et la capacite n'est pas controlee | curl : bungalow 99 refuse |
| 9 | 2.4 | Duree, adulte et capacite fausses en meme temps | Les trois refus s'affichent ensemble | curl : Ylang 31 nuits, 0 adulte, 6 enfants |
| 10 | R5 | Haute saison a cheval sur deux annees (15 decembre au 5 janvier) | On teste MM-JJ >= 12-15 ou <= 01-05 | php : 31 decembre et 5 janvier donnent 150, 6 janvier donne 100 |
| 11 | R5 | Nuit du 15 septembre (derniere nuit de haute saison) | Haute saison, car les bornes sont incluses | php : 15 septembre vrai, 16 septembre faux |
| 12 | R6 | Prix avec une moitie d'ariary (1 Ar en haute saison = 1,5) | Arrondi a 2, la moitie va vers le haut | php : prixNuit(1, 10 aout) donne 2 |
| 13 | R7 | Sejour du 1er au 3 janvier (seule la nuit du 1er est dans la periode de Noel) | 5 nuits minimum, car une seule nuit suffit | curl : 1 -> 3 janvier 2028 refuse |
| 14 | R13 | Annulation apres la date d'arrivee (jours negatifs) | Penalite de 100 % | php : arrivee le 10 janvier, annule le 12, donne 100 % |
| 15 | R14 | Meme delai de 13 jours, arrivee le 14 ou le 15 juillet | 30 % le 14 juillet, 70 % le 15 juillet car les seuils sont doubles | php : 14 juillet donne 30 %, 15 juillet donne 70 % |
| 16 | R13 | Penalite superieure a la somme versee | Remboursement 0 et le client doit le reste | php : Rakoto 70 %, penalite 319 200, reste du 182 200 |
| 17 | 2.4 | Annulation d'une reservation | UPDATE en statut ANNULEE, jamais de DELETE | php : 10 lignes avant et apres l'annulation |
| 18 | 2.4 | Annuler un numero de reservation qui n'existe pas (999) | Refus "Reservation 999 inconnue", rien n'est modifie | curl sur /annuler/999 |
| 19 | 2.4 | Annuler deux fois la meme reservation | Le 2e refus garde la premiere penalite intacte | php : 3 janvier accepte, 5 janvier refuse, penalite 136 800 gardee |
| 20 | 2.4 | Annuler le jour meme du depart | Refus car le sejour est termine, la veille est encore acceptee | php : Rakoto le 14 janvier refuse, le 13 accepte |

## Table de décision de l'annulation

| Nuit d'arrivee | Jours avant l'arrivee | Penalite (% du net) | Cas de test |
| -------------- | --------------------- | ------------------- | ----------- |
| Hors haute saison | 14 ou plus | 0 % | Rakoto annule le 27 decembre 2026 (14 jours) |
| Hors haute saison | 7 a 13 | 30 % | Rakoto annule le 3 janvier 2027 (7 jours) |
| Hors haute saison | 2 a 6 | 70 % | Rakoto annule le 5 janvier 2027 (5 jours) |
| Hors haute saison | 0 ou 1, ou arrivee depassee | 100 % | Rakoto annule le 9 janvier 2027 (1 jour) |
| Haute saison | 28 ou plus | 0 % | Vanille 10 aout annule le 13 juillet 2027 (28 jours) |
| Haute saison | 14 a 27 | 30 % | Vanille 10 aout annule le 27 juillet 2027 (14 jours) |
| Haute saison | 4 a 13 | 70 % | Vanille 10 aout annule le 28 juillet et le 6 aout 2027 (13 et 4 jours) |
| Haute saison | 0 a 3, ou arrivee depassee | 100 % | Vanille 10 aout annule le 7 aout 2027 (3 jours) |

Seule la nuit d'arrivee decide si on prend les seuils de haute saison.

## Réponses aux questions

1. **Condition de chevauchement (R2) :** Deux périodes `[arrivee1, depart1[` et `[arrivee2, depart2[` se chevauchent si et seulement si `arrivee1 < depart2 AND arrivee2 < depart1` 
   (chacune commence strictement avant que l'autre ne se termine). 
   L'inégalité est stricte (`<` et non `<=`) car le jour de départ n'est pas une nuit occupée : 
   	si un séjour se termine le jour J et qu'un autre commence le jour J (`arrivee2 == depart1`), alors `J < J` est faux, donc il n'y a pas de chevauchement.
2. Un client part le matin et le suivant arrive l'apres-midi, donc le bungalow sert les deux le meme jour. Exemple : Rakoto quitte Ylang le 14 janvier et Rasoa arrive le 14 janvier. Si on refusait, on perdrait une nuit a chaque changement de client.
3. « Non cumulable » (R10, exemple C) : les deux remises existent (fidélité 8 % = 106 560 Ar, longue durée 10 % = 133 200 Ar), mais on n'en garde qu'une, la plus forte : 10 %. C'est un arbitrage après calcul. « Non applicable » (R9, exemple E) : le séjour 13 → 18 juillet 2027 contient une nuit de haute saison (15 juillet), donc la fidélité n'est pas applicable et n'entre pas en jeu, même sans aucune autre remise (net = sous-total, 1 350 000 Ar). C'est une condition d'entrée, vérifiée avant toute comparaison.
4. R11 compte la taxe de séjour sur les 7 premières nuits seulement, quelle que soit la durée. Exemple F (14 nuits, 2 adultes) : `2 × 2 000 × min(14, 7) = 28 000 Ar`, et non `56 000 Ar`. Les enfants sont exonérés, la remise de 15 % ne s'applique pas à la taxe, et elle se paie sur place.
5. Seule la nuit d'arrivee compte pour la saison. Le 14 juillet est en saison moyenne, donc 13 jours tombe dans le palier 7 a 13 (30 %). Le 15 juillet est en haute saison, les seuils sont doubles, donc 13 jours tombe dans le palier 4 a 13 (70 %).
6. Avec un DELETE, on perd la trace de l'argent : la somme versee, la penalite et le remboursement. On perd aussi la date d'annulation et l'historique du client.
7. Sans verrou, le défaut vient du trou entre « vérifier » et « insérer » : au moment d'insérer, la vérification n'est plus à jour.

   | Temps | Client 1 | Client 2 |
   |---|---|---|
   | t1 | vérifie : libre | |
   | t2 | | vérifie : libre |
   | t3 | insère | |
   | t4 | | insère → double réservation |

   Avec `BEGIN IMMEDIATE` :

   | Temps | Client 1 | Client 2 |
   |---|---|---|
   | t1 | `BEGIN IMMEDIATE` : prend le verrou d'écriture | |
   | t2 | vérifie : libre | `BEGIN IMMEDIATE` : bloqué (attend ou refus « en cours », cas `b1` de `concurrence.php`) |
   | t3 | insère, puis `COMMIT` : verrou libéré | |
   | t4 | | obtient le verrou, vérifie : occupé → refus propre |

   Vérification et insertion forment un bloc indivisible : personne d'autre ne peut écrire entre les deux. Le `try/finally` garantit `COMMIT` ou `ROLLBACK` dans tous les cas, donc le verrou est toujours libéré.

Question bonus : non. Le declencheur bloque tout INSERT en double, meme ecrit a la main. Mais sans transaction, l'application recoit une erreur brute au lieu d'un refus clair. BEGIN IMMEDIATE garde la verification, le calcul et l'insertion ensemble.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

- Symptome : tous les devis valides donnaient une erreur 500.
- Cause : `Devis` appelait `Remises::sejoursTermines`, mais la methode etait dans `Clients`.
- Message : `Call to undefined method Bungalows\Remises::sejoursTermines()`.
- Correction : l'appel a ete remplace par `Clients::sejoursTermines`.
- Lecon : les noms de methodes fixes au debut ne doivent plus changer.
