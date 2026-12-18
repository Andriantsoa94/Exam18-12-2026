<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Clients
{
    /** Nombre de réservations CONFIRMEE avec depart <= $jour, courriel comparé en trim + minuscules. */
    public static function sejoursTermines(PDO $db, string $email, string $jour): int
    {
        // trim() supprime les espaces/retours autour du courriel, strtolower() le met tout en minuscules
        // pour que "  RAKOTO@EXEMPLE.MG  " corresponde exactement à "rakoto@exemple.mg" (règle R9).
        $emailNormalise = strtolower(trim($email));
        if ($emailNormalise === '') {
            return 0;
        }

        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE statut = 'CONFIRMEE'            -- seules les réservations confirmées comptent
              AND depart <= :jour                 -- séjour terminé à la date du jour ou avant
              AND LOWER(TRIM(email)) = :email     -- comparaison insensible à la casse et aux espaces
        ";

        $st = $db->prepare($sql);
        $st->execute([
            ':jour' => $jour,
            ':email' => $emailNormalise,
        ]);

        return (int) $st->fetchColumn();
    }
}
