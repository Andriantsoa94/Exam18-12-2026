<?php
declare(strict_types=1);

namespace Bungalows;

final class Remises
{
    private const TAXE_PAR_NUIT = 2000;
    private const NUITS_TAXEES = 7;
    private const ACOMPTE_POURCENT = 30;
    private const ARRONDI_MILLIER = 1000;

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
        return self::TAXE_PAR_NUIT * $adultes * min($nbNuits, self::NUITS_TAXEES);
    }

    /** R12 : 30 % du net arrondi au millier supérieur (plafonné au net), ou net entier si arrivée < 7 jours. */
    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < self::NUITS_TAXEES) {
            return $net;
        }

        // 30 % du net, arrondi au millier supérieur
        $diviseur = 100 * self::ARRONDI_MILLIER;
        $acompte = intdiv($net * self::ACOMPTE_POURCENT + ($diviseur - 1), $diviseur) * self::ARRONDI_MILLIER;

        return min($net, $acompte);
    }
}
