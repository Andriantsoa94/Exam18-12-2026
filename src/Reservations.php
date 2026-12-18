<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Reservations
{
    /** BEGIN IMMEDIATE ; Devis::etablir ; INSERT si reservable ; COMMIT / ROLLBACK dans tous les cas (try/finally).
     *  retour : ['message' => ['type'=>..., 'texte'=>...], 'resultat' => <résultat de Devis::etablir>] */
    public static function reserver(PDO $db, array $demande, string $jour): array
    {
        $db->exec('BEGIN IMMEDIATE');
        $resultat = null;
        try {
            $resultat = Devis::etablir($db, $demande, $jour);
            if (empty($resultat['reservable'])) {
                $db->exec('ROLLBACK');
                return [
                    'message' => ['type' => 'erreur', 'texte' => 'Réservation refusée : vérifiez les erreurs ci-dessous.'],
                    'resultat' => $resultat,
                ];
            }

            $m = $resultat['montants'];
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
                ':net' => (int) $m['net'],
                ':taxe' => (int) $m['taxe'],
                ':verse' => (int) $m['acompte'],
                ':cree_le' => $jour,
            ]);

            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');

            return [
                'message' => ['type' => 'ok', 'texte' => "Réservation n° {$id} enregistrée (acompte versé : {$m['acompte']} Ar)."],
                'resultat' => $resultat,
            ];
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->exec('ROLLBACK');
            }
            throw $e;
        } finally {
            // Filet de sécurité : garantit qu'aucune transaction ne reste ouverte
            if ($db->inTransaction()) {
                $db->exec('ROLLBACK');
            }
        }
    }
}
