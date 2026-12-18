# Journal de bord individuel

**Nom et prénom :** RAHARINOSY Rindra Fitahiana
**Numéro étudiant :** ETU4329
**Binôme avec :** RALAMBOHARISON Voa-Hary Andriantsoa (ETU4320)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure             | Niveau | Tâche réalisée           | Hash du commit | Jeu d'essai vérifié | Remarque                                |
| --- | ------------------------- | ------ | --------------------------- | -------------- | --------------------- | --------------------------------------- |
| 0   | *(exemple)* 18/12 10h50 | 1      | Contrôle de capacité (R3) | `a1b2c3d`    | Vanille 2/5 : refus   | Oubli de l'arrondi supérieur, corrigé |
| 1   | 18/12 12h25             | 1      | Disponibilité (R2) : requête SQL `estLibre` et question 1 (`NOTES.md`) | `5ef1fa1` | Rasoa, fermeture Vanille, `$ignorerId`, annulation (9/9) | Requête SQL unique avec `SELECT NOT EXISTS` et commentaires |
| 2   | 18/12 12h49             | 2      | Clients (R9) : `sejoursTermines` et `tests/B-clients.php` | `39ca6d6` | Rakoto (2), Faly (5), Rasoa (0), trim+majuscules, annulation (8/8) | Requête SQL `CONFIRMEE`, `depart <= :jour`, `LOWER(TRIM(email))` |
| 3   | 18/12 13h16             | 2      | Remises (R8-R12) : `remise`, `taxe`, `acompte` et `tests/B-remises.php` | `a9cc1a5` | Exemples A à H + D2 (36/36) | Calculs entiers avec `intdiv`, arrondi millier supérieur pour l'acompte |
| 4   | 18/12 13h27             | 2      | `Devis` complet : correction `Clients::sejoursTermines`, `tests/B-devis.php` et checklist | `3e6d272` | Faly valide, Rasoa occupé, fermeture Vanille (11/11) | `Remises::sejoursTermines` corrigé en `Clients::sejoursTermines` |
| 5   | 18/12 14h52             | 3      | Réservations (R15) : `reserver` (`BEGIN IMMEDIATE`, `try/finally`) et `tests/B-reservations.php` | `c4b8df1` | 1ère résa OK, double résa refusée, recréation après annulation OK (6/6) | Transaction verrouillée dès le début + filet `inTransaction()` |
| 6   | 18/12 15h00             | 3      | Preuve de concurrence : `concurrence.php` (`a`, `b1` verrou actif, `b2` séquentiel) | `538ea42` | `(a)` 2 résa, `(b1)` `database is locked`, `(b2)` R1=ok / R2=erreur | Ajout de `(b1)` pour prouver le blocage pendant qu'une transaction est ouverte |
| 7   | 18/12 16h25             | 3      | Nettoyage général (`Reservations`, `Devis`, `Disponibilite`, `Clients`, `Remises`, `concurrence.php`, `tests/B-*`) | `c2adeb5` | Tous les tests `B-*.php` et `concurrence.php` | Code factorisé, suppression `inTransaction()` dans `finally`, captures B ajoutées |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------- | -------------------- |
| 1      | `6cba9cb` | `Validation.php` propre et conforme R1/R3/R4/§2.4. Remarque : un `$enfants < 0` (via `curl`) fausserait le calcul de capacité (`3 + (-2)/2 = 2`). | `af68613` |
| 2      | `e7702cc` | `Tarif.php` propre et conforme R5/R6/R7 : bornes incluses exactes, week-end vendredi/samedi (`N` 5/6), calcul entier via `intdiv(..., 10000)`, priorité 5 > 3 > 1. RAS. | — |
| 3      | `aebd8df` | `Annulation.php` propre et conforme R13/R14 : seuils doublés en haute saison, `UPDATE` sans `DELETE`, refus inconnue / déjà annulée / séjour terminé. RAS. | — |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
| ------ | -------------- | ---- |
| 1      | `niveau-1`   | `2a56d6f` |
| 2      | `niveau-2`   | `2d0cd4a` |
| 3      | `niveau-3`   | `1773dd3` |
