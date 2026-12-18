# Notes du binôme

**Binôme :** RALAMBOHARISON Voa-Hary Andriantsoa (A) et RAHARINOSY Rindra Fitahiana (B)
**Groupe / classe : P18 S5**

## Répartition du travail

| Niveau | Personne A (Andriantsoa) | Personne B (Rindra)                           |
| ------ | ------------------------ | --------------------------------------------- |
| 1      | Validation (R1, R3, R4)  | Disponibilité (R2)                           |
| 2      | Tarif (R5 à R7)         | Remises, taxe, acompte (R8 à R12)            |
| 3      | Annulation (R13, R14)    | Réservation sûre (R15), `concurrence.php` |
| Bonus  | Déclencheur SQL (B)     | Prochaine arrivée libre z(A)                 |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

<<<<<<< HEAD
| N° | Exigence | Cas limite                                       | Décision prise                              | Comment vérifié                                                         |
| --- | -------- | ------------------------------------------------ | -------------------------------------------- | ------------------------------------------------------------------------- |
| 1   | R1       | Arrivée le 30 février 2027(impossible a ecire) | Message: Refus « date invalide »           | Vanille 2027-02-30 → 2027-03-04 dans http://localhost:8000/devis en post |
| 2   | R1       | Arrive a temps le jour farany                    | Accepte mais refus si arrivee < jour         | curl : le 17 refus, le 18 accepté                                        |
| 3   | R1       | Départ le jour de l'arrivée (0 nuit)           | Refus refus si depart <= arrivee             | curl : 10 → 10 refus, 10 → 11 accepté                                  |
| 4   | R1       | Date invalide avec d'autres erreurs              | Seul le refus de date s'affiche              | curl : 30 fevrier avec 0 adulte                                           |
| 5   | R3       | Nombre d'enfants impair                          | Un enfant seul compte pour une place entiere | curl : Ylang 2/1 refuse et Vanille 2/5 refuse                             |
| 6   | R4       | Sejour de 30 nuits pile                          | Accepte, le refus commence a 31 nuits        | curl : Baobab 30 nuits accepte, 31 nuits refuse                           |
| 7   | R4       | Seulement des enfants, sans adulte               | Refus meme si la capacite suffit             | curl : Vanille 0/1 refuse                                                 |
| 8   | 2.4      | Numero de bungalow inexistant (99)               | Refus, et la capacite n'est pas controlee    | curl : bungalow 99 refuse                                                 |
=======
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
>>>>>>> eed60fc2e3793e0ecdc38160b2ecc5ee1c481745

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
| ---------------------- | ----------------- | ------------ |
|                        |                   |              |

## Réponses aux questions

1. **Condition de chevauchement (R2) :** Deux périodes `[arrivee1, depart1[` et `[arrivee2, depart2[` se chevauchent si et seulement si `arrivee1 < depart2 AND arrivee2 < depart1`
   (chacune commence strictement avant que l'autre ne se termine).
   L'inégalité est stricte (`<` et non `<=`) car le jour de départ n'est pas une nuit occupée :
   si un séjour se termine le jour J et qu'un autre commence le jour J (`arrivee2 == depart1`), alors `J < J` est faux, donc il n'y a pas de chevauchement.
2. **Arrivée le jour d'un départ (R2) :** Le jour du départ n'est pas une nuit occupée : 
   en hôtellerie, **12 h (midi)** sert d'heure de séparation entre le départ d'un client (check-out avant 12 h)
   et l'arrivée du suivant (check-in à partir de 12 h / l'après-midi, après le ménage). Refuser ce cas ferait perdre une nuit de location entre chaque séjour.
   *Exemple réel :*
   un client ayant réservé le bungalow Ylang du 14 au 16 janvier libère les lieux le 16 janvier avant 12 h ;
   un nouveau client peut donc arriver le 16 janvier après 12 h pour y passer la nuit du 16.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
