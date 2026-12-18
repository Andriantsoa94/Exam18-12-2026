# Journal d'usage de l'IA individuel

**Nom et prénom :** RAHARINOSY Rindra Fitahiana
**Numéro étudiant :** ETU4329
**Binôme avec :** RALAMBOHARISON Voa-Hary Andriantsoa (ETU4320)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure               | Outil et modèle                | Demande (résumé en une phrase)                                                                                                                     | Réponse : gardée, modifiée ou rejetée | Vos modifications                                       | Vérification faite (jeu d'essai, relecture)                                                    | Hash du commit |
| --- | ------------------- | ------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------- | ------------------------------------------------------- | ----------------------------------------------------------------------------------------------- | -------------- |
| 0   | *(exemple)* 11h10 | Assistant X, modèle Y          | Condition de chevauchement de deux périodes                                                                                                         | Modifiée                                 | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4                                                             | `a1b2c3d`    |
| 1   | 11h37               | Antigravity (Gemini 4 Hydrogen) | Finalisation de l'étape 0 (squelette : `composer.json`, routes dans `public/index.php`, contrats et bouchons dans `src/`, liste de contrôle) | Gardée                                   | Aucune                                                  | `composer dump-autoload` + test `GET /` (200) et `POST /devis` (« Demande acceptable ») | `7ee2ea1`    |
| 2   | 12h35               | Antigravity (Gemini 4 Hydrogen) | Écriture des jeux d'essai d'occupation niveau 1 dans `tests/B-disponibilite.php` (Rakoto, Rasoa, fermeture Vanille, `$ignorerId`, annulation) | Gardée | Aucune | Exécution `php tests/B-disponibilite.php` : 12/12 tests réussis | `be4a13e` |
| 3   | 12h49               | Antigravity (Gemini 4 Hydrogen) | Implémentation de `Clients::sejoursTermines` (R9) et écriture de `tests/B-clients.php` | Gardée | Aucune | Exécution `php tests/B-clients.php` : 8/8 tests réussis | `39ca6d6` |
| 4   | 13h16               | Antigravity (Gemini 4 Hydrogen) | Implémentation de `Remises` (R8-R12 : `remise`, `taxe`, `acompte`) et écriture de `tests/B-remises.php` (exemples A à H) | Gardée | Aucune | Exécution `php tests/B-remises.php` : 36/36 tests réussis | `a9cc1a5` |
| 5   | 13h27               | Antigravity (Gemini 4 Hydrogen) | Écriture de `tests/B-devis.php`, correction `Clients::sejoursTermines` dans `Devis.php` et mise à jour checklist | Gardée | Aucune | Exécution `php tests/B-devis.php` : 11/11 tests réussis | `3e6d272` |
| 6   | 14h52               | Antigravity (Gemini 4 Hydrogen) | Implémentation de `Reservations::reserver` (R15 : `BEGIN IMMEDIATE`, `try/finally`) et `tests/B-reservations.php` | Gardée | Aucune | Exécution `php tests/B-reservations.php` : 6/6 tests réussis | `c4b8df1` |
| 7   | 15h00               | Antigravity (Gemini 4 Hydrogen) | Écriture de `concurrence.php` (`a` sans verrou, `b1` verrou actif, `b2` séquentiel) | Modifiée | Ajout de `(b1)` avec `BEGIN IMMEDIATE` ouvert sur `$db1` et simplification des commentaires | Exécution `php concurrence.php` : `(a)` 2 résa, `(b1)` locked, `(b2)` R1=ok/R2=erreur | `538ea42` |
| 8   | 16h25               | Antigravity (Gemini 4 Hydrogen) | Application de mes instructions et remarques de nettoyage sur les branches `nettoyage/relecture-3` et `nettoyage/relecture-3-tests` | Modifiée | Instructions, remarques et correctifs dictés par moi (l'IA n'a fait qu'appliquer) | Tous les tests `B-*.php` et `concurrence.php` passent | `c2adeb5` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : dans `Reservations::reserver`, l'IA avait gardé `$db->inTransaction()` dans le `finally` alors que `exec('BEGIN IMMEDIATE')` n'est pas suivi par `PDO::inTransaction()`, ce qui empêchait le `ROLLBACK` en cas de refus (repéré lors de la relecture et corrigé avec le drapeau `$ouverte`).
2. Une chose comprise grâce à elle : la séparation entre condition d'entrée (`R9` non applicable en haute saison) et arbitrage après calcul (`R10` non cumulable), ainsi que le verrouillage immédiat `BEGIN IMMEDIATE` sous SQLite.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : la règle R2 (condition de chevauchement `arrivee1 < depart2 AND arrivee2 < depart1` avec `<` strict pour autoriser une arrivée le jour d'un départ).

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
