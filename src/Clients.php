<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Clients
{
    /** Nombre de réservations CONFIRMEE avec depart <= $jour, courriel comparé en trim + minuscules. */
    public static function sejoursTermines(PDO $db, string $email, string $jour): int
    {
        // Normalisation R9 : ignore espaces et casse pour identifier le client
        $emailNormalise = strtolower(trim($email));
        if ($emailNormalise === '') {
            return 0;
        }

        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE statut = 'CONFIRMEE'            -- confirmées uniquement
              AND depart <= :jour                 -- terminées au plus tard à $jour
              AND LOWER(TRIM(email)) = :email     -- insensible à la casse et aux espaces
        ";

        $st = $db->prepare($sql);
        $st->execute([
            ':jour' => $jour,
            ':email' => $emailNormalise,
        ]);

        return (int) $st->fetchColumn();
    }
}
