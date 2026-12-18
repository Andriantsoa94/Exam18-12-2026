<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\{Disponibilite, Reservations};

$fichier = sys_get_temp_dir() . '/test-concurrence-' . getmypid() . '.sqlite';
@unlink($fichier);

$demande = [
    'id_bungalow' => 2,
    'nom_client' => 'Client Concurrent',
    'email' => 'concurrent@exemple.mg',
    'arrivee' => '2027-05-10',
    'depart' => '2027-05-12',
    'adultes' => 2,
    'enfants' => 0,
];

$ouvrir = function () use ($fichier): PDO {
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 200'); // attente max 200 ms si la base est verrouillée
    return $db;
};

$db1 = $db2 = null;
try {
    $db1 = $ouvrir();
    $db1->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db1->exec(file_get_contents(__DIR__ . '/seed.sql'));
    $db2 = $ouvrir();

    // (a) Sans verrou : les deux connexions lisent « libre » avant d'insérer
    $libre1 = Disponibilite::estLibre($db1, 2, '2027-04-10', '2027-04-12');
    $libre2 = Disponibilite::estLibre($db2, 2, '2027-04-10', '2027-04-12');
    if ($libre1 && $libre2) {
        $sql = "INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, net, taxe, verse, cree_le)
                VALUES
                    (2, ?, 'test@exemple.mg', '2027-04-10', '2027-04-12', 2, 0, 360000, 8000, 108000, '2026-12-18')";
        $db1->prepare($sql)->execute(['Client A']);
        $db2->prepare($sql)->execute(['Client B']);
    }
    $nbA = (int) $db1->query("SELECT COUNT(*) FROM reservation WHERE id_bungalow = 2 AND arrivee = '2027-04-10'")->fetchColumn();
    $suffixe = $nbA > 1 ? ' (double réservation !)' : '';
    echo "(a) Sans verrou : {$nbA} réservations créées pour le même séjour{$suffixe}\n";

    // (b1) Verrou actif : $db1 tient BEGIN IMMEDIATE, $db2 reçoit un refus propre
    $db1->exec('BEGIN IMMEDIATE');
    try {
        $rLock = Reservations::reserver($db2, $demande, '2026-12-18');
        echo "(b1) Verrou actif : R2=" . $rLock['message']['type'] . " ({$rLock['message']['texte']})\n";
    } finally {
        $db1->exec('ROLLBACK');
    }

    // (b2) Séquentiel : R1 valide, R2 voit la réservation et refuse
    $r1 = Reservations::reserver($db1, $demande, '2026-12-18');
    $r2 = Reservations::reserver($db2, $demande, '2026-12-18');
    echo "(b2) Séquentiel : R1=" . $r1['message']['type'] . " | R2=" . $r2['message']['type'] . "\n";
} finally {
    $db1 = $db2 = null;
    @unlink($fichier);
}
