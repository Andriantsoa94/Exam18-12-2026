<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\{Base, Disponibilite};

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

$echecs = 0;
$total = 0;

$verifier = function (string $nom, bool $attendu, bool $obtenu) use (&$echecs, &$total): void {
    $total++;
    if ($obtenu === $attendu) {
        echo "OK   - {$nom}\n";
    } else {
        $echecs++;
        $a = $attendu ? 'true' : 'false';
        $o = $obtenu ? 'true' : 'false';
        echo "FAIL - {$nom} (attendu={$a}, obtenu={$o})\n";
    }
};

// Jeux d'essai Rakoto (Ylang 1 : 10 -> 14 janvier 2027)
$verifier('Rakoto : Ylang 10 -> 14 jan. (identique)', false, Disponibilite::estLibre($db, 1, '2027-01-10', '2027-01-14'));
$verifier('Rakoto : Ylang 11 -> 12 jan. (inclus)', false, Disponibilite::estLibre($db, 1, '2027-01-11', '2027-01-12'));
$verifier('Rakoto : Ylang 8 -> 10 jan. (depart le jour arrivee)', true, Disponibilite::estLibre($db, 1, '2027-01-08', '2027-01-10'));

// Jeux d'essai Rasoa (Ylang 1 : 14 -> 16 janvier 2027)
$verifier('Rasoa : Ylang 14 -> 16 jan. (occupe)', false, Disponibilite::estLibre($db, 1, '2027-01-14', '2027-01-16'));
$verifier('Rasoa : Ylang 13 -> 15 jan. (chevauche 1 nuit)', false, Disponibilite::estLibre($db, 1, '2027-01-13', '2027-01-15'));
$verifier('Rasoa+Rakoto : Ylang 12 -> 16 jan. (chevauche)', false, Disponibilite::estLibre($db, 1, '2027-01-12', '2027-01-16'));
$verifier('Rasoa : Ylang 16 -> 18 jan. (arrivee le jour du depart)', true, Disponibilite::estLibre($db, 1, '2027-01-16', '2027-01-18'));

// Jeux d'essai fermeture Vanille (Vanille 2 : 1er -> 8 mars 2027)
$verifier('Fermeture Vanille : 2 -> 4 mars (occupe)', false, Disponibilite::estLibre($db, 2, '2027-03-02', '2027-03-04'));
$verifier('Fermeture Vanille : 27 fev. -> 1er mars (depart jour fermeture)', true, Disponibilite::estLibre($db, 2, '2027-02-27', '2027-03-01'));
$verifier('Fermeture Vanille : 8 -> 10 mars (arrivee jour reouverture)', true, Disponibilite::estLibre($db, 2, '2027-03-08', '2027-03-10'));

// Parametre $ignorerId (ex. modification d'une reservation existante)
$rasoaId = (int) $db->query("SELECT id FROM reservation WHERE email = 'rasoa@exemple.mg'")->fetchColumn();
$verifier('$ignorerId : Ylang 14 -> 16 jan. en ignorant Rasoa', true, Disponibilite::estLibre($db, 1, '2027-01-14', '2027-01-16', $rasoaId));

// Annulation : une reservation ANNULEE ne bloque plus
$db->exec("UPDATE reservation SET statut = 'ANNULEE' WHERE id = {$rasoaId}");
$verifier('Annulation : Ylang 14 -> 16 jan. apres annulation Rasoa', true, Disponibilite::estLibre($db, 1, '2027-01-14', '2027-01-16'));

echo "\nTotal : " . ($total - $echecs) . "/{$total} tests reussis.\n";
exit($echecs > 0 ? 1 : 0);
