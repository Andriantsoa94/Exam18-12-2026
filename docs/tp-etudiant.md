---
title: "TP Flight PHP : Bungalows de Nosy Be"
subtitle: "Projet de départ à modifier, en binôme"
---

# 0. RÈGLES DU BINÔME ET RÉPARTITION A / B (à lire en premier)

> **Objectif : que A et B avancent en parallèle sans jamais s'attendre.**
> Le principe : on fige d'abord les **contrats** (noms de classes, signatures, formats de retour), puis **chacun ne modifie que ses propres fichiers**. Tant que le code de l'autre n'est pas prêt, on travaille contre un **bouchon** (*stub*) qui renvoie une valeur neutre.

## 0.1 Les 10 règles

1. **Étape 0 obligatoire (30 min, ensemble, une seule fois)** : on crée le squelette (§ 0.3). Après cette étape, plus aucune discussion n'est nécessaire pour coder.
2. **Propriété des fichiers** : chaque fichier a **un seul propriétaire** (§ 0.2). On ne modifie **jamais** un fichier de l'autre. Si on trouve un bogue chez l'autre : on lui écrit (message, ou ligne `TODO(A)` / `TODO(B)` dans **son propre** fichier), on ne corrige pas à sa place.
3. **Les contrats sont gelés** : les signatures du § 0.4 ne changent pas. Si un changement est vraiment indispensable, on **ajoute** une nouvelle méthode, on ne modifie pas l'ancienne.
4. **`public/index.php` est écrit entièrement à l'étape 0** (les 4 routes). Ensuite **personne n'y touche** : toute la logique est dans `../src`.
5. **Bouchons** : tant qu'une méthode de l'autre n'est pas codée, son bouchon renvoie une valeur neutre (voir § 0.4). Le site **démarre toujours**, même à moitié fait. On ne pousse **jamais** un code qui casse la page d'accueil.
6. **Git** : on travaille tous les deux sur `main`. Avant chaque `git push` : `git pull --rebase`. Comme les fichiers sont séparés, il n'y a pas de conflit. **Un commit = une tâche**, message court en français, poussé tout de suite.
7. **Journal** : chacun tient **son** `journal/journal-ETU<numéro>.md` et **son** `journal/journal-ia-ETU<numéro>.md`. On n'écrit jamais dans le journal de l'autre.
8. **Tests autonomes** : chacun vérifie ses règles **avec ses propres jeux d'essai** (§ 0.5), soit dans la page, soit avec un petit script `tests/test-<sa-classe>.php` (fichiers de tests aussi séparés : `tests/A-*.php`, `tests/B-*.php`).
9. **Relecture croisée sans blocage** : quand l'autre pousse une tâche, on relit son commit **quand on a un moment** et on note la relecture (hash relu + remarque) dans son journal. On **n'attend pas** la relecture pour continuer.
10. **Étiquettes de niveau** : `niveau-N` est posée par **celui qui finit le niveau en dernier**, sur son dernier commit du niveau, puis `git push --tags`. Celui qui a fini avant passe **directement** au niveau suivant (ses fichiers sont indépendants).

## 0.2 Qui possède quoi

| Fichier | Propriétaire | Règles |
|---|---|---|
| `public/index.php` | **commun, figé après l'étape 0** | les 4 routes |
| `src/Catalogue.php` | **commun, figé après l'étape 0** | lecture d'un bungalow |
| `src/Validation.php` | **A** | R1, R3, R4, bungalow inexistant |
| `src/Tarif.php` | **A** | R5, R6, R7 |
| `src/Annulation.php` | **A** | R13, R14, refus d'annulation |
| `bonus-declencheur.sql` | **A** | Bonus B |
| `src/Disponibilite.php` | **B** | R2 (+ Bonus A : prochaine arrivée libre) |
| `src/Clients.php` | **B** | R9 (comptage des séjours terminés) |
| `src/Remises.php` | **B** | R8, R9 (applicabilité), R10, R11, R12 |
| `src/Devis.php` | **B** | enchaînement du devis (§ 2.4) |
| `src/Reservations.php` | **B** | R15, enregistrement |
| `concurrence.php` | **B** | preuve de concurrence |
| `tests/A-*.php` / `tests/B-*.php` | A / B | tests personnels |
| `journal/*-ETU<numéro A>.md` | A | |
| `journal/*-ETU<numéro B>.md` | B | |

**`../NOTES.md`** (seul fichier partagé) : chacun écrit **uniquement ses sections**, par petits commits, après `git pull --rebase`.

| Section de `../NOTES.md` | Rédigée par |
|---|---|
| Binôme, répartition (recopier le tableau § 0.6), architecture | A |
| Cas limites n° 1 à 3 (R1, R3, R4, R5 à R7, R13, R14) | A |
| Cas limites n° 4 à 6 (R2, R8 à R12, R15) | B |
| Table de décision de l'annulation | A |
| Questions 5, 6, question bonus | A |
| Questions 1, 2, 3, 4, 7 | B |
| Bogue le plus instructif | chacun le sien (deux paragraphes) |
| Captures d'écran : un refus, une annulation | A |
| Captures d'écran : un devis, une réservation | B |

## 0.3 Étape 0 : le squelette (ensemble, 30 min)

1. A crée le dépôt public, ajoute B, pousse le projet de départ (commit `Projet de départ`). B clone.
2. Ensemble, sur **un seul poste**, on crée tous les fichiers de `../src` du § 0.2 avec les **bouchons** du § 0.4, et on écrit les 4 routes de `public/index.php` (§ 0.4, fin). Commit `Squelette : contrats et bouchons`, push.
3. Vérification : `composer dump-autoload`, `php -S localhost:8000 -t public`, le formulaire « Calculer » affiche « Demande acceptable » (tous les bouchons disent oui). **À partir d'ici, chacun part de son côté.**

## 0.4 Contrats (signatures gelées) et bouchons

Espace de noms : `Bungalows`. Dates : chaînes `AAAA-MM-JJ`. Montants : `int`. **La date du jour est toujours un paramètre `$jour`.**

