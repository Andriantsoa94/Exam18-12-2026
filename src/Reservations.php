<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Reservations
{
    public static function reserver(PDO $db, array $demande, string $jour): array
    {
        return [
            'message' => ['type' => 'erreur', 'texte' => 'Réservation pas encore disponible'],
            'resultat' => null,
        ];
    }
}
