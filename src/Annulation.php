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

    public static function montants(int $net, int $verse, int $pourcentage): array
    {
        $penalite = intdiv($net * $pourcentage + 50, 100);

        return [
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }

    public static function annuler(PDO $db, int $id, string $jour): array
    {
        $st = $db->prepare('SELECT * FROM reservation WHERE id = ?');
        $st->execute([$id]);
        $reservation = $st->fetch();
        if ($reservation === false) {
            return ['type' => 'erreur', 'texte' => "Reservation {$id} inconnue"];
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return ['type' => 'erreur', 'texte' => "Reservation {$id} deja annulee"];
        }
        if ($jour >= $reservation['depart']) {
            return ['type' => 'erreur', 'texte' => "Reservation {$id} : sejour termine le {$reservation['depart']}, annulation impossible"];
        }

        $pourcentage = self::pourcentagePenalite($reservation['arrivee'], $jour);
        $m = self::montants((int) $reservation['net'], (int) $reservation['verse'], $pourcentage);

        $st = $db->prepare("UPDATE reservation SET statut = 'ANNULEE', penalite = ?, remboursement = ?, annulee_le = ? WHERE id = ?");
        $st->execute([$m['penalite'], $m['remboursement'], $jour, $id]);

        return [
            'type' => 'ok',
            'texte' => "Reservation {$id} annulee : penalite {$pourcentage} % = {$m['penalite']} Ar, "
                . "rembourse {$m['remboursement']} Ar, reste du {$m['reste_du']} Ar",
        ];
    }
}