**Commun – `Catalogue`** (codé entièrement à l'étape 0) :
```php
final class Catalogue {
    /** Le bungalow (id, nom, capacite, prix_base) ou null s'il n'existe pas. */
    public static function bungalow(PDO $db, int $id): ?array {
        $st = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
}
```

**A – `Validation`**
```php
/** Liste des refus (textes clairs). Date invalide => SEUL ce refus. Liste vide = demande valide. */
public static function verifier(?array $bungalow, array $demande, string $jour): array
// bouchon : return [];
```

**A – `Tarif`**
```php
public static function coefficientSaison(string $nuit): int      // 100, 120 ou 150     — bouchon : return 100;
public static function estHauteSaison(string $nuit): bool        // coefficient == 150  — bouchon : return false;
public static function prixNuit(int $prixBase, string $nuit): int // R5 × R6, arrondi   — bouchon : return $prixBase;
public static function sejourMinimal(array $nuits): int          // 5, 3 ou 1           — bouchon : return 1;
```

**A – `Annulation`**
```php
/** Pénalité en % (0, 30, 70, 100) selon R13/R14. Fonction pure, sans base. */
public static function pourcentagePenalite(string $arrivee, string $jour): int   // bouchon : return 0;
/** Annule (UPDATE statut, penalite, remboursement, annulee_le) ou refuse. */
public static function annuler(PDO $db, int $id, string $jour): array
// retour : ['type' => 'ok'|'erreur', 'texte' => '...']   — bouchon : ['type'=>'erreur','texte'=>'Annulation pas encore disponible']
```

**B – `Disponibilite`**
```php
/** Vrai si aucune réservation CONFIRMEE ni fermeture ne partage une nuit. UNE requête SQL, paramètres liés. */
public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
// bouchon : return true;
/** Bonus A : première arrivée libre pour $nbNuits à partir de $debut, ou null sur un an. */
public static function prochaineArrivee(PDO $db, int $idBungalow, int $nbNuits, string $debut): ?string
```

**B – `Clients`**
```php
/** Nombre de réservations CONFIRMEE avec depart <= $jour, courriel comparé en trim + minuscules. */
public static function sejoursTermines(PDO $db, string $email, string $jour): int   // bouchon : return 0;
```

**B – `Remises`** (fonctions pures : testables avec les sous-totaux du tableau du niveau 2, **sans attendre `Tarif`**)
```php
/** ['type' => 'aucune'|'longue durée'|'fidélité', 'pourcentage' => int, 'montant' => int] (R8, R9, R10) */
public static function remise(int $sousTotal, int $nbNuits, int $nbSejoursTermines, bool $auMoinsUneNuitHaute): array
public static function taxe(int $adultes, int $nbNuits): int                         // R11
public static function acompte(int $net, string $arrivee, string $jour): int         // R12
```

**B – `Devis`** (le chef d'orchestre ; il appelle les méthodes de A, bouchons compris)
```php
/** Format attendu par la vue : ['erreurs'=>[], 'lignes'=>[[libellé, valeur]], 'detail'=>[[nuit, prix]],
 *  'reservable'=>bool, 'montants'=>['net'=>int,'taxe'=>int,'acompte'=>int]]  ('montants' sert à Reservations) */
public static function etablir(PDO $db, array $demande, string $jour): array
```
Enchaînement (écrit dès l'étape 0, il ne bougera plus) :
`Catalogue::bungalow` → `Validation::verifier` → si erreurs : stop → `Tarif::sejourMinimal` + `Disponibilite::estLibre` (les deux refus ensemble) → si erreurs : stop → `Tarif::prixNuit` pour chaque nuit → sous-total → `Clients::sejoursTermines` → `Remises::remise` → net → `Remises::taxe` → total → `Remises::acompte`.

**B – `Reservations`**
```php
/** BEGIN IMMEDIATE ; Devis::etablir ; INSERT si reservable ; COMMIT / ROLLBACK dans tous les cas (try/finally).
 *  retour : ['message' => ['type'=>..., 'texte'=>...], 'resultat' => <résultat de Devis::etablir>] */
public static function reserver(PDO $db, array $demande, string $jour): array
// bouchon : ['message'=>['type'=>'erreur','texte'=>'Réservation pas encore disponible'], 'resultat'=>null]
```

**Routes de `public/index.php`** (écrites à l'étape 0, plus jamais modifiées) :
```php
use Bungalows\{Annulation, Devis, Reservations};

Flight::route('POST /devis', function () {
    $d = demande();
    page(['saisie' => $d, 'resultat' => Devis::etablir(Base::ouvrir(), $d, jourDuFormulaire())]);
});
Flight::route('POST /reserver', function () {
    $d = demande();
    page(['saisie' => $d] + Reservations::reserver(Base::ouvrir(), $d, jourDuFormulaire()));
});
Flight::route('POST /annuler/@id', function (string $id) {
    page(['message' => Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire())]);
});
```

## 0.5 Comment chacun teste sans l'autre

| Personne | Ce qu'elle teste | Sans attendre parce que… |
|---|---|---|
| A | Jeux d'essai du niveau 1 sur la capacité, l'adulte, les dates, les 30 nuits | `Disponibilite` (bouchon) dit toujours « libre » |
| A | Prix d'une nuit (180 000 / 216 000 / 324 000), séjour minimal (24 → 27 déc., 14 → 16 juil., 20 → 23 déc.) | `Tarif` est pur : `tests/A-tarif.php` |
| A | Annulations Rakoto (27 déc., 3 janv., 5 janv. : versé 137 000, net 456 000) | la réservation est **déjà dans `../seed.sql`** |
| A | Annulations haute saison (Vanille 10 → 15 août 2027) | insérer la ligne à la main : `INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, net, taxe, verse, cree_le) VALUES (2,'Test','test@exemple.mg','2027-08-10','2027-08-15',2,0,1458000,20000,438000,'2026-12-18');` |
| B | Jeux d'essai d'occupation du niveau 1 (Rasoa, fermeture Vanille…) | `Validation` (bouchon) dit toujours « valide » |
| B | Remise, taxe, acompte des exemples A à H | `Remises` prend le **sous-total donné dans le tableau** : `tests/B-remises.php` |
| B | Exemple E (pas de fidélité en haute saison) | passer `$auMoinsUneNuitHaute = true` directement à `Remises::remise` |
| B | Réservation, double réservation, `concurrence.php` | `Devis` tourne avec les bouchons ; les montants exacts arrivent quand A pousse `Tarif` |

Quand les deux ont poussé un niveau : **chacun** rejoue **tous** les jeux d'essai du niveau dans la page (pas seulement les siens) et le note dans son journal.

## 0.6 Répartition par niveau

| Niveau | Personne A | Personne B |
|---|---|---|
| 0 | Étape 0 ensemble (squelette, contrats, bouchons, routes) | Étape 0 ensemble |
| 1 | `Validation` : R1, R3, R4, bungalow inexistant, ordre des refus (§ 2.4) | `Disponibilite::estLibre` (R2, requête SQL unique, `$ignorerId`), `Devis` niveau 1, questions 1 et 2 |
| 2 | `Tarif` : R5, R6, R7 | `Clients` + `Remises` : R8 à R12 ; `Devis` complet (affichage du devis et du détail), questions 3 et 4 |
| 3 | `Annulation` : R13, R14, refus d'annulation ; table de décision ; questions 5 et 6 | `Reservations` : R15 (`BEGIN IMMEDIATE`, `try/finally`) ; `concurrence.php` ; question 7 |
| Bonus | Bonus B (`bonus-declencheur.sql`) + question bonus | Bonus A (`Disponibilite::prochaineArrivee`) |
| Fin | Ses sections de `../NOTES.md`, ses captures, ses journaux | Ses sections de `../NOTES.md`, ses captures, ses journaux |

**Seul point d'attente réel** : l'affichage de la prochaine arrivée libre (Bonus A) dans la page demanderait de modifier la vue ; si vous le faites, B en est le seul propriétaire (`../app/views/accueil.php`), après accord.

## 0.7 Liste de contrôle (cocher `[x]` au fur et à mesure)

### Étape 0 (ensemble)

- [ ] Dépôt public créé, B ajouté avec droit d'écriture, commit `Projet de départ` poussé
- [ ] B a cloné le dépôt
- [ ] Namespaces corrigés en `Bungalows` (`Base.php`, `Dates.php`, `use` de `index.php`)
- [ ] Fichiers de `src/` créés avec les bouchons du § 0.4
- [ ] `Catalogue::bungalow` codé
- [ ] 4 routes écrites dans `public/index.php`
- [ ] `composer dump-autoload` + page testée : « Calculer » affiche « Demande acceptable »
- [ ] Commit `Squelette : contrats et bouchons` poussé
- [ ] Chacun a créé son `journal/journal-ETU<numéro>.md` et son `journal/journal-ia-ETU<numéro>.md`

### Personne A

**Niveau 1**
- [ ] R1 : vraie date `AAAA-MM-JJ` (30 février refusé, testé avec `curl`)
- [ ] R1 : arrivée pas dans le passé (jour même permis)
- [ ] R1 : départ strictement après l'arrivée
- [ ] Date invalide → **seul** ce refus affiché
- [ ] R3 : capacité `adultes + ceil(enfants / 2)`
- [ ] R4 : 30 nuits au plus
- [ ] R4 : au moins un adulte
- [ ] Bungalow inexistant refusé
- [ ] Refus durée / adulte / capacité affichés ensemble
- [ ] Jeux d'essai de validation du niveau 1 passés
- [ ] Commits poussés et notés dans le journal

**Niveau 2**
- [ ] R5 : `coefficientSaison` (150 / 120 / 100, bornes incluses)
- [ ] `estHauteSaison`
- [ ] R6 : `prixNuit` avec week-end (vendredi, samedi) et arrondi entier
- [ ] Prix vérifiés : 180 000 / 216 000 / 324 000
- [ ] R7 : `sejourMinimal` (5 / 3 / 1)
- [ ] Séjour minimal vérifié : 24 → 27 déc. refus, 14 → 16 juil. refus, 20 → 23 déc. accepté
- [ ] `tests/A-tarif.php` écrit
- [ ] Commits poussés et notés dans le journal

**Niveau 3**
- [ ] Table de décision de l'annulation écrite dans `NOTES.md` (avant de coder)
- [ ] R13 : `pourcentagePenalite` (0 / 30 / 70 / 100)
- [ ] R14 : seuils doublés si la **nuit d'arrivée** est en haute saison
- [ ] Pénalité, remboursement, reste dû (arrondis entiers)
- [ ] `annuler` : `UPDATE` (statut `ANNULEE`, pénalité, remboursement, `annulee_le`), pas de `DELETE`
- [ ] Refus : réservation inconnue
- [ ] Refus : déjà annulée
- [ ] Refus : date d'annulation ≥ départ
- [ ] Essais Rakoto (27 déc., 3 janv., 5 janv.) passés
- [ ] Essais haute saison (13 juil., 28 juil., 6 août, 7 août) passés
- [ ] Commits poussés et notés dans le journal

**Bonus et fin**
- [ ] Bonus B : `bonus-declencheur.sql` (`CHEVAUCHEMENT`) + démonstration avec deux `INSERT`
- [ ] Question bonus
- [ ] `NOTES.md` : binôme, répartition, architecture
- [ ] `NOTES.md` : cas limites n° 1 à 3
- [ ] `NOTES.md` : questions 5 et 6
- [ ] `NOTES.md` : mon bogue le plus instructif
- [ ] Captures : un refus, une annulation
- [ ] Journal de bord complet (hash, relectures, étiquettes)
- [ ] Journal IA complet (déclaration, bilan)

### Personne B

**Niveau 1**
- [ ] Question 1 (condition de chevauchement) résolue sur papier
- [ ] R2 : `estLibre` avec **une** requête SQL et paramètres liés
- [ ] Seules les réservations `CONFIRMEE` comptent
- [ ] Les fermetures bloquent (mêmes bornes)
- [ ] Paramètre `$ignorerId` géré
- [ ] Arrivée le jour d'un départ acceptée
- [ ] `Devis` niveau 1 : refus ou « demande acceptable »
- [ ] Jeux d'essai d'occupation du niveau 1 passés (Rasoa, fermeture Vanille…)
- [ ] Commits poussés et notés dans le journal

**Niveau 2**
- [ ] R9 : `Clients::sejoursTermines` (courriel trim + minuscules, `depart <= jour`, `CONFIRMEE`)
- [ ] R8 : remise longue durée 10 % / 15 %
- [ ] R9 : remise fidélité 5 % / 8 %, non applicable en haute saison
- [ ] R10 : la plus forte, égalité → longue durée, arrondi entier
- [ ] R11 : taxe 2 000 Ar × adulte × min(nuits, 7)
- [ ] R12 : acompte 30 % arrondi au millier supérieur, plafonné au net, net entier si arrivée < 7 jours
- [ ] `tests/B-remises.php` écrit (exemples A à H avec les sous-totaux donnés)
- [ ] `Devis` complet : contrôle R7 + R2, lignes du devis, détail nuit par nuit
- [ ] Exemples A à H vérifiés dans la page (une fois `Tarif` de A poussé)
- [ ] Commits poussés et notés dans le journal

**Niveau 3**
- [ ] R15 : `reserver` dans `BEGIN IMMEDIATE`
- [ ] `COMMIT` ou `ROLLBACK` dans **tous** les cas (`try/finally`)
- [ ] Enregistre net, taxe, acompte (= versé), `cree_le`
- [ ] Double réservation du même séjour : la seconde est refusée
- [ ] Réservation recréée après annulation : acceptée
- [ ] `concurrence.php` (a) : sans verrou, double réservation possible
- [ ] `concurrence.php` (b) : avec la méthode protégée, seconde demande refusée
- [ ] Commits poussés et notés dans le journal

**Bonus et fin**
- [ ] Bonus A : `prochaineArrivee` (horizon d'un an) + affichage dans la page
- [ ] `NOTES.md` : cas limites n° 4 à 6
- [ ] `NOTES.md` : questions 1, 2, 3, 4, 7
- [ ] `NOTES.md` : mon bogue le plus instructif
- [ ] Captures : un devis, une réservation
- [ ] Journal de bord complet (hash, relectures, étiquettes)
- [ ] Journal IA complet (déclaration, bilan)

### Étiquettes et livraison (les deux)

- [ ] Niveau 1 : chacun a rejoué **tous** les jeux d'essai → étiquette `niveau-1` poussée
- [ ] Niveau 2 : chacun a rejoué **tous** les jeux d'essai → étiquette `niveau-2` poussée
- [ ] Niveau 3 : chacun a rejoué **tous** les jeux d'essai → étiquette `niveau-3` poussée
- [ ] Relecture croisée de chaque niveau notée dans les journaux
- [ ] Aucun mot de passe, clé ou donnée réelle dans le dépôt
- [ ] Dépôt ouvert en navigation privée : tout est visible
- [ ] Tout est poussé avant la clôture

---


# 1. Présentation

Vous recevez un **projet de départ** : le simulateur de réservation d'un petit hôtel de bungalows à Nosy Be, réalisé avec **Flight PHP** et **SQLite**. Il démarre et affiche une page : la liste des bungalows, un formulaire de demande de séjour et la liste des réservations existantes. En revanche, **le formulaire ne fait encore rien**.

Mme Voahangy, la gérante, vous demande des **modifications**, réparties en trois niveaux. Vous travaillez en **binôme** et vous **livrez le projet modifié**.

| Niveau | Thème | Travail demandé |
|---|---|---|
| 1 | Disponibilité et validation | Refuser les demandes impossibles ou absurdes |
| 2 | Tarification | Calculer un devis complet |
| 3 | Annulation et réservation sûre | Enregistrer une réservation, gérer les annulations, empêcher les doubles réservations |
| Bonus | Défense en profondeur | Déclencheur SQL, recherche de dates libres |

## 1.1 Contenu du projet de départ

```
public/index.php         routes Flight : seule la page d'accueil existe
app/views/accueil.php    page unique (formulaire, résultat, liste des réservations)
src/Base.php             connexion SQLite
src/Dates.php            petits outils de dates (lire, écart en jours, ajouter, liste des nuits)
schema.sql, seed.sql     tables et données de démonstration
NOTES.md                 notes du binôme, à compléter
journal/modele-journal.md      modèle du journal de bord individuel (hash de commit)
journal/modele-journal-ia.md   modèle du journal d'usage de l'IA individuel
```

**À ajouter par vous** : les routes `POST /devis`, `POST /reserver` et `POST /annuler/@id` dans `public/index.php`, et les classes de votre choix dans `../src` (espace de noms `Bungalows`, chargé automatiquement par Composer). Gardez les routes courtes : les règles de gestion vont dans des classes de `src/`.

La page affiche les variables que la route lui transmet. Elles sont décrites dans le commentaire de la fonction `page()` de `public/index.php` :

- `resultat` : `erreurs` (liste de textes), `lignes` (paires libellé / valeur), `detail` (paires nuit / prix), `reservable` (booléen) ;
- `message` : un texte de confirmation ou d'erreur ;
- `saisie` : les champs du formulaire à réafficher.

## 1.2 Données de démonstration

| Élément | Contenu |
|---|---|
| Bungalows | Ylang (2 places, 120 000 Ar), Vanille (4 places, 180 000 Ar), Baobab (6 places, 250 000 Ar) |
| Fermeture | Vanille : du 1er mars 2027 (inclus) au 8 mars 2027 (exclu), travaux de toiture |
| Rakoto Andrianina (`rakoto@exemple.mg`) | 2 séjours terminés en 2026, et Ylang du 10 au 14 janvier 2027 |
| Rasoa Miora (`rasoa@exemple.mg`) | Ylang du 14 au 16 janvier 2027 |
| Randria Faly (`faly@exemple.mg`) | 5 séjours terminés en 2025 et 2026, et Baobab du 2 au 9 février 2027 |

Pour repartir d'une base neuve : supprimer le fichier `data/bungalows.sqlite`.

## 1.3 Démarrage

```bash
composer install
php -S localhost:8000 -t public    # page : http://localhost:8000
```

Le projet est suivi avec **Git** et hébergé sur un **dépôt public en ligne** (GitHub ou GitLab.com), un dépôt par binôme :

1. une personne du binôme crée le dépôt vide, en visibilité **publique**, sans fichier d'initialisation, et ajoute l'autre comme collaboratrice ou collaborateur avec droit d'écriture ;
2. dans le dossier du projet : `git init`, `git add .`, premier commit `Projet de départ`, puis `git remote add origin <adresse du dépôt>` et `git push -u origin main` ;
3. l'autre personne fait `git clone`, puis chacun travaille avec **son propre compte** et pousse (`git push`) après chaque commit ;
4. vérifiez que le dépôt s'ouvre dans une fenêtre de navigation privée, sans connexion.

Le dépôt étant public, ne publiez aucun mot de passe, aucune clé ni donnée personnelle réelle. Le fichier `.gitignore` fourni exclut déjà `vendor/` et la base SQLite.

## 1.4 Travail en binôme

Répartissez-vous chaque niveau en deux parties indépendantes, puis relisez le code de l'autre avant de passer au niveau suivant.

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

Au niveau 2, B a besoin du prix des nuits écrit par A : convenez ensemble des noms des méthodes avant de commencer.

## 1.5 Journal de bord

Faites au moins **un commit par tâche**, avec un message court en français (« Ajout du contrôle de capacité »). Notez-le dans **votre journal** : date et heure, niveau, tâche, **hash du commit** (7 premiers caractères de `git log --oneline`), jeu d'essai vérifié. Posez une étiquette `niveau-1`, `niveau-2`, `niveau-3` en fin de niveau, et poussez-la (`git push --tags`).

**Un journal par personne.** Chaque membre du binôme copie le modèle `journal/modele-journal.md` sous le nom `journal/journal-ETU` suivi de son numéro d'étudiant (exemple : `journal/journal-ETU1234.md`) et le tient à jour lui-même. Les journaux sont dans le dossier `../journal` **du dépôt public** : ils sont envoyés avec le code, à chaque `git push`. Le hash écrit dans un journal doit correspondre à un commit de son auteur, visible dans l'historique en ligne.

## 1.6 Usage de l'IA

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans votre **journal IA individuel** : copie de `journal/modele-journal-ia.md` sous le nom `journal/journal-ia-ETU` suivi de votre numéro (exemple : `journal/journal-ia-ETU1234.md`). Chaque ligne indique l'outil, la demande, la réponse gardée, modifiée ou rejetée, vos modifications, la vérification et le hash du commit. Vous restez responsables du code livré : chaque membre du binôme doit pouvoir l'expliquer et le modifier en séance.

## 1.7 Conventions

- **Dates** : texte `AAAA-MM-JJ`. Les comparaisons de textes (`<`, `>=`) fonctionnent avec ce format.
- **Une nuit** est désignée par la date du soir. Un séjour du 10 au 12 comporte deux nuits : le 10 et le 11. Le jour du départ n'est pas une nuit.
- **Montants** : entiers, en ariary. Aucun nombre à virgule dans les calculs d'argent. Pour arrondir à l'entier le plus proche (0,5 vers le haut) avec des entiers : `intdiv(valeur * pourcentage + moitié_du_diviseur, diviseur)`.
- **La date du jour est un paramètre** de vos méthodes, jamais lue au milieu des calculs. Le formulaire propose un champ « Date du jour (simulation) » : utilisez-le pour simuler une autre date. Un `date()` caché dans une règle rend les vérifications impossibles.
- **Refus** : chaque refus s'affiche sous forme de texte clair dans la page.
- Données fictives : noms comme Rakoto Andrianina ou Rasoa Miora, adresses en `@exemple.mg`.

---

# 2. Exigences de la gérante

## 2.1 Disponibilité et validité (niveau 1)

| N° | Exigence |
|---|---|
| R1 | Les deux dates sont de **vraies dates** au format `AAAA-MM-JJ` (le 30 février n'existe pas). L'arrivée n'est pas dans le passé (arriver le jour même est permis). Le départ est **strictement après** l'arrivée. |
| R2 | Deux séjours **se chevauchent** s'ils ont **au moins une nuit en commun**. Un départ le jour J et une arrivée le jour J ne se chevauchent pas. Seules les réservations `CONFIRMEE` comptent. Les périodes de fermeture bloquent comme des réservations (mêmes bornes). |
| R3 | **Capacité** : `adultes + enfants/2` (arrondi à l'entier supérieur) ne dépasse pas la capacité du bungalow. Deux enfants (moins de 12 ans) occupent une place. |
| R4 | Un séjour dure **30 nuits au plus**. Il faut **au moins un adulte**. |

## 2.2 Tarification (niveau 2)

| N° | Exigence |
|---|---|
| R5 | **Saison**, selon la date de chaque nuit : <br>• **haute (150 %)** : du 15 juillet au 15 septembre, et du 15 décembre au 5 janvier ; <br>• **moyenne (120 %)** : du 1er mai au 14 juillet, et du 16 septembre au 30 novembre ; <br>• **basse (100 %)** : le reste (6 janvier au 30 avril, 1er au 14 décembre). Bornes incluses. |
| R6 | **Week-end** : les nuits du **vendredi** et du **samedi** sont majorées de 20 %. La majoration se **multiplie** avec la saison. Prix d'une nuit = `base × saison% × week-end% / 10 000`, arrondi à l'ariary le plus proche (0,5 vers le haut). |
| R7 | **Séjour minimal** : **5 nuits** si au moins une nuit tombe entre le 24 décembre et le 1er janvier (inclus). Sinon **3 nuits** si au moins une nuit est de haute saison. Sinon 1 nuit. L'exigence la plus forte s'applique. |
| R8 | **Remise de longue durée** sur le total des nuits : 10 % à partir de 7 nuits, 15 % à partir de 14 nuits. |
| R9 | **Remise de fidélité** : 5 % pour un client ayant au moins 2 séjours terminés, 8 % à partir de 5 séjours terminés. **Elle ne s'applique pas** si au moins une nuit du séjour est de haute saison. Un séjour terminé est une réservation `CONFIRMEE` dont le départ est à la date du jour ou avant. Le courriel identifie le client (majuscules et espaces autour ignorés). |
| R10 | Les remises **ne se cumulent pas** : on applique la plus forte. En cas d'égalité de pourcentage, la remise de longue durée est retenue. Remise en ariary = `sous_total × pourcentage / 100`, arrondie à l'ariary le plus proche (0,5 vers le haut). |
| R11 | **Taxe de séjour** : 2 000 Ar par **adulte** et par nuit, comptée sur les **7 premières nuits** seulement. Les enfants sont exonérés. La taxe n'est jamais remisée et se paie **sur place**. |
| R12 | **Acompte** (payé en ligne) : 30 % du **net** (total des nuits après remise, hors taxe), **arrondi au millier d'ariary supérieur**, sans dépasser le net. Si l'arrivée est dans **moins de 7 jours** (à la date du jour), le **net entier** est exigé. |

Vocabulaire : **sous-total** = somme des prix des nuits ; **net** = sous-total − remise ; **total** = net + taxe.

## 2.3 Annulation et réservation sûre (niveau 3)

| N° | Exigence |
|---|---|
| R13 | **Pénalité d'annulation**, en pourcentage du **net**, selon le nombre de jours entre la date d'annulation et l'arrivée (tableau ci-dessous). Pénalité arrondie à l'ariary le plus proche (0,5 vers le haut). `remboursement = max(0, versé − pénalité)`. `reste dû = max(0, pénalité − versé)`. |
| R14 | **Haute saison** : si la **nuit d'arrivée** est de haute saison (coefficient 150), les seuils de jours sont **doublés** (tableau ci-dessous). Seule la nuit d'arrivée compte, pas le reste du séjour. |
| R15 | La vérification de disponibilité et l'enregistrement se font **dans la même transaction**, verrouillée dès le début. Deux clients simultanés ne peuvent pas obtenir le même bungalow. |

| Jours avant l'arrivée | Arrivée hors haute saison | Arrivée en haute saison |
|---|---|---|
| 14 ou plus (28 ou plus en haute saison) | 0 % | 0 % |
| 7 à 13 (14 à 27) | 30 % | 30 % |
| 2 à 6 (4 à 13) | 70 % | 70 % |
| 0 ou 1 (0 à 3), ou arrivée dépassée | 100 % | 100 % |

Les seuils en jours de la colonne « haute saison » sont ceux écrits entre parenthèses dans la première colonne.

## 2.4 Procédure et refus

- Si une date est invalide, **seul** ce refus s'affiche. Les refus sur la durée, l'adulte et la capacité s'affichent ensemble s'ils se cumulent.
- Le séjour minimal (R7) et l'indisponibilité (R2) ne sont contrôlés que si la demande est valide. Les deux refus peuvent alors s'afficher ensemble.
- Une réservation acceptée enregistre le net, la taxe et l'acompte (considéré comme **versé**) dans la table `reservation`.
- Une annulation est une suppression **logique** : la ligne reste, son statut devient `ANNULEE`, et la pénalité, le remboursement et la date d'annulation sont enregistrés. Une réservation annulée ne bloque plus le bungalow.
- Refus d'annulation : réservation inconnue, réservation déjà annulée, date d'annulation égale ou postérieure au départ (séjour terminé).
- Un numéro de bungalow inexistant est refusé.

---

# 3. Niveau 1 : disponibilité et validation

> **Message de Mme Voahangy.** « Mon plus grand cauchemar : louer deux fois le même bungalow. Et je reçois des demandes absurdes : départ avant l'arrivée, six personnes dans un bungalow de deux places… Je veux que le simulateur les refuse. »

## Travail demandé

1. Ajoutez la route `POST /devis`. À ce niveau, elle contrôle la demande (R1, R3, R4) et la disponibilité (R2), puis affiche soit la liste des refus, soit un message « demande acceptable ».
2. Écrivez la logique dans des classes de `../src`. La disponibilité interroge la base avec **une requête SQL** qui compte les lignes en conflit, avec des paramètres liés. N'écrivez pas une boucle PHP sur toutes les réservations.
3. Prévoyez que la disponibilité puisse ignorer une réservation précise : ce sera utile pour modifier un séjour existant.

Avant de coder, complétez ce tableau à la main :

| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | |
| 10 → 14 janvier | 13 → 15 janvier | |
| 10 → 20 janvier | 12 → 13 janvier | |
| 10 → 12 janvier | 10 → 12 janvier | |

**Question 1.** Quelle condition unique, avec deux comparaisons, couvre les quatre cas ? Un dessin de deux segments sur une droite aide beaucoup.

## Jeux d'essai

Réglez la « date du jour (simulation) » sur **2026-12-18**.

| Bungalow | Séjour | Adultes / enfants | Résultat attendu |
|---|---|---|---|
| Ylang | 10 → 13 février 2027 | 2 / 1 | Refus : capacité (2 + 1 = 3 places pour 2) |
| Vanille | 10 → 13 février 2027 | 2 / 4 | Accepté (2 + 2 = 4 places) |
| Vanille | 10 → 13 février 2027 | 2 / 5 | Refus : capacité (2 + 3 = 5 places pour 4) |
| Vanille | 10 → 13 février 2027 | 0 / 1 | Refus : au moins un adulte |
| Vanille | 30 février 2027 → 4 mars 2027 | 2 / 0 | Refus : date invalide (saisie impossible dans le champ date : testez avec une requête `curl`) |
| Vanille | 10 → 10 février 2027 | 2 / 0 | Refus : départ pas après l'arrivée |
| Vanille | 10 février → 13 mars 2027 | 2 / 0 | Refus : plus de 30 nuits |
| Ylang | 10 → 12 décembre 2026 | 2 / 0 | Refus : arrivée dans le passé |
| Ylang | 14 → 16 janvier 2027 | 2 / 0 | Refus : occupé (séjour de Rasoa Miora) |
| Ylang | 13 → 15 janvier 2027 | 2 / 0 | Refus : occupé (une nuit en commun) |
| Ylang | 12 → 16 janvier 2027 | 2 / 0 | Refus : occupé |
| Ylang | 16 → 18 janvier 2027 | 2 / 0 | Accepté (arrivée le jour d'un départ) |
| Vanille | 2 → 4 mars 2027 | 2 / 0 | Refus : occupé (fermeture) |
| Vanille | 27 février → 1er mars 2027 | 2 / 0 | Accepté (départ le jour de la fermeture) |
| Vanille | 8 → 10 mars 2027 | 2 / 0 | Accepté (arrivée le jour de la réouverture) |

**Question 2 (à noter dans `../NOTES.md`).** Pourquoi la disponibilité doit-elle accepter une arrivée le jour d'un départ ? Donnez un exemple de la vie réelle.

---

# 4. Niveau 2 : tarification

> **Message de Mme Voahangy.** « Maintenant les prix. Ils changent selon la saison, et le week-end coûte plus cher. Les séjours longs ont une remise, mes clients fidèles aussi, mais je ne veux pas tout cumuler sinon je perds de l'argent. À Noël, personne ne vient pour une nuit. Et je veux un acompte. »

## Travail demandé

1. Complétez la route `POST /devis` : après les contrôles du niveau 1, elle contrôle le séjour minimal (R7) puis calcule le devis (R5, R6, R8 à R12).
2. Le devis affiche : nombre de nuits, sous-total, remise (type et pourcentage), net, taxe de séjour, total et acompte, avec le détail nuit par nuit.
3. Le nombre de séjours terminés du client (R9) se compte en base à partir de son courriel et de la date du jour.

**Ordre de calcul conseillé.** Écrivez-le sur une feuille avant de coder :

```
nuits → prix de chaque nuit → sous-total
      → remise de durée ?  remise de fidélité (sauf haute saison) ? → la plus forte
      → net → taxe → total → acompte
```

## Jeux d'essai

Date du jour simulée : **2026-12-18**, sauf indication. Les clients inconnus (adresse quelconque) n'ont aucun séjour terminé. Deux adultes, sauf indication.

**Prix d'une nuit** (Vanille, 180 000 Ar) : jeudi 4 février 2027 : 180 000 ; vendredi 5 février 2027 : 216 000 ; vendredi 16 juillet 2027 : 324 000.

| | Bungalow, séjour, client | Nuits | Sous-total | Remise | Net | Taxe | Acompte |
|---|---|---|---|---|---|---|---|
| A | Vanille, 4 → 7 février 2027, inconnu | 3 | 612 000 | aucune | 612 000 | 12 000 | 184 000 |
| B | Vanille, 8 → 15 février 2027, inconnu | 7 | 1 332 000 | longue durée 10 % : 133 200 | 1 198 800 | 28 000 | 360 000 |
| C | idem B, `faly@exemple.mg` (8 % possible) | 7 | 1 332 000 | longue durée 10 % : 133 200 | 1 198 800 | 28 000 | 360 000 |
| D | Vanille, 8 → 13 février 2027, `faly@exemple.mg`, 3 adultes + 1 enfant | 5 | 936 000 | fidélité 8 % : 74 880 | 861 120 | 30 000 | 259 000 |
| D2 | Vanille, 8 → 13 février 2027, `rakoto@exemple.mg` | 5 | 936 000 | fidélité 5 % : 46 800 | 889 200 | 20 000 | 267 000 |
| E | Vanille, 13 → 18 juillet 2027, `faly@exemple.mg` | 5 | 1 350 000 | aucune (haute saison) | 1 350 000 | 20 000 | 405 000 |
| F | Baobab, 1er → 15 mars 2027, inconnu | 14 | 3 700 000 | longue durée 15 % : 555 000 | 3 145 000 | 28 000 | 944 000 |
| G | Baobab, 1er → 11 mars 2027, inconnu, **date du jour 2027-02-26** | 10 | 2 600 000 | longue durée 10 % : 260 000 | 2 340 000 | 28 000 | 2 340 000 (net entier, arrivée dans moins de 7 jours) |
| H | Vanille, 28 décembre 2027 → 3 janvier 2028, inconnu, 2 adultes + 2 enfants | 6 | 1 728 000 | aucune | 1 728 000 | 24 000 | 519 000 |

**Séjour minimal** (Vanille, inconnu) : 24 → 27 décembre 2027 : refus (5 nuits minimum) ; 14 → 16 juillet 2027 : refus (3 nuits minimum, la nuit du 15 est de haute saison) ; 20 → 23 décembre 2027 : accepté.

**Question 3.** Dans l'exemple C, la remise de fidélité est écartée. Dans l'exemple E, elle n'existe pas du tout. Expliquez la différence entre « non cumulable » (R10) et « non applicable » (R9).

**Question 4.** Dans l'exemple F, la taxe est de 28 000 Ar pour 14 nuits. Pourquoi ?

---

# 5. Niveau 3 : annulation et réservation sûre

> **Message de Mme Voahangy.** « Les clients annulent, et je veux une règle claire : plus c'est tard, plus ils paient. En haute saison, je suis plus sévère car je ne revends pas le bungalow. Et une dernière chose : samedi, deux clients ont réservé le même bungalow à la même seconde. Plus jamais ça. »

## Travail demandé

1. **Réservation.** Ajoutez la route `POST /reserver`. Elle refait tous les contrôles et le calcul du devis, puis enregistre la réservation avec l'acompte comme somme versée. Le contrôle de disponibilité et l'insertion se font dans **une transaction** démarrée par `BEGIN IMMEDIATE`, terminée par `COMMIT` ou `ROLLBACK` dans **tous** les cas, même en cas d'exception.
2. **Annulation.** Ajoutez la route `POST /annuler/@id` (R13, R14). Avant de coder, construisez dans `../NOTES.md` une **table de décision** : une ligne par palier, pour les deux saisons. Elle sert à écrire le code et à choisir vos cas de test.
3. **Preuve de concurrence.** Écrivez un petit script `concurrence.php` qui ouvre **deux connexions** SQLite sur le même fichier et montre : (a) qu'une vérification suivie d'une insertion **sans verrou** laisse passer une double réservation ; (b) que votre méthode de réservation protégée refuse la seconde demande tant que la première est en cours.

## Jeux d'essai : annulation

Pour chaque essai, repartez d'une base neuve (suppression de `data/bungalows.sqlite`). La « date du jour » du formulaire est la **date d'annulation**.

| Réservation | Date d'annulation | Jours avant | Pénalité | Remboursement | Reste dû |
|---|---|---|---|---|---|
| Rakoto (Ylang, 10 → 14 janvier 2027, net 456 000, versé 137 000) | 27 décembre 2026 | 14 | 0 | 137 000 | 0 |
| idem | 3 janvier 2027 | 7 | 30 % : 136 800 | 200 | 0 |
| idem | 5 janvier 2027 | 5 | 70 % : 319 200 | 0 | 182 200 |

Haute saison : créez d'abord une réservation Vanille du 10 au 15 août 2027 pour un client inconnu (date du jour 2026-12-18 : net 1 458 000, taxe 20 000, acompte versé 438 000), puis annulez-la à la date indiquée :

| Date d'annulation | Jours avant | Pénalité | Remboursement | Reste dû |
|---|---|---|---|---|
| 13 juillet 2027 | 28 | 0 | 438 000 | 0 |
| 28 juillet 2027 | 13 | 70 % : 1 020 600 | 0 | 582 600 |
| 6 août 2027 | 4 | 70 % : 1 020 600 | 0 | 582 600 |
| 7 août 2027 | 3 | 100 % : 1 458 000 | 0 | 1 020 000 |

Autres essais :
- Annuler une réservation déjà annulée : refus.
- Annuler à la date du départ ou après : refus (séjour terminé).
- Après une annulation, recréer la **même** réservation : accepté, car la réservation annulée ne bloque plus.
- Réserver deux fois de suite le même séjour : le second est refusé (bungalow occupé).
- Séjours terminés (R9) : un séjour annulé ou futur ne compte pas.

**Question 5.** Une arrivée le 14 juillet 2027 (saison moyenne) et une arrivée le 15 juillet 2027 (haute saison), annulées 13 jours avant, ont des pénalités différentes (30 % et 70 %). Pourquoi ?

**Question 6.** Pourquoi supprimer la ligne (`DELETE`) serait une erreur pour la gérante ? Citez deux informations perdues.

**Question 7.** Entre « vérifier la disponibilité » et « insérer », deux clients peuvent se croiser. Dessinez la séquence d'événements qui produit une double réservation, puis expliquez en quoi `BEGIN IMMEDIATE` l'empêche.

---

# 6. Bonus

## Bonus A : prochaine arrivée libre

Pour un bungalow, un nombre de nuits et une date de début de recherche, trouvez la première date d'arrivée à partir de laquelle ces nuits consécutives sont libres (ou « aucune » dans un horizon d'un an). Ajoutez-la à la page.

## Bonus B : la base se défend elle-même

Écrivez dans un fichier `bonus-declencheur.sql` un **déclencheur** (`TRIGGER`) SQLite qui refuse l'insertion d'une réservation `CONFIRMEE` chevauchant une autre, avec le message `CHEVAUCHEMENT`. Même un `INSERT` écrit à la main ou par un autre programme est alors contrôlé. Montrez-le avec deux `INSERT` directs.

**Question bonus.** Le déclencheur rend-il `BEGIN IMMEDIATE` inutile ? Argumentez.

---

# 7. Livraison

Vous livrez l'**adresse du dépôt public** du binôme. L'enseignant relève l'état du dépôt à la clôture annoncée en séance : seuls les commits **poussés** à ce moment sont pris en compte. Le dépôt contient :

- [ ] le code complet (routes dans `public/index.php`, classes dans `../src`) ;
- [ ] `concurrence.php` ;
- [ ] un journal de bord par personne, `journal/journal-ETU<numéro>.md`, complété (hash de commit, relectures croisées, étiquettes) ;
- [ ] un journal IA par personne, `journal/journal-ia-ETU<numéro>.md`, complété (déclaration, bilan personnel) ;
- [ ] `../NOTES.md` complété : répartition, architecture, **au moins 5 cas limites** (exigence, cas, décision, comment vérifié), table de décision de l'annulation, réponses aux questions 1 à 7, un bogue instructif ;
- [ ] des captures d'écran de la page : un devis, un refus, une réservation, une annulation.

---

# Annexe : points de vigilance

| Point | Piège |
|---|---|
| Bornes des périodes | Utiliser `<=` au lieu de `<` rend le départ et l'arrivée du même jour incompatibles. |
| Dates en texte | `2027-2-5` n'est pas une date valide au format demandé. |
| Nuit et date de départ | Le jour du départ n'est **pas** une nuit. |
| Arrondis | Pas de `float` : `0.1 + 0.2` ne vaut pas exactement `0.3`. Les centimes d'ariary n'existent pas. |
| « Au moins une nuit » | R7 et R9 se testent sur **toutes** les nuits, R14 seulement sur la nuit d'arrivée. |
| Date du jour | Passée en paramètre. Un `date('Y-m-d')` dans une règle fausse les vérifications. |
| Transaction | Toute sortie de la méthode (erreur ou succès) doit fermer la transaction. |
