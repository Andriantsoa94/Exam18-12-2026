<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    public static function pourcentagePenalite(string $arrivee, string $jour): int
    {
        $joursAvant = Dates::ecartJours($jour, $arrivee);
        $facteur = Tarif::estHauteSaison($arrivee) ? 2 : 1;

        if ($joursAvant >= 14 * $facteur) {
            return 0;
        }
        if ($joursAvant >= 7 * $facteur) {
            return 30;
        }
        if ($joursAvant >= 2 * $facteur) {
            return 70;
        }
        return 100;
    }

    public static function annuler(PDO $db, int $id, string $jour): array
    {
        return ['type' => 'erreur', 'texte' => 'Annulation pas encore disponible'];
    }
}
