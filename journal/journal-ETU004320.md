# Journal de bord individuel 

**Nom et prénom :** RALAMBOHARISON Voa-Hary Andriantsoa
**Numéro étudiant :** ETU4320
**Binôme avec :** RAHARINOSY Rindra Fitahiana (ETU4329)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
|1 |18/12/2026 11h42 |  | ajout repartition dans notes| `fbe67df` |  |  |
|2 |18/12/2026 12h19 | 1 | R1 : refus des dates invalides (vraie date au format AAAA-MM-JJ), seul refus affiché | `b8f8e34` | `curl` : Vanille 2027-02-30 → 2027-03-04 : refus ; 2027-2-5 : refus ; 2027-02-10 → 2027-02-13 : accepté | 30 fevrier ne peut pas entrer dans le input : test fait avec `curl` |
|3 |18/12/2026 12h31 | 1 | R1 : refus d'une arrivee passee | `545b2db` | Arrivee le 17 : refus ; le 18 ajourd'hui : accepte | |
|4 |18/12/2026 12h42 | 1 | R1 : départ strictement après l'arrivée | `1fa4e42` | Vanille 10 → 10 fév. : refus ; 10 → 11 fév. : accepté | |
|5 |18/12/2026 12h54 | 1 | Date invalide : un seul refus | `3b97479` | 30 fevrier sans adulte : seul le refus de date | par le return des dates |
|6 |18/12/2026 13h03 | 1 | R3 : controle de la capacite | `4815e54` | Ylang 2/1 refuse, Vanille 2/4 accepte, Vanille 2/5 refuse | Deux enfants comptent pour une place |
|7 |18/12/2026 13h12 | 1 | R4 : 30 nuits au plus | `4ed3707` | 31 nuits refuse, 30 nuits accepte | Le nombre de nuits vient de Dates::ecartJours |
|8 |18/12/2026 13h19 | 1 | R4 : au moins un adulte | `085410e` | Vanille 0/1 refuse, Vanille 1/0 accepte | Le refus s'affiche avec la duree et la capacite |
|9 |18/12/2026 13h29 | 1 | Refus d'un bungalow inexistant | `6cba9cb` | Bungalow 99 refuse, bungalow 0 refuse | Le refus s'affiche avec les autres erreurs |
|10 |18/12/2026 13h29 | 1 | Refus duree, adulte et capacite affiches ensemble | `6cba9cb` | Ylang 31 nuits avec 0 adulte et 6 enfants : trois refus | Deja fait car toutes les erreurs vont dans la meme liste |
|11 |18/12/2026 13h53 | 2 | R5 : coefficient de saison (150, 120 ou 100) | `cc05846` | 14 juillet 120, 15 juillet 150, 6 janvier 100 : 16 bornes testees | On compare seulement le mois et le jour (MM-JJ) |
|12 |18/12/2026 13h58 | 2 | estHauteSaison : vrai si le coefficient vaut 150 | `51c377f` | 15 juillet vrai, 14 juillet faux, 6 janvier faux | Reutilise coefficientSaison |
|13 |18/12/2026 14h10 | 2 | R6 : prix d'une nuit avec saison et week-end | `482e1c4` | Vanille jeudi 4 fevrier 180 000, vendredi 5 fevrier 216 000, vendredi 16 juillet 324 000 | Exemple A : sous-total 612 000 dans la page |
|14 |18/12/2026 14h15 | 2 | R7 : sejour minimal de 5, 3 ou 1 nuit | `e7702cc` | 24 -> 27 decembre refuse, 14 -> 16 juillet refuse, 20 -> 23 decembre accepte | Une nuit de Noel donne 5 nuits tout de suite |
|15 |18/12/2026 14h29 | 2 | Tests de Tarif dans tests/A-tarif.php | `d4d1daf` | php tests/A-tarif.php : 26/26 tests reussis | Le test du 20 -> 23 decembre attendait 1 par erreur, corrige a 3 |
|16 |18/12/2026 14h52 | 3 | Table de decision de l'annulation dans NOTES.md | `3346742` | Un cas de test par ligne, pris dans les jeux d'essai de l'enonce | Ecrite avant de coder Annulation |
|17 |18/12/2026 14h56 | 3 | R13 : pourcentage de penalite (0, 30, 70 ou 100) | `ae02600` | Rakoto : 14 jours 0 %, 7 jours 30 %, 5 jours 70 %, 1 jour 100 % | Les seuils de haute saison (R14) restent a faire |
|18 |18/12/2026 15h02 | 3 | R14 : seuils doubles si la nuit d'arrivee est en haute saison | `23a28ab` | Vanille 10 aout : 28 jours 0 %, 13 jours 70 %, 3 jours 100 % | Seule la nuit d'arrivee compte, pas le reste du sejour |
|19 |18/12/2026 15h09 | 3 | Penalite, remboursement et reste du en entiers | `cb42e5c` | Rakoto 30 % : penalite 136 800, rembourse 200 ; 70 % : reste du 182 200 | Tous les montants de l'enonce sont retrouves |
|20 |18/12/2026 15h19 | 3 | annuler : UPDATE du statut, de la penalite, du remboursement et de la date | `8d499ce` | Rakoto annule le 3 janvier : ANNULEE, penalite 136 800, rembourse 200, ligne gardee | Teste sur une base en memoire avec seed.sql |
|21 |18/12/2026 15h19 | 3 | Refus d'annulation d'une reservation inconnue | `8d499ce` | Reservation 999 refusee, aucune ligne modifiee | Deja fait dans annuler, verifie avec curl |
|22 |18/12/2026 15h30 | 3 | Refus d'annulation d'une reservation deja annulee | `a43c047` | Rakoto annule le 3 janvier puis le 5 janvier : le 2e est refuse | La penalite du 3 janvier reste enregistree |
|23 |18/12/2026 15h44 | 3 | Refus d'annulation le jour du depart ou apres | `aebd8df` | Rakoto (depart 14 janvier) : annule le 13 accepte, le 14 et le 20 refuses | Le jour du depart compte comme sejour termine |
|24 |18/12/2026 15h47 | 3 | Essais Rakoto et haute saison | `aebd8df` | 7 essais sur 7 passes | La reservation de Vanille en aout est creee avec Reservations::reserver |
|25 |18/12/2026 16h28 | 3 | Captures d'ecran d'un refus et d'une annulation dans captures/ | `ece7f2b` | Refus : 3 erreurs ensemble ; annulation Rakoto le 3 janvier : 30 %, rembourse 200 | La base a ete remise a neuf apres la capture |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
|  |  |  | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `510504d` |
| 2 | `niveau-2` | `2d0cd4a` |
| 3 | `niveau-3` | `1773dd3` |
