<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        return true;
    }

    public static function prochaineArrivee(PDO $db, int $idBungalow, int $nbNuits, string $debut): ?string
    {
        return null;
    }
}
