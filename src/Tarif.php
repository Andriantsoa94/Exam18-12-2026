<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    public static function coefficientSaison(string $nuit): int
    {
        return 100;
    }

    public static function estHauteSaison(string $nuit): bool
    {
        return false;
    }

    public static function prixNuit(int $prixBase, string $nuit): int
    {
        return $prixBase;
    }

    public static function sejourMinimal(array $nuits): int
    {
        return 1;
    }
}
