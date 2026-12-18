<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\{Base, Reservations};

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
$demande = [
    'id_bungalow' => 2,
    'nom_client' => 'Randria Faly',
    'email' => 'faly@exemple.mg',
    'arrivee' => '2027-02-08',
    'depart' => '2027-02-13',
    'adultes' => 3,
    'enfants' => 1,
];

// 1. Premiere reservation reussie
$r1 = Reservations::reserver($db, $demande, $jour);
$verifier('1ere reservation : type === ok', $r1['message']['type'] === 'ok');
$verifier('1ere reservation : montants enregistres (net 861120, taxe 30000, verse 259000)', (function () use ($db): bool {
    $row = $db->query("SELECT * FROM reservation WHERE email = 'faly@exemple.mg' AND arrivee = '2027-02-08'")->fetch();
    return $row !== false
        && (int) $row['net'] === 861120
        && (int) $row['taxe'] === 30000
        && (int) $row['verse'] === 259000
        && $row['cree_le'] === '2026-12-18'
        && $row['statut'] === 'CONFIRMEE';
})());

// 2. Double reservation du meme sejour : refusee
$r2 = Reservations::reserver($db, $demande, $jour);
$verifier('Double reservation : type === erreur', $r2['message']['type'] === 'erreur');
$verifier('Double reservation : reservable === false', $r2['resultat']['reservable'] === false);

// 3. Annulation puis recreation du meme sejour : acceptee
$db->exec("UPDATE reservation SET statut = 'ANNULEE' WHERE email = 'faly@exemple.mg' AND arrivee = '2027-02-08'");
$r3 = Reservations::reserver($db, $demande, $jour);
$verifier('Recreation apres annulation : type === ok', $r3['message']['type'] === 'ok');
$verifier('Aucune transaction ouverte en sortie', !$db->inTransaction());

echo "\nTotal : " . ($total - $echecs) . "/{$total} tests reussis.\n";
exit($echecs > 0 ? 1 : 0);
