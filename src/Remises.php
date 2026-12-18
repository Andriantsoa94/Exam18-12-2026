<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Remises
{
    public static function sejoursTermines(PDO $db, string $email, string $jour): int
    {
        return 0;
    }

    public static function remise(int $sousTotal, int $nbNuits, int $nbSejoursTermines, bool $auMoinsUneNuitHaute): array
    {
        return ['type' => 'aucune', 'pourcentage' => 0, 'montant' => 0];
    }

    public static function taxe(int $adultes, int $nbNuits): int
    {
        return 0;
    }

    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        return 0;
    }
}
