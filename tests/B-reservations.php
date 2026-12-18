<?php
declare(strict_types=1);

require __DIR__ . '/B-outils.php';

use Bungalows\{Base, Reservations};

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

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

// 1. Première réservation réussie
$r1 = Reservations::reserver($db, $demande, $jour);
verifier('1ere reservation : type === ok', 'ok', $r1['message']['type']);
verifier('1ere reservation : reservable passe a false apres succes', false, $r1['resultat']['reservable']);

$ligne = $db->query("SELECT * FROM reservation WHERE email = 'faly@exemple.mg' AND arrivee = '2027-02-08'")->fetch();
verifier('1ere reservation : net enregistre (861120)', 861120, (int) $ligne['net']);
verifier('1ere reservation : taxe enregistree (30000)', 30000, (int) $ligne['taxe']);
verifier('1ere reservation : verse === acompte (259000)', 259000, (int) $ligne['verse']);
verifier('1ere reservation : cree_le === jour', '2026-12-18', $ligne['cree_le']);
verifier('1ere reservation : statut CONFIRMEE', 'CONFIRMEE', $ligne['statut']);

// 2. Double réservation du même séjour : refusée et transaction fermée
$r2 = Reservations::reserver($db, $demande, $jour);
verifier('Double reservation : type === erreur', 'erreur', $r2['message']['type']);
verifier('Double reservation : reservable === false', false, $r2['resultat']['reservable']);
verifier('Double reservation : aucune transaction ouverte apres refus', false, $db->inTransaction());

// 3. Demande invalide (date invalide) : refusée et transaction fermée
$rInvalide = Reservations::reserver($db, ['arrivee' => '2027-02-30', 'depart' => '2027-03-04'] + $demande, $jour);
verifier('Demande invalide : type === erreur', 'erreur', $rInvalide['message']['type']);
verifier('Demande invalide : aucune transaction ouverte apres refus', false, $db->inTransaction());

// 4. Annulation puis recréation du même séjour (avec nom trimmé) : acceptée
$db->exec("UPDATE reservation SET statut = 'ANNULEE' WHERE email = 'faly@exemple.mg' AND arrivee = '2027-02-08'");
$r3 = Reservations::reserver($db, ['nom_client' => '  Randria Faly  '] + $demande, $jour);
verifier('Recreation apres annulation : type === ok', 'ok', $r3['message']['type']);
verifier('Aucune transaction ouverte en sortie', false, $db->inTransaction());

// 5. Verrou tenu par une autre connexion : refus lisible sans exception brute
$fichier = sys_get_temp_dir() . '/test-resa-lock-' . getmypid() . '.sqlite';
@unlink($fichier);
$dbLock1 = $dbLock2 = null;
try {
    $ouvrir = function () use ($fichier): PDO {
        $c = new PDO('sqlite:' . $fichier);
        $c->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $c->exec('PRAGMA busy_timeout = 50');
        return $c;
    };
    $dbLock1 = $ouvrir();
    $dbLock1->exec(file_get_contents(__DIR__ . '/../schema.sql'));
    $dbLock1->exec(file_get_contents(__DIR__ . '/../seed.sql'));
    $dbLock2 = $ouvrir();

    $dbLock1->exec('BEGIN IMMEDIATE');
    $rLock = Reservations::reserver($dbLock2, $demande, $jour);
    verifier('Verrou tenu : refus lisible (type === erreur)', 'erreur', $rLock['message']['type']);
    verifier('Verrou tenu : aucune transaction ouverte', false, $dbLock2->inTransaction());
    $dbLock1->exec('ROLLBACK');
} finally {
    $dbLock1 = $dbLock2 = null;
    @unlink($fichier);
}

bilan();
