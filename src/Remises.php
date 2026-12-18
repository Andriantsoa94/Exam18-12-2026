<?php
declare(strict_types=1);

namespace Bungalows;

final class Remises
{
    /** ['type' => 'aucune'|'longue durée'|'fidélité', 'pourcentage' => int, 'montant' => int] (R8, R9, R10) */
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
