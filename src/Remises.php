<?php
declare(strict_types=1);

namespace Bungalows;

final class Remises
{
    /** ['type' => 'aucune'|'longue durée'|'fidélité', 'pourcentage' => int, 'montant' => int] (R8, R9, R10) */
    public static function remise(int $sousTotal, int $nbNuits, int $nbSejoursTermines, bool $auMoinsUneNuitHaute): array
    {
        // R8 : remise longue durée (15 % dès 14 nuits, 10 % dès 7 nuits)
        $pctLongueDuree = match (true) {
            $nbNuits >= 14 => 15,
            $nbNuits >= 7 => 10,
            default => 0,
        };

        // R9 : remise fidélité (non applicable si au moins une nuit de haute saison)
        $pctFidelite = 0;
        if (!$auMoinsUneNuitHaute) {
            $pctFidelite = match (true) {
                $nbSejoursTermines >= 5 => 8,
                $nbSejoursTermines >= 2 => 5,
                default => 0,
            };
        }

        // R10 : non cumul, on retient la plus forte (en cas d'égalité > 0, longue durée gagne)
        if ($pctLongueDuree === 0 && $pctFidelite === 0) {
            return ['type' => 'aucune', 'pourcentage' => 0, 'montant' => 0];
        }

        if ($pctLongueDuree >= $pctFidelite) {
            $type = 'longue durée';
            $pourcentage = $pctLongueDuree;
        } else {
            $type = 'fidélité';
            $pourcentage = $pctFidelite;
        }

        // Arrondi à l'ariary le plus proche (0,5 vers le haut) sans virgule flottante
        $montant = intdiv($sousTotal * $pourcentage + 50, 100);

        return [
            'type' => $type,
            'pourcentage' => $pourcentage,
            'montant' => $montant,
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

        // 30 % du net = ($net * 30) / 100 ; arrondi au millier supérieur = ceil(($net * 30) / 100000) * 1000
        $acompte = intdiv($net * 30 + 99999, 100000) * 1000;

        return min($net, $acompte);
    }
}
