<?php
declare(strict_types=1);

require __DIR__ . '/B-outils.php';

use Bungalows\Remises;

$jourDefaut = '2026-12-18';

$exemples = [
    [
        'nom' => 'A  (Vanille 4->7 fev, inconnu)',
        'sousTotal' => 612000, 'nuits' => 3, 'sejours' => 0, 'haute' => false,
        'adultes' => 2, 'arrivee' => '2027-02-04', 'jour' => $jourDefaut,
        'remise' => ['type' => 'aucune', 'pourcentage' => 0, 'montant' => 0],
        'net' => 612000, 'taxe' => 12000, 'acompte' => 184000,
    ],
    [
        'nom' => 'B  (Vanille 8->15 fev, inconnu)',
        'sousTotal' => 1332000, 'nuits' => 7, 'sejours' => 0, 'haute' => false,
        'adultes' => 2, 'arrivee' => '2027-02-08', 'jour' => $jourDefaut,
        'remise' => ['type' => 'longue durée', 'pourcentage' => 10, 'montant' => 133200],
        'net' => 1198800, 'taxe' => 28000, 'acompte' => 360000,
    ],
    [
        'nom' => 'C  (idem B, faly 8% vs longue duree 10%)',
        'sousTotal' => 1332000, 'nuits' => 7, 'sejours' => 5, 'haute' => false,
        'adultes' => 2, 'arrivee' => '2027-02-08', 'jour' => $jourDefaut,
        'remise' => ['type' => 'longue durée', 'pourcentage' => 10, 'montant' => 133200],
        'net' => 1198800, 'taxe' => 28000, 'acompte' => 360000,
    ],
    [
        'nom' => 'D  (Vanille 8->13 fev, faly 8%, 3 ad)',
        'sousTotal' => 936000, 'nuits' => 5, 'sejours' => 5, 'haute' => false,
        'adultes' => 3, 'arrivee' => '2027-02-08', 'jour' => $jourDefaut,
        'remise' => ['type' => 'fidélité', 'pourcentage' => 8, 'montant' => 74880],
        'net' => 861120, 'taxe' => 30000, 'acompte' => 259000,
    ],
    [
        'nom' => 'D2 (Vanille 8->13 fev, rakoto 5%)',
        'sousTotal' => 936000, 'nuits' => 5, 'sejours' => 2, 'haute' => false,
        'adultes' => 2, 'arrivee' => '2027-02-08', 'jour' => $jourDefaut,
        'remise' => ['type' => 'fidélité', 'pourcentage' => 5, 'montant' => 46800],
        'net' => 889200, 'taxe' => 20000, 'acompte' => 267000,
    ],
    [
        'nom' => 'E  (Vanille 13->18 juil, faly, haute saison)',
        'sousTotal' => 1350000, 'nuits' => 5, 'sejours' => 5, 'haute' => true,
        'adultes' => 2, 'arrivee' => '2027-07-13', 'jour' => $jourDefaut,
        'remise' => ['type' => 'aucune', 'pourcentage' => 0, 'montant' => 0],
        'net' => 1350000, 'taxe' => 20000, 'acompte' => 405000,
    ],
    [
        'nom' => 'F  (Baobab 1->15 mars, inconnu, 14 nuits)',
        'sousTotal' => 3700000, 'nuits' => 14, 'sejours' => 0, 'haute' => false,
        'adultes' => 2, 'arrivee' => '2027-03-01', 'jour' => $jourDefaut,
        'remise' => ['type' => 'longue durée', 'pourcentage' => 15, 'montant' => 555000],
        'net' => 3145000, 'taxe' => 28000, 'acompte' => 944000,
    ],
    [
        'nom' => 'G  (Baobab 1->11 mars, jour 2027-02-26 < 7j)',
        'sousTotal' => 2600000, 'nuits' => 10, 'sejours' => 0, 'haute' => false,
        'adultes' => 2, 'arrivee' => '2027-03-01', 'jour' => '2027-02-26',
        'remise' => ['type' => 'longue durée', 'pourcentage' => 10, 'montant' => 260000],
        'net' => 2340000, 'taxe' => 28000, 'acompte' => 2340000,
    ],
    [
        'nom' => 'H  (Vanille 28 dec->3 jan, inconnu, 2 ad)',
        'sousTotal' => 1728000, 'nuits' => 6, 'sejours' => 0, 'haute' => true,
        'adultes' => 2, 'arrivee' => '2027-12-28', 'jour' => $jourDefaut,
        'remise' => ['type' => 'aucune', 'pourcentage' => 0, 'montant' => 0],
        'net' => 1728000, 'taxe' => 24000, 'acompte' => 519000,
    ],
];

foreach ($exemples as $ex) {
    $r = Remises::remise($ex['sousTotal'], $ex['nuits'], $ex['sejours'], $ex['haute']);
    $net = $ex['sousTotal'] - $r['montant'];
    $taxe = Remises::taxe($ex['adultes'], $ex['nuits']);
    $acompte = Remises::acompte($net, $ex['arrivee'], $ex['jour']);

    verifier("{$ex['nom']} - remise", $ex['remise'], $r);
    verifier("{$ex['nom']} - net", $ex['net'], $net);
    verifier("{$ex['nom']} - taxe", $ex['taxe'], $taxe);
    verifier("{$ex['nom']} - acompte", $ex['acompte'], $acompte);
}

bilan();
