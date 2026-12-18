<?php
declare(strict_types=1);

namespace Bungalows;

final class Remises
{
    /** ['type' => 'aucune'|'longue durée'|'fidélité', 'pourcentage' => int, 'montant' => int] (R8, R9, R10) */
    public static function remise(int $sousTotal, int $nbNuits, int $nbSejoursTermines, bool $auMoinsUneNuitHaute): array
    {
        $pctLongueDuree = match (true) {
            $nbNuits >= 14 => 15,
            $nbNuits >= 7 => 10,
            default => 0,
        };

        $pctFidelite = $auMoinsUneNuitHaute ? 0 : match (true) {
            $nbSejoursTermines >= 5 => 8,
            $nbSejoursTermines >= 2 => 5,
            default => 0,
        };

        // Plus forte remise ; égalité : longue durée (R10)
        $type = 'longue durée';
        $pourcentage = $pctLongueDuree;
        if ($pctFidelite > $pctLongueDuree) {
            $type = 'fidélité';
            $pourcentage = $pctFidelite;
        }

        if ($pourcentage === 0) {
            return ['type' => 'aucune', 'pourcentage' => 0, 'montant' => 0];
        }

        return [
            'type' => $type,
            'pourcentage' => $pourcentage,
            'montant' => intdiv($sousTotal * $pourcentage + 50, 100),
        ];
    }

    /** R11 : 2 000 Ar par adulte et par nuit, sur les 7 premières nuits seulement. */
    public static function taxe(int $adultes, int $nbNuits): int
    {
        return 2000 * $adultes * min($nbNuits, 7);
    }

    /** R12 : 30 % du net arrondi au millier supérieur (plafonné au net), ou net entier si arrivée < 7 jours. */
    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }

        // 30 % arrondi au millier supérieur (+ 99 999 pour l'arrondi entier supérieur par tranches de 100 000)
        $acompte = intdiv($net * 30 + 99999, 100000) * 1000;

        return min($net, $acompte);
    }
}
