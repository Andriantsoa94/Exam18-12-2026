# Journal d'usage de l'IA individuel (exemple rempli)

**Nom et prénom :** RALAMBOHARISON Voa-Hary Andriantsoa
**Numéro étudiant :** ETU4320
**Binôme avec :** RAHARINOSY Rindra Fitahiana (ETU4329)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 13h53 | Claude Code (Claude Opus 5.5) | Ecrire coefficientSaison (R5) avec la haute saison qui passe d'une annee a l'autre | Gardee | Aucune | 16 dates aux bornes testees avec php, toutes correctes | `cc05846` |
| 2 | 14h10 | Claude Code (Claude Opus 5.5) | Ecrire prixNuit (R6) avec le week-end et l'arrondi entier avec intdiv | Gardee | Aucune | Prix de l'enonce (180 000, 216 000, 324 000) et exemple A (612 000) | `482e1c4` |
| 3 | 14h29 | Claude Code (Claude Opus 5.5) | Generer le fichier de tests tests/A-tarif.php pour R5, R6 et R7 | Modifiee | Le test du 20 -> 23 decembre attendait 1, corrige a 3 car ces nuits sont en haute saison | php tests/A-tarif.php : 26/26 tests reussis | `d4d1daf` |
| 4 | 15h09 | Claude Code (Claude Opus 5.5) | Ecrire montants() pour la penalite, le remboursement et le reste du avec l'arrondi intdiv | Gardee | Aucune | Les 6 cas d'annulation de l'enonce donnent les bons montants | `cb42e5c` |
| 5 | 15h37 | Claude Code (Claude Opus 5.5) | Remplir les lignes du journal de bord apres chaque tache | Modifiee | L'IA avait invente les heures (jusqu'a 2h d'avance), je les ai fait remplacer par les heures reelles des commits | Chaque heure comparee avec git log | `d7b8e8b` |
| 6 | 16h16 | Claude Code (Claude Opus 5.5) | Expliquer les lignes difficiles de Tarif : la haute saison sur deux annees (MM-JJ) et a quoi sert format('N') pour le jour de la semaine | Gardee | Aucune, c'est une explication | J'ai relu coefficientSaison et prixNuit et refait le calcul a la main | aucun (explication) |
| 7 | 16h16 | Claude Code (Claude Opus 5.5) | Demander comment marchent les fonctions de src (intdiv, ceil, annuler, max, seuils doubles) | Gardee | Aucune, c'est une explication | Relecture de Validation, Tarif et Annulation | aucun (explication) |
| 8 | 16h23 | Claude Code (Claude Opus 5.5) | Faire les captures d'ecran du refus et de l'annulation avec Chrome sans fenetre | Gardee | Aucune | J'ai ouvert les deux images et compare avec la page | `ece7f2b` |

## Bilan personnel


## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
