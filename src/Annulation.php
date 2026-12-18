<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    /** Pénalité en % (0, 30, 70, 100) selon R13/R14. Fonction pure, sans base. */
    public static function pourcentagePenalite(string $arrivee, string $jour): int
    {
        return 0;
    }

    /** Annule (UPDATE statut, penalite, remboursement, annulee_le) ou refuse. */
    public static function annuler(PDO $db, int $id, string $jour): array
    {
        return ['type' => 'erreur', 'texte' => 'Annulation pas encore disponible'];
    }
}
