<?php

declare(strict_types=1);

namespace App\Services;

use DateTimeImmutable;

/**
 * Verifie la coherence d'un trajet avant tout enregistrement.
 *
 * Cette classe ne touche ni a la base, ni a la session, ni aux superglobales :
 * elle prend un tableau et rend une liste d'erreurs. C'est ce qui la rend
 * testable unitairement, et c'est pour cela que la validation ne vit pas
 * dans le controleur.
 */
final class ValidateurTrajet
{
    /**
     * @param array<string, mixed> $donnees Donnees brutes issues du formulaire.
     *
     * @return list<string> Les messages d'erreur ; tableau vide si tout est correct.
     */
    public static function valider(array $donnees): array
    {
        $erreurs = [];

        $depart  = (int) ($donnees['id_agence_depart'] ?? 0);
        $arrivee = (int) ($donnees['id_agence_arrivee'] ?? 0);
        $total   = (int) ($donnees['places_total'] ?? 0);
        $dispo   = (int) ($donnees['places_disponibles'] ?? -1);

        if ($depart <= 0 || $arrivee <= 0) {
            $erreurs[] = "L'agence de départ et l'agence d'arrivée sont obligatoires.";
        } elseif ($depart === $arrivee) {
            $erreurs[] = "L'agence de départ et l'agence d'arrivée doivent être différentes.";
        }

        $gdhDepart  = self::versDate($donnees['gdh_depart'] ?? '');
        $gdhArrivee = self::versDate($donnees['gdh_arrivee'] ?? '');

        if ($gdhDepart === null) {
            $erreurs[] = "La date et l'heure de départ ne sont pas valides.";
        }
        if ($gdhArrivee === null) {
            $erreurs[] = "La date et l'heure d'arrivée ne sont pas valides.";
        }
        if ($gdhDepart !== null && $gdhArrivee !== null && $gdhArrivee <= $gdhDepart) {
            $erreurs[] = "L'arrivée doit être postérieure au départ.";
        }

        if ($total < 1) {
            $erreurs[] = 'Le nombre total de places doit être au moins de 1.';
        }
        if ($dispo < 0) {
            $erreurs[] = 'Le nombre de places disponibles ne peut pas être négatif.';
        }
        if ($total >= 1 && $dispo > $total) {
            $erreurs[] = 'Les places disponibles ne peuvent pas dépasser le nombre total de places.';
        }

        return $erreurs;
    }

    /**
     * Convertit une valeur de champ datetime-local en date, ou null si elle
     * n'est pas exploitable.
     */
    private static function versDate(mixed $valeur): ?DateTimeImmutable
    {
        if (!is_string($valeur) || $valeur === '') {
            return null;
        }
        $normalise = str_replace('T', ' ', $valeur);
        // Le navigateur envoie tantot "Y-m-d H:i", tantot "Y-m-d H:i:s".
        foreach (['Y-m-d H:i:s', 'Y-m-d H:i'] as $format) {
            $date = DateTimeImmutable::createFromFormat($format, $normalise);
            if ($date !== false) {
                return $date;
            }
        }
        return null;
    }

    /**
     * Normalise un champ datetime-local au format attendu par MySQL.
     */
    public static function versFormatSql(string $valeur): string
    {
        $date = self::versDate($valeur);
        return $date?->format('Y-m-d H:i:s') ?? '';
    }
}
