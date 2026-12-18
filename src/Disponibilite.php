<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    /** Vrai si aucune réservation CONFIRMEE ni fermeture ne partage une nuit. UNE requête SQL, paramètres liés. */
    public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        $sql = "
            SELECT NOT EXISTS (
                SELECT 1 FROM reservation
                WHERE id_bungalow = :id_bungalow
                  AND statut = 'CONFIRMEE'                     -- seules les réservations confirmées bloquent
                  AND arrivee < :depart                        -- chevauchement : arrivee1 < depart2
                  AND :arrivee < depart                        -- chevauchement : arrivee2 < depart1 (départ = arrivée permis)
                  AND (:ignorer_id IS NULL OR id != :ignorer_id) -- ignore une réservation précise (ex. modification)
                UNION ALL
                SELECT 1 FROM fermeture
                WHERE id_bungalow = :id_bungalow
                  AND debut < :depart                          -- fermeture : debut < depart demandé
                  AND :arrivee < fin                           -- fermeture : arrivee demandée < fin
            )
        ";

        $st = $db->prepare($sql);
        $st->execute([
            ':id_bungalow' => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
            ':ignorer_id' => $ignorerId,
        ]);

        return (bool) $st->fetchColumn();
    }

    public static function prochaineArrivee(PDO $db, int $idBungalow, int $nbNuits, string $debut): ?string
    {
        return null;
    }
}
