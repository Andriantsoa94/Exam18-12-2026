<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    public static function verifier(?array $bungalow, array $demande, string $jour): array
    {
        $erreursDates = self::verifierDates(
            (string) ($demande['arrivee'] ?? ''),
            (string) ($demande['depart'] ?? '')
        );
        if ($erreursDates !== []) {
            return $erreursDates;
        }

        $erreurs = [];
        if ($demande['arrivee'] < $jour) {
            $erreurs[] = "Arriver {$demande['arrivee']} dans le passe mais doit etre plus recent";
        }
        if ($demande['depart'] <= $demande['arrivee']) {
            $erreurs[] = "Depart doit etre apres arriver";
        }
        $nbNuits = Dates::ecartJours($demande['arrivee'], $demande['depart']);
        if ($nbNuits > 30) {
            $erreurs[] = "Sejour trop long : {$nbNuits} nuits pour 30 au plus";
        }
        if ((int) $demande['adultes'] < 1) {
            $erreurs[] = "Il faut au moins un adulte";
        }
        if ((int) $demande['enfants'] < 0) {
            $erreurs[] = "Le nombre d'enfants ne peut pas etre negatif";
        }
        if ($bungalow === null) {
            $erreurs[] = "Bungalow inexistant";
        } else {
            $enfants = (int) $demande['enfants'];
            $places = (int) $demande['adultes'] + ($enfants + $enfants % 2) / 2;
            if ($places > (int) $bungalow['capacite']) {
                $erreurs[] = "Capacite depassee : {$places} places pour {$bungalow['capacite']}";
            }
        }

        return $erreurs;
    }

    private static function verifierDates(string $arrivee, string $depart): array
    {
        $erreurs = [];
        foreach (["d'arrivée" => $arrivee, 'de départ' => $depart] as $libelle => $date) {
            if ($date === '') {
                $erreurs[] = "Date {$libelle} manquante.";
            } elseif (Dates::lire($date) === null) {
                $erreurs[] = "Date {$libelle} invalide";
            }
        }
        return $erreurs;
    }
}
