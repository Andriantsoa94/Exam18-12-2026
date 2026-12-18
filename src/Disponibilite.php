<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    /** Vrai si aucune réservation CONFIRMEE ni fermeture ne partage une nuit. UNE requête SQL, paramètres liés. */
    public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        // Chevauchement : arrivee1 < depart2 ET arrivee2 < depart1
        $sql = "
            SELECT NOT EXISTS (
                SELECT 1 FROM reservation
                WHERE id_bungalow = :id_bungalow
                  AND statut = 'CONFIRMEE'                     -- seules les confirmées bloquent
                  AND arrivee < :depart                        -- début existant < fin demandée
                  AND :arrivee < depart                        -- début demandé < fin existante (< permet départ = arrivée)
                  AND (:ignorer_id IS NULL OR id != :ignorer_id) -- exclut la réservation modifiée
                UNION ALL
                SELECT 1 FROM fermeture
                WHERE id_bungalow = :id_bungalow
                  AND debut < :depart                          -- fermeture chevauchant la fin
                  AND :arrivee < fin                           -- fermeture chevauchant le début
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

    /** Bonus A : première arrivée libre pour $nbNuits à partir de $debut, ou null sur un an. */
    public static function prochaineArrivee(PDO $db, int $idBungalow, int $nbNuits, string $debut): ?string
    {
        // TODO bonus A
        return null;
    }
}
