<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis
{
    /** Format attendu par la vue : ['erreurs'=>[], 'lignes'=>[[libellé, valeur]], 'detail'=>[[nuit, prix]],
     *  'reservable'=>bool, 'montants'=>['net'=>int,'taxe'=>int,'acompte'=>int]]  ('montants' sert à Reservations) */
    public static function etablir(PDO $db, array $demande, string $jour): array
    {
        $bungalow = Catalogue::bungalow($db, (int) ($demande['id_bungalow'] ?? 0));
        $erreurs = Validation::verifier($bungalow, $demande, $jour);
        if (!empty($erreurs)) {
            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
                'montants' => ['net' => 0, 'taxe' => 0, 'acompte' => 0],
            ];
        }

        $arrivee = (string) ($demande['arrivee'] ?? '');
        $depart = (string) ($demande['depart'] ?? '');
        $nuits = ($arrivee !== '' && $depart !== '' && Dates::lire($arrivee) !== null && Dates::lire($depart) !== null)
            ? Dates::nuits($arrivee, $depart)
            : [];

        $sejourMin = Tarif::sejourMinimal($nuits);
        if (count($nuits) < $sejourMin && count($nuits) > 0) {
            $erreurs[] = "Séjour minimal de {$sejourMin} nuits requis pour ces dates.";
        }
        if ($bungalow !== null && !Disponibilite::estLibre($db, (int) $bungalow['id'], $arrivee, $depart)) {
            $erreurs[] = 'Le bungalow est indisponible sur cette période.';
        }
        if (!empty($erreurs)) {
            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
                'montants' => ['net' => 0, 'taxe' => 0, 'acompte' => 0],
            ];
        }

        $prixBase = (int) ($bungalow['prix_base'] ?? 0);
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
        $nbSejoursTermines = Clients::sejoursTermines($db, (string) ($demande['email'] ?? ''), $jour);
        $remise = Remises::remise($sousTotal, $nbNuits, $nbSejoursTermines, $auMoinsUneNuitHaute);
        $net = $sousTotal - (int) $remise['montant'];
        $taxe = Remises::taxe((int) ($demande['adultes'] ?? 0), $nbNuits);
        $total = $net + $taxe;
        $acompte = ($arrivee !== '' && Dates::lire($arrivee) !== null)
            ? Remises::acompte($net, $arrivee, $jour)
            : 0;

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
}
