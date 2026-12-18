<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    /** Liste des refus (textes clairs). Date invalide => SEUL ce refus. Liste vide = demande valide. */
    public static function verifier(?array $bungalow, array $demande, string $jour): array
    {
        return [];
    }
}
