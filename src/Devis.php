<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis
{
    /** Retourne le bungalow (id, nom, capacite, prix_base) ou null s'il n'existe pas. */
    public static function bungalow(PDO $db, int $id): ?array
    {
        $st = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Établit le devis complet (ou la liste des refus) selon la procédure § 2.4. */
    public static function etablir(PDO $db, array $demande, string $jour): array
    {
        $idBungalow = (int) ($demande['id_bungalow'] ?? 0);
        $arrivee = (string) ($demande['arrivee'] ?? '');
        $depart = (string) ($demande['depart'] ?? '');
        $email = (string) ($demande['email'] ?? '');
        $adultes = (int) ($demande['adultes'] ?? 0);

        $bungalow = self::bungalow($db, $idBungalow);
        $erreurs = Validation::verifier($bungalow, $demande, $jour);
        if ($erreurs !== []) {
            return self::refus($erreurs);
        }

        $nuits = Dates::nuits($arrivee, $depart);

        // R7 et R2 vérifiés ensemble après validation (§ 2.4)
        $sejourMin = Tarif::sejourMinimal($nuits);
        if (count($nuits) < $sejourMin) {
            $erreurs[] = "Séjour minimal de {$sejourMin} nuits requis pour ces dates.";
        }
        if (!Disponibilite::estLibre($db, (int) $bungalow['id'], $arrivee, $depart)) {
            $erreurs[] = 'Le bungalow est indisponible sur cette période.';
        }
        if ($erreurs !== []) {
            return self::refus($erreurs);
        }

        $prixBase = (int) $bungalow['prix_base'];
        $detail = [];
        $sousTotal = 0;
        $auMoinsUneNuitHaute = false;
        foreach ($nuits as $nuit) {
            $prix = Tarif::prixNuit($prixBase, $nuit);
            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
            if (Tarif::estHauteSaison($nuit)) {
                $auMoinsUneNuitHaute = true;
            }
        }

        $nbNuits = count($nuits);
        $nbSejoursTermines = Clients::sejoursTermines($db, $email, $jour);
        $remise = Remises::remise($sousTotal, $nbNuits, $nbSejoursTermines, $auMoinsUneNuitHaute);
        $net = $sousTotal - (int) $remise['montant'];
        $taxe = Remises::taxe($adultes, $nbNuits);
        $total = $net + $taxe;
        $acompte = Remises::acompte($net, $arrivee, $jour);

        $lignes = [
            ['Statut', 'Demande acceptable'],
            ['Sous-total (' . $nbNuits . ' nuits)', $sousTotal],
        ];
        if ((int) $remise['montant'] > 0) {
            $lignes[] = ['Remise (' . $remise['type'] . ' ' . $remise['pourcentage'] . ' %)', -(int) $remise['montant']];
        }
        $lignes[] = ['Net (hors taxe)', $net];
        $lignes[] = ['Taxe de séjour (sur place)', $taxe];
        $lignes[] = ['Total séjour', $total];
        $lignes[] = ['Acompte à verser en ligne', $acompte];

        return [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => true,
            'montants' => ['net' => $net, 'taxe' => $taxe, 'acompte' => $acompte],
        ];
    }

    private static function refus(array $erreurs): array
    {
        return [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => false,
            'montants' => ['net' => 0, 'taxe' => 0, 'acompte' => 0],
        ];
    }
}
