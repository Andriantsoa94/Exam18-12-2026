<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Remises;

$echecs = 0;
$total = 0;

$verifier = function (string $nom, mixed $attendu, mixed $obtenu) use (&$echecs, &$total): void {
    $total++;
    if ($obtenu === $attendu) {
        echo "OK   - {$nom}\n";
    } else {
        $echecs++;
        echo "FAIL - {$nom} (attendu=" . json_encode($attendu) . ", obtenu=" . json_encode($obtenu) . ")\n";
    }
};

$jourDefaut = '2026-12-18';

// Exemples A à H (+ D2) du tableau Niveau 2
$exemples = [
    // [nom, sousTotal, nuits, sejoursTermines, hauteSaison, adultes, arrivee, jour, expType, expPct, expMontant, expNet, expTaxe, expAcompte]
    ['A  (Vanille 4->7 fev, inconnu)', 612000, 3, 0, false, 2, '2027-02-04', $jourDefaut, 'aucune', 0, 0, 612000, 12000, 184000],
    ['B  (Vanille 8->15 fev, inconnu)', 1332000, 7, 0, false, 2, '2027-02-08', $jourDefaut, 'longue durée', 10, 133200, 1198800, 28000, 360000],
    ['C  (idem B, faly 8% vs longue duree 10%)', 1332000, 7, 5, false, 2, '2027-02-08', $jourDefaut, 'longue durée', 10, 133200, 1198800, 28000, 360000],
    ['D  (Vanille 8->13 fev, faly 8%, 3 ad)', 936000, 5, 5, false, 3, '2027-02-08', $jourDefaut, 'fidélité', 8, 74880, 861120, 30000, 259000],
    ['D2 (Vanille 8->13 fev, rakoto 5%)', 936000, 5, 2, false, 2, '2027-02-08', $jourDefaut, 'fidélité', 5, 46800, 889200, 20000, 267000],
    ['E  (Vanille 13->18 juil, faly, haute saison)', 1350000, 5, 5, true, 2, '2027-07-13', $jourDefaut, 'aucune', 0, 0, 1350000, 20000, 405000],
    ['F  (Baobab 1->15 mars, inconnu, 14 nuits)', 3700000, 14, 0, false, 2, '2027-03-01', $jourDefaut, 'longue durée', 15, 555000, 3145000, 28000, 944000],
    ['G  (Baobab 1->11 mars, jour 2027-02-26 < 7j)', 2600000, 10, 0, false, 2, '2027-03-01', '2027-02-26', 'longue durée', 10, 260000, 2340000, 28000, 2340000],
    ['H  (Vanille 28 dec->3 jan, inconnu, 2 ad)', 1728000, 6, 0, true, 2, '2027-12-28', $jourDefaut, 'aucune', 0, 0, 1728000, 24000, 519000],
];

foreach ($exemples as [$nom, $st, $nuits, $sej, $haute, $ad, $arr, $j, $eType, $ePct, $eMont, $eNet, $eTaxe, $eAc]) {
    $r = Remises::remise($st, $nuits, $sej, $haute);
    $net = $st - $r['montant'];
    $taxe = Remises::taxe($ad, $nuits);
    $acompte = Remises::acompte($net, $arr, $j);

    $verifier("{$nom} - remise", ['type' => $eType, 'pourcentage' => $ePct, 'montant' => $eMont], $r);
    $verifier("{$nom} - net", $eNet, $net);
    $verifier("{$nom} - taxe", $eTaxe, $taxe);
    $verifier("{$nom} - acompte", $eAc, $acompte);
}

echo "\nTotal : " . ($total - $echecs) . "/{$total} tests reussis.\n";
exit($echecs > 0 ? 1 : 0);
