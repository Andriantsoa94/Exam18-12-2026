<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    public static function pourcentagePenalite(string $arrivee, string $jour): int
    {
        return 0;
    }

    public static function annuler(PDO $db, int $id, string $jour): array
    {
        return ['type' => 'erreur', 'texte' => 'Annulation pas encore disponible'];
    }
}
