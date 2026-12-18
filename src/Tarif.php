<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    public static function coefficientSaison(string $nuit): int
    {
        $jour = substr($nuit, 5);

        if (($jour >= '07-15' && $jour <= '09-15') || $jour >= '12-15' || $jour <= '01-05') {
            return 150;
        }
        if (($jour >= '05-01' && $jour <= '07-14') || ($jour >= '09-16' && $jour <= '11-30')) {
            return 120;
        }
        return 100;
    }

    public static function estHauteSaison(string $nuit): bool
    {
        return self::coefficientSaison($nuit) === 150;
    }

    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $jourSemaine = Dates::lire($nuit)->format('N');
        $weekEnd = ($jourSemaine === '5' || $jourSemaine === '6') ? 120 : 100;

        return intdiv($prixBase * self::coefficientSaison($nuit) * $weekEnd + 5000, 10000);
    }

    public static function sejourMinimal(array $nuits): int
    {
        $minimum = 1;
        foreach ($nuits as $nuit) {
            $jour = substr($nuit, 5);
            if ($jour >= '12-24' || $jour <= '01-01') {
                return 5;
            }
            if (self::estHauteSaison($nuit)) {
                $minimum = 3;
            }
        }
        return $minimum;
    }
}
