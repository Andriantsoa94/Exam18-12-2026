<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Clients
{
    /** Nombre de réservations CONFIRMEE avec depart <= $jour, courriel comparé en trim + minuscules. */
    public static function sejoursTermines(PDO $db, string $email, string $jour): int
    {
        return 0;
    }
}
