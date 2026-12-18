<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\{Base, Devis};

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

$echecs = 0;
$total = 0;

$verifier = function (string $nom, bool $condition) use (&$echecs, &$total): void {
    $total++;
    if ($condition) {
        echo "OK   - {$nom}\n";
    } else {
        $echecs++;
        echo "FAIL - {$nom}\n";
    }
};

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

$verifier('Valide : aucune erreur', empty($resValide['erreurs']));
$verifier('Valide : reservable === true', $resValide['reservable'] === true);
$verifier('Valide : 5 nuits dans detail', count($resValide['detail']) === 5);
$verifier('Valide : lignes non vides', count($resValide['lignes']) >= 6);
$verifier('Valide : montants contient net, taxe, acompte', isset($resValide['montants']['net'], $resValide['montants']['taxe'], $resValide['montants']['acompte']));
$verifier('Valide : taxe = 30 000 Ar (3 ad x 5 nuits x 2000)', $resValide['montants']['taxe'] === 30000);

// 2. Refus car occupé (Ylang 14 -> 16 jan 2027, sejour de Rasoa)
$resOccupe = Devis::etablir($db, [
    'id_bungalow' => 1,
    'nom_client' => 'Test',
    'email' => 'test@exemple.mg',
    'arrivee' => '2027-01-14',
    'depart' => '2027-01-16',
    'adultes' => 2,
    'enfants' => 0,
], $jour);

$verifier('Occupe Rasoa : erreur non vide', !empty($resOccupe['erreurs']));
$verifier('Occupe Rasoa : reservable === false', $resOccupe['reservable'] === false);
$verifier('Occupe Rasoa : detail vide', empty($resOccupe['detail']));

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

$verifier('Fermeture Vanille : erreur non vide', !empty($resFermeture['erreurs']));
$verifier('Fermeture Vanille : reservable === false', $resFermeture['reservable'] === false);

echo "\nTotal : " . ($total - $echecs) . "/{$total} tests reussis.\n";
exit($echecs > 0 ? 1 : 0);
