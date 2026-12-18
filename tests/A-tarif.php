<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\{Dates, Tarif};

$echecs = 0;
$total = 0;

$verifier = function (string $nom, $attendu, $obtenu) use (&$echecs, &$total): void {
    $total++;
    if ($obtenu === $attendu) {
        echo "OK   - {$nom}\n";
    } else {
        $echecs++;
        echo "FAIL - {$nom} (attendu=" . var_export($attendu, true) . ", obtenu=" . var_export($obtenu, true) . ")\n";
    }
};

// R5 : coefficient de saison, bornes incluses
$verifier('14 juillet : saison moyenne', 120, Tarif::coefficientSaison('2027-07-14'));
$verifier('15 juillet : haute saison', 150, Tarif::coefficientSaison('2027-07-15'));
$verifier('15 septembre : haute saison', 150, Tarif::coefficientSaison('2027-09-15'));
$verifier('16 septembre : saison moyenne', 120, Tarif::coefficientSaison('2027-09-16'));
$verifier('30 novembre : saison moyenne', 120, Tarif::coefficientSaison('2027-11-30'));
$verifier('1er decembre : basse saison', 100, Tarif::coefficientSaison('2027-12-01'));
$verifier('14 decembre : basse saison', 100, Tarif::coefficientSaison('2027-12-14'));
$verifier('15 decembre : haute saison', 150, Tarif::coefficientSaison('2027-12-15'));
$verifier('5 janvier : haute saison', 150, Tarif::coefficientSaison('2028-01-05'));
$verifier('6 janvier : basse saison', 100, Tarif::coefficientSaison('2028-01-06'));
$verifier('30 avril : basse saison', 100, Tarif::coefficientSaison('2027-04-30'));
$verifier('1er mai : saison moyenne', 120, Tarif::coefficientSaison('2027-05-01'));

// estHauteSaison
$verifier('15 juillet est en haute saison', true, Tarif::estHauteSaison('2027-07-15'));
$verifier('14 juillet n est pas en haute saison', false, Tarif::estHauteSaison('2027-07-14'));

// R6 : prix d'une nuit (exemples de l'enonce, Vanille 180 000)
$verifier('Jeudi 4 fevrier 2027 : 180 000', 180000, Tarif::prixNuit(180000, '2027-02-04'));
$verifier('Vendredi 5 fevrier 2027 : 216 000', 216000, Tarif::prixNuit(180000, '2027-02-05'));
$verifier('Samedi 6 fevrier 2027 : 216 000', 216000, Tarif::prixNuit(180000, '2027-02-06'));
$verifier('Dimanche 7 fevrier 2027 : 180 000', 180000, Tarif::prixNuit(180000, '2027-02-07'));
$verifier('Vendredi 16 juillet 2027 : 324 000', 324000, Tarif::prixNuit(180000, '2027-07-16'));
$verifier('Arrondi : 1 Ar en haute saison donne 2', 2, Tarif::prixNuit(1, '2027-08-10'));

// R7 : sejour minimal (exemples de l'enonce)
$verifier('24 -> 27 decembre : 5 nuits minimum', 5, Tarif::sejourMinimal(Dates::nuits('2027-12-24', '2027-12-27')));
$verifier('14 -> 16 juillet : 3 nuits minimum', 3, Tarif::sejourMinimal(Dates::nuits('2027-07-14', '2027-07-16')));
$verifier('20 -> 23 decembre : 3 nuits minimum (haute saison), donc 3 nuits acceptees', 3, Tarif::sejourMinimal(Dates::nuits('2027-12-20', '2027-12-23')));
$verifier('1er -> 3 janvier : 5 nuits minimum', 5, Tarif::sejourMinimal(Dates::nuits('2028-01-01', '2028-01-03')));
$verifier('2 -> 4 janvier : 3 nuits minimum', 3, Tarif::sejourMinimal(Dates::nuits('2028-01-02', '2028-01-04')));
$verifier('4 -> 7 fevrier : 1 nuit minimum', 1, Tarif::sejourMinimal(Dates::nuits('2027-02-04', '2027-02-07')));

echo "\nTotal : " . ($total - $echecs) . "/{$total} tests reussis.\n";
exit($echecs > 0 ? 1 : 0);
