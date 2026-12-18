<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use PDOException;

final class Reservations
{
    /** Réserve un séjour dans une transaction BEGIN IMMEDIATE (R15). */
    public static function reserver(PDO $db, array $demande, string $jour): array
    {
        $ouverte = false;
        try {
            try {
                $db->exec('BEGIN IMMEDIATE');
                $ouverte = true;
            } catch (PDOException $e) {
                // 5 = SQLITE_BUSY, 6 = SQLITE_LOCKED : une autre connexion tient le verrou d'écriture
                if (!in_array($e->errorInfo[1] ?? 0, [5, 6], true)) {
                    throw $e;
                }
                return [
                    'message' => ['type' => 'erreur', 'texte' => 'Réservation en cours par un autre client, veuillez réessayer.'],
                    'resultat' => null,
                ];
            }

            $resultat = Devis::etablir($db, $demande, $jour);
            if (empty($resultat['reservable'])) {
                return [
                    'message' => ['type' => 'erreur', 'texte' => 'Réservation refusée : vérifiez les erreurs ci-dessous.'],
                    'resultat' => $resultat,
                ];
            }

            $id = self::enregistrer($db, $demande, $resultat['montants'], $jour);
            $db->exec('COMMIT');
            $ouverte = false;

            $acompte = $resultat['montants']['acompte'];
            return [
                'message' => ['type' => 'ok', 'texte' => "Réservation n° {$id} enregistrée (acompte versé : {$acompte} Ar)."],
                'resultat' => ['reservable' => false] + $resultat,
            ];
        } finally {
            if ($ouverte) {
                $db->exec('ROLLBACK');
            }
        }
    }

    private static function enregistrer(PDO $db, array $demande, array $montants, string $jour): int
    {
        $st = $db->prepare(
            "INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
             VALUES (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants, 'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
        );
        $st->execute([
            ':id_bungalow' => (int) $demande['id_bungalow'],
            ':nom_client' => trim((string) $demande['nom_client']),
            ':email' => trim((string) $demande['email']),
            ':arrivee' => (string) $demande['arrivee'],
            ':depart' => (string) $demande['depart'],
            ':adultes' => (int) $demande['adultes'],
            ':enfants' => (int) $demande['enfants'],
            ':net' => (int) $montants['net'],
            ':taxe' => (int) $montants['taxe'],
            ':verse' => (int) $montants['acompte'],
            ':cree_le' => $jour,
        ]);

        return (int) $db->lastInsertId();
    }
}
