<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    /** Vrai si aucune réservation CONFIRMEE ni fermeture ne partage une nuit. UNE requête SQL, paramètres liés. */
    public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        return true;
    }

    /** Bonus A : première arrivée libre pour $nbNuits à partir de $debut, ou null sur un an. */
    public static function prochaineArrivee(PDO $db, int $idBungalow, int $nbNuits, string $debut): ?string
    {
        return null;
    }
}
