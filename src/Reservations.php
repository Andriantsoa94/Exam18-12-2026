<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Reservations
{
    /** BEGIN IMMEDIATE ; Devis::etablir ; INSERT si reservable ; COMMIT / ROLLBACK dans tous les cas (try/finally).
     *  retour : ['message' => ['type'=>..., 'texte'=>...], 'resultat' => <résultat de Devis::etablir>] */
    public static function reserver(PDO $db, array $demande, string $jour): array
    {
        return [
            'message' => ['type' => 'erreur', 'texte' => 'Réservation pas encore disponible'],
            'resultat' => null,
        ];
    }
}
