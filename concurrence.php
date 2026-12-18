<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\{Disponibilite, Reservations};

// 1. Préparation d'une base SQLite temporaire isolée
$fichier = sys_get_temp_dir() . '/test-concurrence-' . getmypid() . '.sqlite';
@unlink($fichier); // supprime un éventuel reste sans warning si absent

$ouvrir = function () use ($fichier): PDO {
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 200'); // attente max 200 ms si la base est verrouillée
    return $db;
};

$db1 = $ouvrir();
$db1->exec(file_get_contents(__DIR__ . '/schema.sql'));
$db1->exec(file_get_contents(__DIR__ . '/seed.sql'));
$db2 = $ouvrir();

// 2. Cas (a) : sans verrou
// Les deux connexions lisent « libre » avant toute écriture
$libre1 = Disponibilite::estLibre($db1, 2, '2027-04-10', '2027-04-12');
$libre2 = Disponibilite::estLibre($db2, 2, '2027-04-10', '2027-04-12');
if ($libre1 && $libre2) {
    $sql = "INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, net, taxe, verse, cree_le)
            VALUES (2, ?, 'test@exemple.mg', '2027-04-10', '2027-04-12', 2, 0, 360000, 8000, 108000, '2026-12-18')";
    // Les deux insèrent -> double réservation !
    $db1->prepare($sql)->execute(['Client A']);
    $db2->prepare($sql)->execute(['Client B']);
}

$nbA = (int) $db1->query("SELECT COUNT(*) FROM reservation WHERE id_bungalow = 2 AND arrivee = '2027-04-10'")->fetchColumn();
echo "(a) Sans verrou : {$nbA} réservations créées pour le même séjour (double réservation !)\n";

$demande = [
    'id_bungalow' => 2,
    'nom_client' => 'Client Concurrent',
    'email' => 'concurrent@exemple.mg',
    'arrivee' => '2027-05-10',
    'depart' => '2027-05-12',
    'adultes' => 2,
    'enfants' => 0,
];

// 3. Cas (b1) : avec verrou pendant qu'une transaction est en cours
$db1->exec('BEGIN IMMEDIATE'); // $db1 prend le verrou d'écriture
try {
    // $db2 tente BEGIN IMMEDIATE à son tour -> bloquée par le verrou
    Reservations::reserver($db2, $demande, '2026-12-18');
    echo "(b1) Verrou actif : ERREUR (R2 aurait dû être bloquée)\n";
} catch (PDOException $e) {
    // Ici le verrou casse la concurrence : R2 est refusée
    echo "(b1) Verrou actif : R2 refusée pendant que R1 est en cours (" . $e->getMessage() . ")\n";
} finally {
    $db1->exec('ROLLBACK'); // libère le verrou de $db1
}

// 4. Cas (b2) : appels séquentiels après validation
$r1 = Reservations::reserver($db1, $demande, '2026-12-18'); // insère et valide (COMMIT)
$r2 = Reservations::reserver($db2, $demande, '2026-12-18'); // voit la réservation et refuse
echo "(b2) Séquentiel : R1=" . $r1['message']['type'] . " | R2=" . $r2['message']['type'] . "\n";

// 5. Nettoyage du fichier temporaire
@unlink($fichier);
