<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Acces aux agences (les villes d'implantation).
 */
final class Agence
{
    /** @return list<array{id_agence: int, nom: string}> */
    public static function toutes(): array
    {
        return Database::get()->query('SELECT * FROM agence ORDER BY nom')->fetchAll();
    }

    /** @return array{id_agence: int, nom: string}|null */
    public static function trouver(int $id): ?array
    {
        $req = Database::get()->prepare('SELECT * FROM agence WHERE id_agence = ?');
        $req->execute([$id]);
        $agence = $req->fetch();

        return $agence === false ? null : $agence;
    }

    public static function creer(string $nom): bool
    {
        $req = Database::get()->prepare('INSERT INTO agence (nom) VALUES (?)');

        return $req->execute([trim($nom)]);
    }

    public static function modifier(int $id, string $nom): bool
    {
        $req = Database::get()->prepare('UPDATE agence SET nom = ? WHERE id_agence = ?');

        return $req->execute([trim($nom), $id]);
    }

    /**
     * Compte les trajets rattaches a une agence.
     *
     * Sert a refuser la suppression d'une agence encore utilisee : la cle
     * etrangere la refuserait de toute facon, mais avec une erreur SQL
     * incomprehensible pour l'utilisateur.
     */
    public static function nombreDeTrajets(int $id): int
    {
        $req = Database::get()->prepare(
            'SELECT COUNT(*) FROM trajet WHERE id_agence_depart = ? OR id_agence_arrivee = ?'
        );
        $req->execute([$id, $id]);

        return (int) $req->fetchColumn();
    }

    public static function supprimer(int $id): bool
    {
        $req = Database::get()->prepare('DELETE FROM agence WHERE id_agence = ?');

        return $req->execute([$id]);
    }
}
