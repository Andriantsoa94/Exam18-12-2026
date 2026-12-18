<?php
declare(strict_types=1);

require __DIR__ . '/B-outils.php';

use Bungalows\{Base, Devis};

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

$jour = '2026-12-18';

// 1. Devis valide (Vanille 8 -> 13 fev 2027, Faly 8%, 3 adultes + 1 enfant)
$resValide = Devis::etablir($db, [
    'id_bungalow' => 2,
    'nom_client' => 'Randria Faly',
    'email' => 'faly@exemple.mg',
    'arrivee' => '2027-02-08',
    'depart' => '2027-02-13',
    'adultes' => 3,
    'enfants' => 1,
], $jour);

verifier('Valide : aucune erreur', true, $resValide['erreurs'] === []);
verifier('Valide : reservable === true', true, $resValide['reservable']);
verifier('Valide : 5 nuits dans detail', 5, count($resValide['detail']));
verifier('Valide : lignes non vides', true, count($resValide['lignes']) >= 6);
verifier('Valide : montants contient net, taxe, acompte', true, isset($resValide['montants']['net'], $resValide['montants']['taxe'], $resValide['montants']['acompte']));
verifier('Valide : taxe = 30 000 Ar (3 ad x 5 nuits x 2000)', 30000, $resValide['montants']['taxe']);

// 2. Refus d'occupation (Ylang 14 -> 16 jan 2027, sejour de Rasoa)
$resOccupe = Devis::etablir($db, [
    'id_bungalow' => 1,
    'nom_client' => 'Test',
    'email' => 'test@exemple.mg',
    'arrivee' => '2027-01-14',
    'depart' => '2027-01-16',
    'adultes' => 2,
    'enfants' => 0,
], $jour);

verifier('Occupe Rasoa : erreur non vide', true, $resOccupe['erreurs'] !== []);
verifier('Occupe Rasoa : reservable === false', false, $resOccupe['reservable']);
verifier('Occupe Rasoa : detail vide', [], $resOccupe['detail']);

// 3. Refus fermeture (Vanille 2 -> 4 mars 2027)
$resFermeture = Devis::etablir($db, [
    'id_bungalow' => 2,
    'nom_client' => 'Test',
    'email' => 'test@exemple.mg',
    'arrivee' => '2027-03-02',
    'depart' => '2027-03-04',
    'adultes' => 2,
    'enfants' => 0,
], $jour);

verifier('Fermeture Vanille : erreur non vide', true, $resFermeture['erreurs'] !== []);
verifier('Fermeture Vanille : reservable === false', false, $resFermeture['reservable']);

bilan();
